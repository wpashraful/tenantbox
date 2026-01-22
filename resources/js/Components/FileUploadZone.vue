<script setup>
import { ref, computed } from 'vue';
import { Upload, X, FileSpreadsheet } from 'lucide-vue-next';

const props = defineProps({
  accept: {
    type: String,
    default: '.xlsx,.xls,.csv'
  },
  maxSize: {
    type: Number,
    default: 10 // MB
  },
  modelValue: {
    type: File,
    default: null
  }
});

const emit = defineEmits(['update:modelValue']);

const isDragging = ref(false);
const fileInput = ref(null);
const error = ref('');

const selectedFile = computed({
  get: () => props.modelValue,
  set: (value) => emit('update:modelValue', value)
});

const formatFileSize = (bytes) => {
  if (bytes === 0) return '0 Bytes';
  const k = 1024;
  const sizes = ['Bytes', 'KB', 'MB', 'GB'];
  const i = Math.floor(Math.log(bytes) / Math.log(k));
  return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
};

const validateFile = (file) => {
  error.value = '';
  
  // Check file type
  const validExtensions = props.accept.split(',').map(ext => ext.trim());
  const fileExtension = '.' + file.name.split('.').pop().toLowerCase();
  
  if (!validExtensions.includes(fileExtension)) {
    error.value = `Invalid file type. Please upload ${props.accept} files only.`;
    return false;
  }
  
  // Check file size
  const maxSizeBytes = props.maxSize * 1024 * 1024;
  if (file.size > maxSizeBytes) {
    error.value = `File size exceeds ${props.maxSize}MB limit.`;
    return false;
  }
  
  return true;
};

const handleFileSelect = (event) => {
  const file = event.target.files[0];
  if (file && validateFile(file)) {
    selectedFile.value = file;
  }
};

const handleDrop = (event) => {
  isDragging.value = false;
  const file = event.dataTransfer.files[0];
  if (file && validateFile(file)) {
    selectedFile.value = file;
  }
};

const handleDragOver = (event) => {
  event.preventDefault();
  isDragging.value = true;
};

const handleDragLeave = () => {
  isDragging.value = false;
};

const removeFile = () => {
  selectedFile.value = null;
  error.value = '';
  if (fileInput.value) {
    fileInput.value.value = '';
  }
};

const openFilePicker = () => {
  fileInput.value?.click();
};
</script>

<template>
  <div class="space-y-2">
    <div
      @drop.prevent="handleDrop"
      @dragover.prevent="handleDragOver"
      @dragleave="handleDragLeave"
      @click="openFilePicker"
      :class="[
        'border-2 border-dashed rounded-lg p-8 text-center cursor-pointer transition-colors',
        isDragging ? 'border-primary bg-primary/5' : 'border-border hover:border-primary/50',
        error ? 'border-destructive' : ''
      ]"
    >
      <input
        ref="fileInput"
        type="file"
        :accept="accept"
        @change="handleFileSelect"
        class="hidden"
      />
      
      <div v-if="!selectedFile" class="space-y-2">
        <Upload class="h-12 w-12 mx-auto text-muted-foreground" />
        <div>
          <p class="text-sm font-medium">
            Drop your file here or click to browse
          </p>
          <p class="text-xs text-muted-foreground mt-1">
            Accepts {{ accept }} files (max {{ maxSize }}MB)
          </p>
        </div>
      </div>
      
      <div v-else class="flex items-center justify-center gap-3">
        <FileSpreadsheet class="h-8 w-8 text-primary" />
        <div class="text-left flex-1">
          <p class="text-sm font-medium">{{ selectedFile.name }}</p>
          <p class="text-xs text-muted-foreground">{{ formatFileSize(selectedFile.size) }}</p>
        </div>
        <button
          @click.stop="removeFile"
          class="p-1 hover:bg-destructive/10 rounded-full transition-colors"
        >
          <X class="h-5 w-5 text-destructive" />
        </button>
      </div>
    </div>
    
    <p v-if="error" class="text-sm text-destructive">
      {{ error }}
    </p>
  </div>
</template>
