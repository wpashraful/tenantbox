<template>
  <div class="document-upload-container">
    <div class="upload-area" 
         :class="{ 'drag-over': isDragging, 'has-document': hasDocument }"
         @dragover.prevent="isDragging = true"
         @dragleave.prevent="isDragging = false"
         @drop.prevent="handleDrop">
      
      <!-- Show existing document -->
      <div v-if="hasDocument" class="document-preview">
        <div class="preview-content">
          <!-- Image preview -->
          <img v-if="isImage" :src="documentUrl" :alt="documentType" class="preview-image" />
          
          <!-- PDF icon -->
          <div v-else class="pdf-icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-16 h-16">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
            </svg>
            <p class="text-sm text-gray-600 mt-2">{{ existingDocument?.original_name }}</p>
          </div>
        </div>
        
        <div class="document-actions">
          <a :href="documentUrl" target="_blank" class="btn-view">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            View
          </a>
          <button @click="handleDelete" class="btn-delete" :disabled="isDeleting">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
              <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
            </svg>
            {{ isDeleting ? 'Deleting...' : 'Delete' }}
          </button>
        </div>
      </div>

      <!-- Upload area -->
      <div v-else class="upload-prompt">
        <input 
          type="file" 
          ref="fileInput"
          @change="handleFileSelect"
          accept=".jpg,.jpeg,.png,.pdf"
          class="hidden"
        />
        
        <div class="upload-icon">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
          </svg>
        </div>
        
        <p class="upload-text">
          <button @click="$refs.fileInput.click()" class="text-blue-600 hover:text-blue-700 font-medium">
            Click to upload
          </button>
          or drag and drop
        </p>
        <p class="upload-hint">JPG, PNG or PDF (max. 10MB)</p>
        
        <!-- Upload progress -->
        <div v-if="isUploading" class="upload-progress">
          <div class="progress-bar">
            <div class="progress-fill" :style="{ width: uploadProgress + '%' }"></div>
          </div>
          <p class="text-sm text-gray-600 mt-2">Uploading... {{ uploadProgress }}%</p>
        </div>
      </div>
    </div>

    <!-- Error message -->
    <p v-if="errorMessage" class="error-message">{{ errorMessage }}</p>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import Swal from 'sweetalert2';

const props = defineProps({
  documentType: {
    type: String,
    required: true,
    validator: (value) => ['nid', 'photo', 'agreement', 'additional'].includes(value)
  },
  existingDocument: {
    type: Object,
    default: null
  },
  tenantId: {
    type: Number,
    required: true
  }
});

const isDragging = ref(false);
const isUploading = ref(false);
const isDeleting = ref(false);
const uploadProgress = ref(0);
const errorMessage = ref('');
const fileInput = ref(null);

const hasDocument = computed(() => props.existingDocument && props.existingDocument.url);
const documentUrl = computed(() => props.existingDocument?.url);
const isImage = computed(() => {
  if (!props.existingDocument?.mime_type) return false;
  return props.existingDocument.mime_type.startsWith('image/');
});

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
  formData.append('document_type', props.documentType);
  
  // Debug logging
  console.log('Upload started:', {
    tenantId: props.tenantId,
    documentType: props.documentType,
    fileName: file.name,
    fileSize: file.size
  });
  
  // Check if route exists
  try {
    const uploadUrl = route('tenants.documents.upload', props.tenantId);
    console.log('✅ Upload URL:', uploadUrl);
  } catch (error) {
    console.error('❌ Route generation failed:', error.message);
    console.error('Full error:', error);
    
    // Show user-friendly error
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: 'error',
      title: 'Route error: ' + error.message,
      showConfirmButton: false,
      timer: 5000,
      timerProgressBar: true
    });
    
    errorMessage.value = 'Route not found. Please refresh the page.';
    return;
  }
  
  isUploading.value = true;
  uploadProgress.value = 0;
  
  // Simulate progress (Inertia doesn't provide real upload progress)
  const progressInterval = setInterval(() => {
    if (uploadProgress.value < 90) {
      uploadProgress.value += 10;
    }
  }, 200);
  
  console.log('🚀 Starting Inertia POST request...');
  
  router.post(route('tenants.documents.upload', props.tenantId), formData, {
    preserveState: false, // Force full page reload to get fresh data
    preserveScroll: true, // Keep scroll position
    onStart: () => {
      console.log('📤 Request started');
    },
    onProgress: (progress) => {
      console.log('📊 Upload progress:', progress);
    },
    onSuccess: () => {
      uploadProgress.value = 100;
      clearInterval(progressInterval);
      setTimeout(() => {
        isUploading.value = false;
        uploadProgress.value = 0;
        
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
      console.error('❌ Upload error:', errors);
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
    },
    onFinish: () => {
      console.log('✅ Request finished (success or error)');
    }
  });
};

const handleDelete = () => {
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
      isDeleting.value = true;
      
      router.delete(route('tenants.documents.delete', { id: props.tenantId, type: props.documentType }), {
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
          isDeleting.value = false;
        }
      });
    }
  });
};
</script>

<style scoped>
.document-upload-container {
  width: 100%;
}

.upload-area {
  border: 2px dashed #d1d5db;
  border-radius: 0.5rem;
  padding: 2rem;
  text-align: center;
  transition: all 0.3s ease;
  background-color: #f9fafb;
}

.upload-area.drag-over {
  border-color: #3b82f6;
  background-color: #eff6ff;
}

.upload-area.has-document {
  border-color: #10b981;
  background-color: #f0fdf4;
}

.document-preview {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 1rem;
}

.preview-content {
  width: 100%;
  max-width: 300px;
}

.preview-image {
  width: 100%;
  height: auto;
  border-radius: 0.5rem;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.pdf-icon {
  display: flex;
  flex-direction: column;
  align-items: center;
  color: #ef4444;
}

.document-actions {
  display: flex;
  gap: 0.5rem;
}

.btn-view,
.btn-delete {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.5rem 1rem;
  border-radius: 0.375rem;
  font-size: 0.875rem;
  font-weight: 500;
  transition: all 0.2s;
}

.btn-view {
  background-color: #3b82f6;
  color: white;
  text-decoration: none;
}

.btn-view:hover {
  background-color: #2563eb;
}

.btn-delete {
  background-color: #ef4444;
  color: white;
  border: none;
  cursor: pointer;
}

.btn-delete:hover:not(:disabled) {
  background-color: #dc2626;
}

.btn-delete:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.upload-prompt {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.5rem;
}

.upload-icon {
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
  width: 100%;
  max-width: 300px;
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

.error-message {
  margin-top: 0.5rem;
  font-size: 0.875rem;
  color: #ef4444;
}

.hidden {
  display: none;
}
</style>
