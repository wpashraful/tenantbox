<template>
  <div class="additional-documents-section">
    <!-- Upload New Document -->
    <div class="upload-header">
      <h3 class="section-title">Additional Documents</h3>
      <button 
        @click="showUploadForm = !showUploadForm" 
        class="btn-add-document"
        :class="{ 'active': showUploadForm }"
      >
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        Upload New Document
      </button>
    </div>

    <!-- Upload Form (Collapsible) -->
    <div v-if="showUploadForm" class="upload-form">
      <div class="form-group">
        <label for="documentName" class="form-label">Document Name</label>
        <input
          id="documentName"
          v-model="documentName"
          type="text"
          placeholder="e.g., Insurance Policy, Pay Stub, Move-in Checklist"
          class="form-input"
          @keyup.enter="triggerFileInput"
        />
      </div>

      <div class="upload-area" 
           :class="{ 'drag-over': isDragging }"
           @dragover.prevent="isDragging = true"
           @dragleave.prevent="isDragging = false"
           @drop.prevent="handleDrop">
        
        <input 
          type="file" 
          ref="fileInput"
          @change="handleFileSelect"
          accept=".jpg,.jpeg,.png,.pdf"
          class="hidden"
        />
        
        <div class="upload-prompt">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="upload-icon">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
          </svg>
          
          <p class="upload-text">
            <button @click="triggerFileInput" class="text-blue-600 hover:text-blue-700 font-medium">
              Click to upload
            </button>
            or drag and drop
          </p>
          <p class="upload-hint">JPG, PNG or PDF (max. 10MB)</p>
        </div>

        <!-- Upload Progress -->
        <div v-if="isUploading" class="upload-progress">
          <div class="progress-bar">
            <div class="progress-fill" :style="{ width: uploadProgress + '%' }"></div>
          </div>
          <p class="progress-text">Uploading... {{ uploadProgress }}%</p>
        </div>
      </div>

      <!-- Error Message -->
      <p v-if="errorMessage" class="error-message">{{ errorMessage }}</p>
    </div>

    <!-- Documents List -->
    <div v-if="documents.length > 0" class="documents-list">
      <div 
        v-for="(doc, index) in documents" 
        :key="index"
        class="document-item"
      >
        <div class="document-info">
          <svg v-if="isPDF(doc)" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="doc-icon pdf">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
          </svg>
          <svg v-else xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="doc-icon image">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
          </svg>
          
          <div class="document-details">
            <p class="document-name">{{ doc.original_name }}</p>
            <p class="document-meta">{{ formatFileSize(doc.size) }} • {{ formatDate(doc.uploaded_at) }}</p>
          </div>
        </div>

        <div class="document-actions">
          <a :href="doc.url" target="_blank" class="btn-action view">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            View
          </a>
          <button @click="handleDelete(index)" class="btn-action delete" :disabled="isDeletingIndex === index">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
              <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
            </svg>
            {{ isDeletingIndex === index ? 'Deleting...' : 'Delete' }}
          </button>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else class="empty-state">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="empty-icon">
        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
      </svg>
      <p class="empty-text">No additional documents uploaded yet</p>
      <p class="empty-hint">Click "Upload New Document" to add insurance, pay stubs, or other files</p>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import Swal from 'sweetalert2';

const props = defineProps({
  documents: {
    type: Array,
    default: () => []
  },
  tenantId: {
    type: Number,
    required: true
  }
});

const showUploadForm = ref(false);
const documentName = ref('');
const isDragging = ref(false);
const isUploading = ref(false);
const uploadProgress = ref(0);
const errorMessage = ref('');
const fileInput = ref(null);
const isDeletingIndex = ref(null);

const isPDF = (doc) => {
  return doc.mime_type === 'application/pdf';
};

const formatFileSize = (bytes) => {
  if (bytes < 1024) return bytes + ' B';
  if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
  return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
};

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString('en-US', {
    month: 'short',
    day: 'numeric',
    year: 'numeric'
  });
};

