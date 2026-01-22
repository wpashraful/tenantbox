<script setup>
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Save, Upload, Building2, CreditCard, Settings as SettingsIcon, Mail } from 'lucide-vue-next';
import Button from '@/Components/ui/button.vue';
import Header from '@/Components/Header.vue';
import Swal from 'sweetalert2';

const props = defineProps({
  settings: Object,
  user: Object
});

const form = useForm({
  company_name: props.settings.company_name || '',
  address: props.settings.address || '',
  phone: props.settings.phone || '',
  email: props.settings.email || '',
  bkash_number: props.settings.bkash_number || '',
  bank_name: props.settings.bank_name || '',
  bank_account: props.settings.bank_account || '',
  payment_instructions: props.settings.payment_instructions || '',
  default_due_date: props.settings.default_due_date || 5,
  currency: props.settings.currency || 'USD',
  timezone: props.settings.timezone || 'Asia/Dhaka',
  reminder_day: props.settings.reminder_day || 1,
  reminder_time: props.settings.reminder_time || '09:00',
});

const logoFile = ref(null);
const logoPreview = ref(props.settings.logo_url || null);

const handleLogoChange = (event) => {
  const file = event.target.files[0];
  if (file) {
    logoFile.value = file;
    logoPreview.value = URL.createObjectURL(file);
  }
};

const uploadLogo = () => {
  if (!logoFile.value) return;
  
  const formData = new FormData();
  formData.append('logo', logoFile.value);
  
  router.post('/settings/logo', formData, {
    preserveScroll: true,
    onSuccess: () => {
      logoFile.value = null;
      Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: 'Logo uploaded successfully!',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
      });
    },
    onError: () => {
      Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'error',
        title: 'Failed to upload logo',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
      });
    }
  });
};

const submit = () => {
  form.put('/settings', {
    preserveScroll: true,
    onSuccess: () => {
      Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: 'Settings saved successfully!',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
      });
    },
    onError: () => {
      Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'error',
        title: 'Failed to save settings',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
      });
    }
  });
};


// Auto-Email Toggle
const autoEmailEnabled = ref(props.settings.auto_email_enabled || false);
const isTogglingEmail = ref(false);

const toggleAutoEmail = () => {
  router.post('/settings/toggle-auto-email', {}, {
    preserveScroll: true,
    onBefore: () => {
      isTogglingEmail.value = true;
    },
    onSuccess: () => {
      // Toggle the local state
      autoEmailEnabled.value = !autoEmailEnabled.value;
      
      Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: autoEmailEnabled.value 
          ? 'Monthly rent reminder emails enabled' 
          : 'Monthly rent reminder emails disabled',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
      });
    },
    onError: (errors) => {
      console.error('Toggle error:', errors);
      
      Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'error',
        title: 'Failed to toggle auto-email setting',
        text: Object.values(errors).join(', ') || 'Please try again',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
      });
    },
    onFinish: () => {
      isTogglingEmail.value = false;
    }
  });
};

// Helper function to get day suffix (1st, 2nd, 3rd, etc.)
const getDaySuffix = (day) => {
  if (day >= 11 && day <= 13) return 'th';
  switch (day % 10) {
    case 1: return 'st';
    case 2: return 'nd';
    case 3: return 'rd';
    default: return 'th';
  }
};

// Manual send reminders
const isSendingReminders = ref(false);

const sendRemindersNow = () => {
  Swal.fire({
    title: 'Send Reminder Emails Now?',
    text: 'This will send reminder emails to all tenants with unpaid rent (past their due date).',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Yes, Send Now',
    cancelButtonText: 'Cancel',
  }).then((result) => {
    if (result.isConfirmed) {
      isSendingReminders.value = true;
      
      router.post('/settings/send-reminders-now', {}, {
        preserveScroll: true,
        onSuccess: (page) => {
          isSendingReminders.value = false;
          
          const message = page.props.flash?.message || page.props.message || 'Reminders sent successfully!';
          
          Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: message,
            showConfirmButton: false,
            timer: 5000,
            timerProgressBar: true,
          });
        },
        onError: (errors) => {
          isSendingReminders.value = false;
          
          Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: 'Failed to send reminders',
            text: Object.values(errors).join(', ') || 'Please try again',
            showConfirmButton: false,
            timer: 5000,
            timerProgressBar: true,
          });
        },
        onFinish: () => {
          isSendingReminders.value = false;
        }
      });
    }
  });
};


</script>

