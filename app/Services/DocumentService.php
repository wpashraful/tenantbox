<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentService
{
    /**
     * Storage disk to use (cloudinary, s3, etc.)
     */
    protected string $disk;

    /**
     * Maximum file size in kilobytes (10MB)
     */
    protected int $maxFileSize = 10240;

    /**
     * Allowed file types
     */
    protected array $allowedMimes = ['jpg', 'jpeg', 'png', 'pdf'];

    public function __construct()
    {
        $this->disk = 'cloudinary'; // Can be changed to 's3' or any other disk
    }

    /**
     * Upload a document to cloud storage
     *
     * @param UploadedFile $file
     * @param int $userId
     * @param int $tenantId
     * @param string $documentType (nid, photo, agreement, additional)
     * @return array Document metadata
     */
    public function uploadDocument(UploadedFile $file, int $userId, int $tenantId, string $documentType): array
    {
        // Validate file
        $this->validateDocument($file);

        // Generate unique filename
        $extension = $file->getClientOriginalExtension();
        $filename = Str::slug($documentType) . '_' . time() . '_' . Str::random(8);

        // Get environment prefix (tenantbox_local, tenantbox_prod, etc.)
        $envPrefix = Str::slug(config('app.name', 'tenantbox')) . '_' . config('app.env', 'local');
        
        // Define folder path (Cloudinary will auto-create folders)
        // Structure: tenantbox_local/user_1/tenant_2/nid
        $folderPath = "{$envPrefix}/user_{$userId}/tenant_{$tenantId}/{$documentType}";
        
        // CRITICAL: Convert Windows backslashes to forward slashes
        $folderPath = str_replace('\\', '/', $folderPath);

        // Upload to Cloudinary using folder parameter (auto-creates folder)
        $uploadOptions = [
            'folder' => $folderPath,
            'public_id' => $filename,
            'resource_type' => 'auto',
        ];
        
        // Add image optimization for image files
        if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            $uploadOptions['transformation'] = [
                'quality' => 'auto:good',  // Auto quality optimization
                'fetch_format' => 'auto',  // Auto format (WebP for supported browsers)
            ];
        }
        
        $result = cloudinary()->uploadApi()->upload($file->getRealPath(), $uploadOptions);

        // Get the secure URL and public_id from result
        $url = $result['secure_url'];
        $storedPath = $result['public_id']; // This will be: folder/filename

        // Return document metadata
        return [
            'path' => $storedPath,
            'url' => $url,
            'original_name' => $file->getClientOriginalName(),
            'size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'uploaded_at' => now()->toDateTimeString(),
        ];
    }

    /**
     * Delete a document from cloud storage
     *
     * @param string $path (Cloudinary public_id)
     * @return bool
     */
    public function deleteDocument(string $path): bool
    {
        try {
            // Use Cloudinary UploadApi destroy method with public_id
            cloudinary()->uploadApi()->destroy($path);
            return true;
        } catch (\Exception $e) {
            \Log::error('Document delete failed', ['path' => $path, 'error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Get document URL
     *
     * @param string $path
     * @return string|null
     */
    public function getDocumentUrl(string $path): ?string
    {
        try {
            // For Cloudinary, we can add transformations to the URL
            return cloudinary()->getUrl($path);
        } catch (\Exception $e) {
            return null;
        }
    }
    
    /**
     * Get optimized image URL with transformations
     *
     * @param string $path
     * @param array $options (width, height, crop, quality)
     * @return string|null
     */
    public function getOptimizedUrl(string $path, array $options = []): ?string
    {
        try {
            $transformation = [
                'quality' => $options['quality'] ?? 'auto:good',
                'fetch_format' => 'auto',
            ];
            
            if (isset($options['width'])) {
                $transformation['width'] = $options['width'];
            }
            
            if (isset($options['height'])) {
                $transformation['height'] = $options['height'];
            }
            
            if (isset($options['crop'])) {
                $transformation['crop'] = $options['crop'];
            }
            
            return cloudinary()->getUrl($path, $transformation);
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Validate uploaded document
     *
     * @param UploadedFile $file
     * @throws \Illuminate\Validation\ValidationException
     */
    public function validateDocument(UploadedFile $file): void
    {
        // Check file size
        if ($file->getSize() > $this->maxFileSize * 1024) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'document' => 'File size must not exceed 10MB.',
            ]);
        }

        // Check file type
        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, $this->allowedMimes)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'document' => 'File must be a JPG, PNG, or PDF.',
            ]);
        }
    }

    /**
     * Delete all documents for a tenant
     *
     * @param int $userId
     * @param int $tenantId
     * @return bool
     */
    public function deleteTenantDocuments(int $userId, int $tenantId): bool
    {
        try {
            // Get environment prefix
            $envPrefix = Str::slug(config('app.name', 'tenantbox')) . '_' . config('app.env', 'local');
            
            // Folder prefix: tenantbox_local/user_1/tenant_2
            $folderPrefix = "{$envPrefix}/user_{$userId}/tenant_{$tenantId}";
            
            // Delete all resources with this prefix
            cloudinary()->admin()->deleteAssetsByPrefix($folderPrefix);
            
            return true;
        } catch (\Exception $e) {
            \Log::error('Tenant documents delete failed', [
                'user_id' => $userId,
                'tenant_id' => $tenantId,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }
}