const triggerFileInput = () => {
  if (!documentName.value.trim()) {
    errorMessage.value = 'Please enter a document name first';
    return;
  }
  fileInput.value?.click();
};

const handleDrop = (e) => {
  isDragging.value = false;
  const files = e.dataTransfer.files;
  if (files.length > 0) {
    uploadFile(files[0]);
  }
};

const handleFileSelect = (e) => {
  const files = e.target.files;
  if (files.length > 0) {
    uploadFile(files[0]);
  }
};

const uploadFile = (file) => {
  errorMessage.value = '';
  
  if (!documentName.value.trim()) {
    errorMessage.value = 'Please enter a document name first';
    return;
  }
  
  // Validate file size (10MB)
  if (file.size > 10 * 1024 * 1024) {
    errorMessage.value = 'File size must not exceed 10MB';
    return;
  }
  
  // Validate file type
  const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
  if (!allowedTypes.includes(file.type)) {
    errorMessage.value = 'File must be JPG, PNG, or PDF';
    return;
  }
  
  const formData = new FormData();
  formData.append('document', file);
  formData.append('document_type', 'additional');
  formData.append('document_name', documentName.value.trim());
  
  isUploading.value = true;
  uploadProgress.value = 0;
  
  // Simulate progress
  const progressInterval = setInterval(() => {
    if (uploadProgress.value < 90) {
      uploadProgress.value += 10;
    }
  }, 200);
  
  router.post(route('tenants.documents.upload', props.tenantId), formData, {
    preserveState: false, // Force full page reload to get fresh data
    preserveScroll: true, // Keep scroll position
    onSuccess: () => {
      uploadProgress.value = 100;
      clearInterval(progressInterval);
      setTimeout(() => {
        isUploading.value = false;
        uploadProgress.value = 0;
        documentName.value = '';
        showUploadForm.value = false;
        if (fileInput.value) fileInput.value.value = '';
        
        // Show success toast
        Swal.fire({
          toast: true,
          position: 'top-end',
          icon: 'success',
          title: 'Document uploaded successfully!',
          showConfirmButton: false,
          timer: 3000,
          timerProgressBar: true
        });
      }, 500);
    },
    onError: (errors) => {
      clearInterval(progressInterval);
      isUploading.value = false;
      uploadProgress.value = 0;
      const errorMsg = errors.document || errors.message || 'Upload failed';
      errorMessage.value = errorMsg;
      
      // Show error toast
      Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'error',
        title: errorMsg,
        showConfirmButton: false,
        timer: 4000,
        timerProgressBar: true
      });
    }
  });
};

const handleDelete = (index) => {
  Swal.fire({
    title: 'Delete Document?',
    text: 'This action cannot be undone.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#ef4444',
    cancelButtonColor: '#6b7280',
    confirmButtonText: 'Yes, delete it!',
    cancelButtonText: 'Cancel'
  }).then((result) => {
    if (result.isConfirmed) {
      isDeletingIndex.value = index;
      
      router.delete(route('tenants.documents.delete', { 
        id: props.tenantId, 
        type: 'additional' 
      }), {
        data: { index },
        onSuccess: () => {
          Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: 'Document deleted successfully!',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
          });
        },
        onError: () => {
          Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: 'Failed to delete document',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
          });
        },
        onFinish: () => {
          isDeletingIndex.value = null;
        }
      });
    }
  });
};
</script>

<style scoped>
.additional-documents-section {
  width: 100%;
}

.upload-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 1rem;
}

.section-title {
  font-size: 1.125rem;
  font-weight: 600;
  color: #1f2937;
}