<template>
  <div class="min-h-screen bg-background">
    <Head title="Settings" />
    <Header :user="user" />
    
    <main class="container py-8">
      <!-- Page Header -->
      <div class="mb-8">
        <h1 class="text-2xl font-bold text-foreground">Settings</h1>
        <p class="text-muted-foreground">
          Manage your company information, payment details, and preferences
        </p>
      </div>

      <form @submit.prevent="submit" class="space-y-6">
        <!-- Company Information Section -->
        <div class="rounded-lg border border-border bg-card p-6">
          <div class="mb-4 flex items-center gap-2">
            <Building2 class="h-5 w-5 text-primary" />
            <h2 class="text-lg font-semibold text-foreground">Company Information</h2>
          </div>

          <div class="grid gap-4 md:grid-cols-2">
            <div class="space-y-2">
              <label class="text-sm font-medium text-foreground">Company/Landlord Name</label>
              <input
                v-model="form.company_name"
                type="text"
                placeholder="Rahman Villa"
                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
              />
            </div>

            <div class="space-y-2">
              <label class="text-sm font-medium text-foreground">Email</label>
              <input
                v-model="form.email"
                type="email"
                placeholder="contact@example.com"
                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
              />
            </div>

            <div class="space-y-2">
              <label class="text-sm font-medium text-foreground">Phone</label>
              <input
                v-model="form.phone"
                type="text"
                placeholder="+880 1XXX-XXXXXX"
                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
              />
            </div>

            <div class="space-y-2 md:col-span-2">
              <label class="text-sm font-medium text-foreground">Address</label>
              <textarea
                v-model="form.address"
                rows="3"
                placeholder="123 Main Street, Dhaka, Bangladesh"
                class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
              ></textarea>
            </div>

            <div class="space-y-2 md:col-span-2">
              <label class="text-sm font-medium text-foreground">Logo</label>
              <div class="flex items-center gap-4">
                <div v-if="logoPreview" class="h-20 w-20 rounded-md border border-border overflow-hidden">
                  <img :src="logoPreview" alt="Logo" class="h-full w-full object-cover" />
                </div>
                <div class="flex-1 space-y-2">
                  <input
                    type="file"
                    accept="image/*"
                    @change="handleLogoChange"
                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm file:border-0 file:bg-transparent file:text-sm file:font-medium"
                  />
                  <Button
                    v-if="logoFile"
                    type="button"
                    @click="uploadLogo"
                    size="sm"
                    variant="outline"
                    class="gap-2"
                  >
                    <Upload class="h-4 w-4" />
                    Upload Logo
                  </Button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Payment Instructions Section -->
        <div class="rounded-lg border border-border bg-card p-6">
          <div class="mb-4 flex items-center gap-2">
            <CreditCard class="h-5 w-5 text-primary" />
            <h2 class="text-lg font-semibold text-foreground">Payment Instructions</h2>
          </div>

          <div class="grid gap-4 md:grid-cols-2">
            <div class="space-y-2">
              <label class="text-sm font-medium text-foreground">bKash/Mobile Number</label>
              <input
                v-model="form.bkash_number"
                type="text"
                placeholder="01XXX-XXXXXX"
                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
              />
            </div>

            <div class="space-y-2">
              <label class="text-sm font-medium text-foreground">Bank Name</label>
              <input
                v-model="form.bank_name"
                type="text"
                placeholder="Dutch-Bangla Bank"
                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
              />
            </div>

            <div class="space-y-2 md:col-span-2">
              <label class="text-sm font-medium text-foreground">Bank Account Number</label>
              <input
                v-model="form.bank_account"
                type="text"
                placeholder="XXXX-XXXX-XXXX-XXXX"
                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
              />
            </div>

            <div class="space-y-2 md:col-span-2">
              <label class="text-sm font-medium text-foreground">Payment Instructions</label>
              <textarea
                v-model="form.payment_instructions"
                rows="3"
                placeholder="Please include your flat number in the reference when making payment"
                class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
              ></textarea>
            </div>
          </div>
        </div>

        <!-- Auto-Email Reminder Section -->
        <div class="rounded-lg border border-border bg-card p-6">
          <div class="mb-4 flex items-center gap-2">
            <Mail class="h-5 w-5 text-primary" />
            <h2 class="text-lg font-semibold text-foreground">Email Automation</h2>
          </div>

          <div class="space-y-4">
            <div class="flex items-start justify-between gap-4 rounded-lg border border-border bg-muted/50 p-4">
              <div class="flex-1">
                <div class="flex items-center gap-2 mb-1">
                  <h3 class="font-semibold text-foreground">Monthly Rent Reminder Emails</h3>
                  <span 
                    :class="[
                      'px-2 py-0.5 text-xs font-medium rounded-full',
                      autoEmailEnabled 
                        ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400' 
                        : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-400'
                    ]"
                  >
                    {{ autoEmailEnabled ? 'ON' : 'OFF' }}
                  </span>
                </div>
                <p class="text-sm text-muted-foreground">
                  Automatically send rent payment reminders to tenants who haven't paid for the current month. 
                  Emails are sent only to your tenants when this feature is enabled.
                </p>
              </div>
              
              <button
                type="button"
                @click="toggleAutoEmail"
                :disabled="isTogglingEmail"
                :class="[
                  'relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:opacity-50',
                  autoEmailEnabled ? 'bg-primary' : 'bg-input'
                ]"
              >
                <span
                  :class="[
                    'inline-block h-4 w-4 transform rounded-full bg-white shadow-lg transition-transform',
                    autoEmailEnabled ? 'translate-x-6' : 'translate-x-1'
                  ]"
                />
              </button>
            </div>

            <!-- Reminder Schedule Settings (shown when auto-email is enabled) -->
            <div v-if="autoEmailEnabled" class="space-y-4 mt-4">
              <div class="grid gap-4 md:grid-cols-2">
                <div class="space-y-2">
                  <label class="text-sm font-medium text-foreground">Reminder Day of Month</label>
                  <input
                    v-model.number="form.reminder_day"
                    type="number"
                    min="1"
                    max="31"
                    placeholder="1"
                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                  />
                  <p class="text-xs text-muted-foreground">Day of month to send reminders (1-31)</p>
                </div>

                <div class="space-y-2">
                  <label class="text-sm font-medium text-foreground">Reminder Time</label>
                  <input
                    v-model="form.reminder_time"
                    type="time"
                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                  />
                  <p class="text-xs text-muted-foreground">Time of day to send reminders (24-hour format)</p>
                </div>
              </div>
            </div>

            <!-- Send Now Button -->
            <div v-if="autoEmailEnabled" class="flex justify-end">
              <button
                type="button"
                @click="sendRemindersNow"
                :disabled="isSendingReminders"
                class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-primary-foreground rounded-md hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
              >
                <Mail class="h-4 w-4" />
                <span v-if="!isSendingReminders">Send Reminders Now</span>
                <span v-else>Sending...</span>
              </button>
            </div>

            <div v-if="autoEmailEnabled" class="rounded-lg bg-blue-50 dark:bg-blue-950/30 border border-blue-200 dark:border-blue-900 p-4">
              <div class="flex gap-3">
                <div class="flex-shrink-0">
                  <svg class="h-5 w-5 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                  </svg>
                </div>
                <div class="flex-1">
                  <h4 class="text-sm font-medium text-blue-900 dark:text-blue-200">How it works</h4>
                  <div class="mt-2 text-sm text-blue-800 dark:text-blue-300">
                    <ul class="list-disc list-inside space-y-1">
                      <li>Emails are sent automatically on the {{ form.reminder_day }}{{ getDaySuffix(form.reminder_day) }} of each month at {{ form.reminder_time || '09:00' }}</li>
                      <li>Only sent to active tenants with unpaid rent after their due date</li>
                      <li>Each landlord's schedule is independent</li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- System Preferences Section -->
        <div class="rounded-lg border border-border bg-card p-6">
          <div class="mb-4 flex items-center gap-2">
            <SettingsIcon class="h-5 w-5 text-primary" />
            <h2 class="text-lg font-semibold text-foreground">System Preferences</h2>
          </div>

          <div class="grid gap-4 md:grid-cols-3">
            <div class="space-y-2">
              <label class="text-sm font-medium text-foreground">Default Due Date</label>
              <input
                v-model.number="form.default_due_date"
                type="number"
                min="1"
                max="31"
                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
              />
              <p class="text-xs text-muted-foreground">Day of month (1-31)</p>
            </div>

            <div class="space-y-2">
              <label class="text-sm font-medium text-foreground">Currency</label>
              <select
                v-model="form.currency"
                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
              >
                <option value="USD">USD ($)</option>
                <option value="BDT">BDT (৳)</option>
                <option value="EUR">EUR (€)</option>
                <option value="GBP">GBP (£)</option>
              </select>
            </div>

            <div class="space-y-2">
              <label class="text-sm font-medium text-foreground">Timezone</label>
              <select
                v-model="form.timezone"
                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
              >
                <option value="Asia/Dhaka">Asia/Dhaka</option>
                <option value="America/New_York">America/New_York</option>
                <option value="Europe/London">Europe/London</option>
                <option value="Asia/Dubai">Asia/Dubai</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Save Button -->
        <div class="flex justify-end">
          <Button
            type="submit"
            size="lg"
            :disabled="form.processing"
            class="gap-2"
          >
            <Save class="h-5 w-5" />
            {{ form.processing ? 'Saving...' : 'Save Settings' }}
          </Button>
        </div>
      </form>
    </main>
  </div>
</template>
