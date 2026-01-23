<?php

namespace App\Http\Controllers;

use App\Models\Tenants;
use App\Models\Payments;
use App\Services\DocumentService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TenantController extends Controller
{
    protected DocumentService $documentService;

    public function __construct(DocumentService $documentService)
    {
        $this->documentService = $documentService;
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'property_unit' => 'required|string|max:50',
            'rent_amount' => 'required|numeric|min:0',
            'due_date' => 'required|integer|min:1|max:31',
            'lease_start' => 'required|date',
            'lease_end' => 'required|date|after:lease_start',
            'status' => 'string|in:active,inactive',
        ]);

        $validated['security_deposit'] = $request->security_deposit ?? 0;

        // user_id is automatically set by BelongsToUser trait
        
        // Set default status if not provided
        if (!isset($validated['status'])) {
            $validated['status'] = 'active';
        }

        $tenant = Tenants::create($validated);

        return redirect()->back()->with('success', 'Tenant added successfully');
    }

    public function show($id)
    {
        // Global scope automatically filters by user_id
        $tenant = Tenants::findOrFail($id);
        
        $payments = Payments::where('tenant_id', $id)
            ->with('tenant')
            ->orderBy('payment_date', 'desc')
            ->get();

        return Inertia::render('TenantLedger', [
            'tenant' => $tenant,
            'payments' => $payments,
            'user' => [
                'name' => auth()->user()->name ?? 'Landlord',
                'initials' => $this->getInitials(auth()->user()->name ?? 'Landlord')
            ]
        ]);
    }

    public function update(Request $request, $id)
    {
        // Global scope automatically filters by user_id
        $tenant = Tenants::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'property_unit' => 'required|string|max:50',
            'rent_amount' => 'required|numeric|min:0',
            'due_date' => 'required|integer|min:1|max:31',
            'security_deposit' => 'nullable|numeric|min:0',
            'lease_start' => 'required|date',
            'lease_end' => 'required|date|after:lease_start',
            'status' => 'string|in:active,inactive',
        ]);

        $tenant->update($validated);

        return redirect()->back()->with('success', 'Tenant updated successfully');
    }

    public function destroy($id)
    {
        // Global scope automatically filters by user_id
        $tenant = Tenants::findOrFail($id);
        
        // Delete all documents from cloud storage before deleting tenant
        $this->documentService->deleteTenantDocuments(auth()->id(), $tenant->id);
        
        $tenant->delete();

        return redirect()->route('dashboard')->with('success', 'Tenant deleted successfully');
    }

    public function sendNotification(Request $request, $id)
    {
        // Global scope automatically filters by user_id
        $tenant = Tenants::findOrFail($id);
        
        $validated = $request->validate([
            'type' => 'required|string|in:payment_reminder,late_payment,partial_payment,general',
            'message' => 'required|string',
        ]);

        try {
            // Send email
            \Mail::to($tenant->email)->send(
                new \App\Mail\TenantNotification(
                    $tenant,
                    $validated['message'],
                    $validated['type']
                )
            );

            return redirect()->back()->with('success', 'Notification sent successfully to ' . $tenant->name);
        } catch (\Exception $e) {
            \Log::error('Failed to send email', [
                'tenant_id' => $tenant->id,
                'error' => $e->getMessage(),
            ]);
            
            return redirect()->back()->with('error', 'Failed to send notification: ' . $e->getMessage());
        }
    }

    private function getInitials($name)
    {
        $words = explode(' ', $name);
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }
        return strtoupper(substr($name, 0, 2));
    }

    /**
     * Upload a document for a tenant
     */
    public function uploadDocument(Request $request, $id)
    {
        $tenant = Tenants::findOrFail($id);

        $validated = $request->validate([
            'document' => 'required|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'document_type' => 'required|string|in:nid,photo,agreement,additional',
            'document_name' => 'nullable|string|max:255', // For additional documents
        ]);

        try {
            \Log::info('Document upload started', [
                'tenant_id' => $tenant->id,
                'document_type' => $validated['document_type'],
                'file_name' => $request->file('document')->getClientOriginalName(),
            ]);
            
            // Upload document
            $documentData = $this->documentService->uploadDocument(
                $request->file('document'),
                auth()->id(),
                $tenant->id,
                $validated['document_type']
            );
            
            \Log::info('Document uploaded to cloud', [
                'path' => $documentData['path'],
                'url' => $documentData['url'],
            ]);

            // Update tenant record
            // Map document_type to correct field name
            $fieldMap = [
                'nid' => 'nid_document',
                'photo' => 'photo',
                'agreement' => 'agreement_document',
                'additional' => 'additional_documents'
            ];
            
            $fieldName = $fieldMap[$validated['document_type']];

            if ($validated['document_type'] === 'additional') {
                // For additional documents, append to array with custom name
                $additionalDocs = $tenant->additional_documents ?? [];
                
                // Override original_name if document_name is provided
                if (!empty($validated['document_name'])) {
                    $extension = pathinfo($documentData['original_name'], PATHINFO_EXTENSION);
                    $documentData['original_name'] = $validated['document_name'] . '.' . $extension;
                }
                
                $additionalDocs[] = $documentData;
                $tenant->additional_documents = $additionalDocs;
            } else {
                // For single documents (nid, photo, agreement), replace
                // Delete old document if exists
                $oldDocument = $tenant->$fieldName;
                if (!empty($oldDocument['path'])) {
                    $this->documentService->deleteDocument($oldDocument['path']);
                }
                $tenant->$fieldName = $documentData;
            }

            $tenant->save();
            
            \Log::info('Tenant record updated', [
                'tenant_id' => $tenant->id,
                'field' => $fieldName,
            ]);

            return redirect()->back()->with('success', 'Document uploaded successfully');
        } catch (\Exception $e) {
            \Log::error('Document upload failed', [
                'tenant_id' => $tenant->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()->with('error', 'Failed to upload document: ' . $e->getMessage());
        }
    }

    /**
     * Delete a document for a tenant
     */
    public function deleteDocument(Request $request, $id, $type)
    {
        $tenant = Tenants::findOrFail($id);

        $validated = $request->validate([
            'index' => 'nullable|integer', // For additional documents array
        ]);

        try {
            $fieldName = $type === 'additional' ? 'additional_documents' : $type . '_document';

            if ($type === 'additional' && isset($validated['index'])) {
                // Delete specific additional document
                $additionalDocs = $tenant->additional_documents ?? [];
                if (isset($additionalDocs[$validated['index']])) {
                    $this->documentService->deleteDocument($additionalDocs[$validated['index']]['path']);
                    unset($additionalDocs[$validated['index']]);
                    $tenant->additional_documents = array_values($additionalDocs); // Re-index array
                }
            } else {
                // Delete single document
                if (!empty($tenant->$fieldName['path'])) {
                    $this->documentService->deleteDocument($tenant->$fieldName['path']);
                    $tenant->$fieldName = null;
                }
            }

            $tenant->save();

            return redirect()->back()->with('success', 'Document deleted successfully');
        } catch (\Exception $e) {
            \Log::error('Document deletion failed', [
                'tenant_id' => $tenant->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()->with('error', 'Failed to delete document');
        }
    }

    /**
     * Download/view a document
     */
    public function downloadDocument($id, $type)
    {
        $tenant = Tenants::findOrFail($id);

        $fieldName = $type === 'additional' ? 'additional_documents' : $type . '_document';
        
        if (empty($tenant->$fieldName)) {
            abort(404, 'Document not found');
        }

        // Redirect to the document URL
        return redirect($tenant->$fieldName['url']);
    }
}
