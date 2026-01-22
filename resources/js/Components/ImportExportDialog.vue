<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { Download, Upload, FileSpreadsheet, AlertTriangle, CheckCircle2, X } from 'lucide-vue-next';
import Dialog from '@/Components/ui/dialog.vue';
import DialogContent from '@/Components/ui/dialog-content.vue';
import DialogDescription from '@/Components/ui/dialog-description.vue';
import DialogHeader from '@/Components/ui/dialog-header.vue';
import DialogTitle from '@/Components/ui/dialog-title.vue';
import Tabs from '@/Components/ui/tabs.vue';
import TabsContent from '@/Components/ui/tabs-content.vue';
import TabsList from '@/Components/ui/tabs-list.vue';
import TabsTrigger from '@/Components/ui/tabs-trigger.vue';
import Alert from '@/Components/ui/alert.vue';
import AlertDescription from '@/Components/ui/alert-description.vue';
import AlertTitle from '@/Components/ui/alert-title.vue';
import Button from '@/Components/ui/button.vue';
import FileUploadZone from '@/Components/FileUploadZone.vue';
import Swal from 'sweetalert2';

const props = defineProps({
  open: Boolean,
});

const emit = defineEmits(['update:open']);

const isOpen = computed({
  get: () => props.open,
  set: (value) => emit('update:open', value),
});

const activeTab = ref('export');
const selectedFile = ref(null);
const importType = ref('tenants');
const isUploading = ref(false);
const importResult = ref(null);

// Export filter state
const exportFilterType = ref('all');
const selectedExportMonth = ref(new Date().toISOString().slice(0, 7)); // YYYY-MM format
const selectedExportYear = ref(new Date().getFullYear().toString());
const customStartDate = ref('');
const customEndDate = ref('');

const buildFilterParams = () => {
  const params = new URLSearchParams();
  params.append('filter_type', exportFilterType.value);
  
  if (exportFilterType.value === 'specific_month') {
    params.append('month', selectedExportMonth.value);
  } else if (exportFilterType.value === 'ytd') {
    params.append('year', selectedExportYear.value);
  } else if (exportFilterType.value === 'custom') {
    if (customStartDate.value && customEndDate.value) {
      params.append('start_date', customStartDate.value);
      params.append('end_date', customEndDate.value);
    }
  }
  
  return params.toString();
};

const handleExportTenants = () => {
  const params = buildFilterParams();
  window.location.href = route('export.tenants') + '?' + params;
  Swal.fire({
    icon: 'success',
    title: 'Export Started',
    text: 'Your tenant data is being downloaded...',
    timer: 2000,
    showConfirmButton: false,
  });
};

const handleExportPayments = () => {
  const params = buildFilterParams();
  window.location.href = route('export.payments') + '?' + params;
  Swal.fire({
    icon: 'success',
    title: 'Export Started',
    text: 'Your payment data is being downloaded...',
    timer: 2000,
    showConfirmButton: false,
  });
};

const handleDownloadTemplate = (type) => {
  const url = type === 'tenants' 
    ? route('templates.tenant')
    : route('templates.payment');
  
  window.location.href = url;
  
  Swal.fire({
    icon: 'info',
    title: 'Template Downloaded',
    text: 'Fill in the template with your data and upload it back.',
    timer: 3000,
    showConfirmButton: false,
  });
};

const handleImport = () => {
  if (!selectedFile.value) {
    Swal.fire({
      icon: 'error',
      title: 'No File Selected',
      text: 'Please select a file to import.',
    });
    return;
  }

  isUploading.value = true;
  importResult.value = null;

  const formData = new FormData();
  formData.append('file', selectedFile.value);

  const url = importType.value === 'tenants'
    ? route('import.tenants')
    : route('import.payments');

  router.post(url, formData, {
    forceFormData: true,
    preserveScroll: true,
    onSuccess: (page) => {
      isUploading.value = false;
      selectedFile.value = null;
      
      const flash = page.props.flash || {};
      
      if (flash.import_errors && flash.import_errors.length > 0) {
        // Show partial success with errors
        importResult.value = {
          success: true,
          message: flash.message,
          stats: flash.import_stats,
          errors: flash.import_errors,
        };
      } else if (flash.success) {
        // Complete success
        Swal.fire({
          icon: 'success',
          title: 'Import Successful',
          text: flash.success,
          timer: 3000,
        });
        isOpen.value = false;
        
        // Reload the page to show new data
        router.reload({ only: ['tenants', 'rentStatus', 'stats'] });
      }
    },
    onError: (errors) => {
      isUploading.value = false;
      
      Swal.fire({
        icon: 'error',
        title: 'Import Failed',
        text: errors.file || errors.message || 'An error occurred during import.',
      });
    },
  });
};

const closeDialog = () => {
  isOpen.value = false;
  selectedFile.value = null;
  importResult.value = null;
  activeTab.value = 'export';
};
</script>