.btn-add-document {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.5rem 1rem;
  background-color: #3b82f6;
  color: white;
  border: none;
  border-radius: 0.375rem;
  font-size: 0.875rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-add-document:hover {
  background-color: #2563eb;
}

.btn-add-document.active {
  background-color: #1e40af;
}

.upload-form {
  background-color: #f9fafb;
  border: 1px solid #e5e7eb;
  border-radius: 0.5rem;
  padding: 1.5rem;
  margin-bottom: 1.5rem;
}

.form-group {
  margin-bottom: 1rem;
}

.form-label {
  display: block;
  font-size: 0.875rem;
  font-weight: 500;
  color: #374151;
  margin-bottom: 0.5rem;
}

.form-input {
  width: 100%;
  padding: 0.5rem 0.75rem;
  border: 1px solid #d1d5db;
  border-radius: 0.375rem;
  font-size: 0.875rem;
  transition: all 0.2s;
}

.form-input:focus {
  outline: none;
  border-color: #3b82f6;
  ring: 2px;
  ring-color: #3b82f6;
}

.upload-area {
  border: 2px dashed #d1d5db;
  border-radius: 0.5rem;
  padding: 2rem;
  text-align: center;
  transition: all 0.3s;
  background-color: white;
}

.upload-area.drag-over {
  border-color: #3b82f6;
  background-color: #eff6ff;
}

.upload-prompt {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.5rem;
}

.upload-icon {
  width: 3rem;
  height: 3rem;
  color: #9ca3af;
}

.upload-text {
  font-size: 0.875rem;
  color: #6b7280;
}

.upload-hint {
  font-size: 0.75rem;
  color: #9ca3af;
}

.upload-progress {
  margin-top: 1rem;
}

.progress-bar {
  width: 100%;
  height: 0.5rem;
  background-color: #e5e7eb;
  border-radius: 9999px;
  overflow: hidden;
}

.progress-fill {
  height: 100%;
  background-color: #3b82f6;
  transition: width 0.3s ease;
}

.progress-text {
  margin-top: 0.5rem;
  font-size: 0.875rem;
  color: #6b7280;
  text-align: center;
}

.error-message {
  margin-top: 0.5rem;
  font-size: 0.875rem;
  color: #ef4444;
}

.documents-list {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.document-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1rem;
  background-color: white;
  border: 1px solid #e5e7eb;
  border-radius: 0.5rem;
  transition: all 0.2s;
}

.document-item:hover {
  border-color: #d1d5db;
  box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
}

.document-info {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  flex: 1;
}

.doc-icon {
  width: 2.5rem;
  height: 2.5rem;
  flex-shrink: 0;
}

.doc-icon.pdf {
  color: #ef4444;
}

.doc-icon.image {
  color: #3b82f6;
}

.document-details {
  flex: 1;
  min-width: 0;
}

.document-name {
  font-size: 0.875rem;
  font-weight: 500;
  color: #1f2937;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.document-meta {
  font-size: 0.75rem;
  color: #6b7280;
  margin-top: 0.25rem;
}

.document-actions {
  display: flex;
  gap: 0.5rem;
}

.btn-action {
  display: flex;
  align-items: center;
  gap: 0.375rem;
  padding: 0.375rem 0.75rem;
  border-radius: 0.375rem;
  font-size: 0.875rem;
  font-weight: 500;
  transition: all 0.2s;
  text-decoration: none;
}

.btn-action.view {
  background-color: #3b82f6;
  color: white;
}

.btn-action.view:hover {
  background-color: #2563eb;
}

.btn-action.delete {
  background-color: #ef4444;
  color: white;
  border: none;
  cursor: pointer;
}

.btn-action.delete:hover:not(:disabled) {
  background-color: #dc2626;
}

.btn-action.delete:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.empty-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 3rem 1rem;
  text-align: center;
}

.empty-icon {
  width: 4rem;
  height: 4rem;
  color: #d1d5db;
  margin-bottom: 1rem;
}

.empty-text {
  font-size: 0.875rem;
  font-weight: 500;
  color: #6b7280;
  margin-bottom: 0.25rem;
}

.empty-hint {
  font-size: 0.75rem;
  color: #9ca3af;
}

.hidden {
  display: none;
}
</style>