<template>
  <Dialog :open="isOpen" @update:open="closeDialog">
    <DialogContent class="max-w-3xl max-h-[90vh] overflow-y-auto">
      <DialogHeader>
        <DialogTitle class="flex items-center gap-2">
          <FileSpreadsheet class="h-5 w-5" />
          Import / Export Data
        </DialogTitle>
        <DialogDescription>
          Export your data to Excel or import data from spreadsheets
        </DialogDescription>
      </DialogHeader>

      <Tabs v-model="activeTab" class="w-full">
        <TabsList class="grid w-full grid-cols-2">
          <TabsTrigger value="export">
            <Download class="h-4 w-4 mr-2" />
            Export
          </TabsTrigger>
          <TabsTrigger value="import">
            <Upload class="h-4 w-4 mr-2" />
            Import
          </TabsTrigger>
        </TabsList>

        <!-- Export Tab -->
        <TabsContent value="export" class="space-y-4 mt-4">
          <!-- Date Filter Section -->
          <div class="border rounded-lg p-4 bg-muted/30">
            <h3 class="font-semibold mb-3">Date Range Filter</h3>
            
            <!-- Filter Type Selector -->
            <div class="space-y-3">
              <div class="grid grid-cols-1 gap-2">
                <label class="flex items-center gap-2 cursor-pointer">
                  <input 
                    type="radio" 
                    v-model="exportFilterType" 
                    value="all" 
                    class="w-4 h-4 text-primary"
                  />
                  <span class="font-medium">All Time</span>
                  <span class="text-xs text-muted-foreground ml-auto">Export all data</span>
                </label>
                
                <label class="flex items-center gap-2 cursor-pointer">
                  <input 
                    type="radio" 
                    v-model="exportFilterType" 
                    value="current_month" 
                    class="w-4 h-4 text-primary"
                  />
                  <span class="font-medium">Current Month</span>
                  <span class="text-xs text-muted-foreground ml-auto">{{ new Date().toLocaleDateString('en-US', { month: 'long', year: 'numeric' }) }}</span>
                </label>
                
                <label class="flex items-center gap-2 cursor-pointer">
                  <input 
                    type="radio" 
                    v-model="exportFilterType" 
                    value="specific_month" 
                    class="w-4 h-4 text-primary"
                  />
                  <span class="font-medium">Specific Month</span>
                </label>
                
                <div v-if="exportFilterType === 'specific_month'" class="ml-6 mt-2">
                  <input 
                    type="month" 
                    v-model="selectedExportMonth" 
                    class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                  />
                </div>
                
                <label class="flex items-center gap-2 cursor-pointer">
                  <input 
                    type="radio" 
                    v-model="exportFilterType" 
                    value="ytd" 
                    class="w-4 h-4 text-primary"
                  />
                  <span class="font-medium">Year-to-Date</span>
                </label>
                
                <div v-if="exportFilterType === 'ytd'" class="ml-6 mt-2">
                  <select 
                    v-model="selectedExportYear" 
                    class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                  >
                    <option v-for="year in [2026, 2025, 2024, 2023]" :key="year" :value="year.toString()">{{ year }}</option>
                  </select>
                </div>
                
                <label class="flex items-center gap-2 cursor-pointer">
                  <input 
                    type="radio" 
                    v-model="exportFilterType" 
                    value="custom" 
                    class="w-4 h-4 text-primary"
                  />
                  <span class="font-medium">Custom Range</span>
                </label>
                
                <div v-if="exportFilterType === 'custom'" class="ml-6 mt-2 space-y-2">
                  <div>
                    <label class="text-xs text-muted-foreground">Start Date</label>
                    <input 
                      type="date" 
                      v-model="customStartDate" 
                      class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                    />
                  </div>
                  <div>
                    <label class="text-xs text-muted-foreground">End Date</label>
                    <input 
                      type="date" 
                      v-model="customEndDate" 
                      class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                    />
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Export Buttons -->
          <div class="space-y-3">
            <div class="border rounded-lg p-4 hover:bg-accent/50 transition-colors">
              <div class="flex items-center justify-between">
                <div>
                  <h3 class="font-semibold">Export Tenants</h3>
                  <p class="text-sm text-muted-foreground">
                    Download tenant data for selected date range
                  </p>
                </div>
                <Button @click="handleExportTenants" class="gap-2">
                  <Download class="h-4 w-4" />
                  Download
                </Button>
              </div>
            </div>

            <div class="border rounded-lg p-4 hover:bg-accent/50 transition-colors">
              <div class="flex items-center justify-between">
                <div>
                  <h3 class="font-semibold">Export Payments</h3>
                  <p class="text-sm text-muted-foreground">
                    Download payment records for selected date range
                  </p>
                </div>
                <Button @click="handleExportPayments" class="gap-2">
                  <Download class="h-4 w-4" />
                  Download
                </Button>
              </div>
            </div>
          </div>

          <Alert>
            <FileSpreadsheet class="h-4 w-4" />
            <AlertTitle>Export Format</AlertTitle>
            <AlertDescription>
              Files are exported in Excel (.xlsx) format with formatted headers and styling.
              You can open them in Excel, Google Sheets, or any spreadsheet application.
            </AlertDescription>
          </Alert>
        </TabsContent>

        <!-- Import Tab -->
        <TabsContent value="import" class="space-y-4 mt-4">
          <div class="space-y-4">
            <!-- Import Type Selector -->
            <div>
              <label class="text-sm font-medium mb-2 block">Import Type</label>
              <div class="grid grid-cols-2 gap-2">
                <button
                  @click="importType = 'tenants'"
                  :class="[
                    'p-3 border rounded-lg text-left transition-colors',
                    importType === 'tenants'
                      ? 'border-primary bg-primary/5'
                      : 'border-border hover:border-primary/50'
                  ]"
                >
                  <div class="font-medium">Tenants</div>
                  <div class="text-xs text-muted-foreground">Import tenant records</div>
                </button>
                <button
                  @click="importType = 'payments'"
                  :class="[
                    'p-3 border rounded-lg text-left transition-colors',
                    importType === 'payments'
                      ? 'border-primary bg-primary/5'
                      : 'border-border hover:border-primary/50'
                  ]"
                >
                  <div class="font-medium">Payments</div>
                  <div class="text-xs text-muted-foreground">Import payment records</div>
                </button>
              </div>
            </div>

            <!-- Template Download -->
            <Alert>
              <FileSpreadsheet class="h-4 w-4" />
              <AlertTitle>Need a template?</AlertTitle>
              <AlertDescription class="flex items-center justify-between">
                <span>Download a pre-formatted template to ensure your data is correctly structured.</span>
                <Button
                  @click="handleDownloadTemplate(importType)"
                  variant="outline"
                  size="sm"
                  class="gap-2 ml-2"
                >
                  <Download class="h-3 w-3" />
                  Template
                </Button>
              </AlertDescription>
            </Alert>

            <!-- File Upload -->
            <div>
              <label class="text-sm font-medium mb-2 block">Upload File</label>
              <FileUploadZone v-model="selectedFile" />
            </div>

            <!-- Import Button -->
            <Button
              @click="handleImport"
              :disabled="!selectedFile || isUploading"
              class="w-full gap-2"
              size="lg"
            >
              <Upload class="h-4 w-4" />
              {{ isUploading ? 'Importing...' : 'Import Data' }}
            </Button>

            <!-- Import Result -->
            <div v-if="importResult" class="space-y-4">
              <Alert :variant="importResult.errors.length > 0 ? 'warning' : 'default'">
                <component
                  :is="importResult.errors.length > 0 ? AlertTriangle : CheckCircle2"
                  class="h-4 w-4"
                />
                <AlertTitle>
                  {{ importResult.errors.length > 0 ? 'Import Completed with Errors' : 'Import Successful' }}
                </AlertTitle>
                <AlertDescription>
                  <div class="space-y-1">
                    <p v-if="importResult.stats.imported">
                      ✅ {{ importResult.stats.imported }} records imported successfully
                    </p>
                    <p v-if="importResult.stats.updated">
                      🔄 {{ importResult.stats.updated }} records updated
                    </p>
                    <p v-if="importResult.stats.skipped">
                      ❌ {{ importResult.stats.skipped }} records skipped (errors)
                    </p>
                  </div>
                </AlertDescription>
              </Alert>

              <!-- Error Table -->
              <div v-if="importResult.errors.length > 0" class="border rounded-lg">
                <div class="p-3 bg-muted border-b">
                  <h4 class="font-semibold text-sm">Import Errors</h4>
                  <p class="text-xs text-muted-foreground">
                    Please fix these errors and try importing again
                  </p>
                </div>
                <div class="max-h-64 overflow-y-auto">
                  <table class="w-full text-sm">
                    <thead class="bg-muted/50 sticky top-0">
                      <tr class="border-b">
                        <th class="text-left p-2 font-medium">Row</th>
                        <th class="text-left p-2 font-medium">Field</th>
                        <th class="text-left p-2 font-medium">Error</th>
                        <th class="text-left p-2 font-medium">Value</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr
                        v-for="(error, index) in importResult.errors"
                        :key="index"
                        class="border-b hover:bg-muted/30"
                      >
                        <td class="p-2">{{ error.row }}</td>
                        <td class="p-2 font-mono text-xs">{{ error.field }}</td>
                        <td class="p-2 text-destructive">{{ error.message }}</td>
                        <td class="p-2 text-muted-foreground truncate max-w-[200px]">
                          {{ error.value }}
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

            <!-- Import Instructions -->
            <Alert>
              <AlertTriangle class="h-4 w-4" />
              <AlertTitle>Important Notes</AlertTitle>
              <AlertDescription class="text-xs space-y-1">
                <p>• Dates can be in various formats: YYYY-MM-DD, DD/MM/YYYY, MM/DD/YYYY, or Excel serial numbers</p>
                <p>• For tenants: Existing records (matched by email) will be updated</p>
                <p>• For payments: Duplicate payments will be skipped automatically</p>
                <p>• Invalid rows will be skipped, and valid rows will be imported</p>
              </AlertDescription>
            </Alert>
          </div>
        </TabsContent>
      </Tabs>
    </DialogContent>
  </Dialog>
</template>
