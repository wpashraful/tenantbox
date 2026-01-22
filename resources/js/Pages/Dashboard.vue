<script setup>
import { ref, computed, watch } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { Plus, DollarSign, Clock, AlertTriangle, FileSpreadsheet } from 'lucide-vue-next';
import Button from '@/Components/ui/button.vue';
import Header from '@/Components/Header.vue';
import SummaryCard from '@/Components/SummaryCard.vue';
import RentRollTable from '@/Components/RentRollTable.vue';
import RecordPaymentDialog from '@/Components/RecordPaymentDialog.vue';
import AddTenantDialog from '@/Components/AddTenantDialog.vue';
import EditTenantDialog from '@/Components/EditTenantDialog.vue';
import DeleteTenantDialog from '@/Components/DeleteTenantDialog.vue';
import SendNotificationDialog from '@/Components/SendNotificationDialog.vue';
import ImportExportDialog from '@/Components/ImportExportDialog.vue';
import MonthPicker from '@/Components/MonthPicker.vue';
import Swal from 'sweetalert2';

const props = defineProps({
  tenants: Array,
  rentStatus: Array,
  stats: Object,
  currentMonth: String,
  filters: Object,
  auth: Object
});

const isPaymentDialogOpen = ref(false);
const isTenantDialogOpen = ref(false);
const isEditDialogOpen = ref(false);
const isDeleteDialogOpen = ref(false);
const isNotificationDialogOpen = ref(false);
const isImportExportDialogOpen = ref(false);
const selectedTenant = ref(null);
const searchQuery = ref('');
const statusFilter = ref('all');
const selectedMonth = ref(props.filters?.month || props.currentMonth);
const isLoadingMonth = ref(false);

// Handle user-initiated month changes
const handleMonthChange = (newMonth) => {
  if (newMonth && newMonth !== selectedMonth.value && !isLoadingMonth.value) {
    selectedMonth.value = newMonth;
    isLoadingMonth.value = true;
    router.get(route('dashboard'), { month: newMonth }, {
      preserveScroll: true,
      replace: true,
      only: ['tenants', 'rentStatus', 'stats', 'currentMonth', 'filters'],
      onFinish: () => {
        isLoadingMonth.value = false;
      }
    });
  }
};

const handleRecordPayment = () => {
  if (!props.tenants || props.tenants.length === 0) {
    Swal.fire({
      icon: 'info',
      title: 'No Tenants Added',
      text: 'Please add a tenant first before recording a payment.',
      confirmButtonText: 'Add Tenant',
      showCancelButton: true,
      cancelButtonText: 'Cancel'
    }).then((result) => {
      if (result.isConfirmed) {
        isTenantDialogOpen.value = true;
      }
    });
  } else {
    isPaymentDialogOpen.value = true;
  }
};

const handleEditTenant = (tenant) => {
  selectedTenant.value = tenant;
  isEditDialogOpen.value = true;
};

const handleDeleteTenant = (tenant) => {
  selectedTenant.value = tenant;
  isDeleteDialogOpen.value = true;
};

const handleSendNotification = (tenant) => {
  // Find the rent status item for this tenant to get payment info
  const rentStatusItem = props.rentStatus.find(item => item.tenant.id === tenant.id);
  
  // Merge payment information into the tenant object
  const tenantWithPayment = {
    ...tenant,
    paid_amount: rentStatusItem?.payment?.amount || 0,
    payment_status: rentStatusItem?.status || 'unpaid'
  };
  
  selectedTenant.value = tenantWithPayment;
  isNotificationDialogOpen.value = true;
};

const formatCurrency = (amount) => {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD',
    minimumFractionDigits: 0,
  }).format(amount);
};

const currentMonthName = computed(() => {
  if (!selectedMonth.value) return '';
  const [year, month] = selectedMonth.value.split('-');
  return new Date(parseInt(year), parseInt(month) - 1).toLocaleDateString('en-US', {
    month: 'long',
    year: 'numeric'
  });
});

const filteredRentStatus = computed(() => {
  let filtered = props.rentStatus || [];

  // Apply search filter
  if (searchQuery.value.trim()) {
    const query = searchQuery.value.toLowerCase();
    filtered = filtered.filter(item => 
      item.tenant.name.toLowerCase().includes(query) ||
      item.tenant.property_unit.toLowerCase().includes(query)
    );
  }

  // Apply status filter
  if (statusFilter.value !== 'all') {
    filtered = filtered.filter(item => item.status === statusFilter.value);
  }

  return filtered;
});

const user = computed(() => props.auth?.user || { name: 'Landlord', initials: 'LL' });
</script>

<template>
  <div class="min-h-screen bg-background">
    <Head title="Dashboard" />
    <Header :user="user" />
    
    <main class="container py-8">
      <!-- Page Header -->
      <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <h1 class="text-2xl font-bold text-foreground">Dashboard</h1>
          <p class="text-muted-foreground">
            Overview for <span class="text-primary font-semibold">{{ currentMonthName }}</span>
          </p>
        </div>
        <div class="flex gap-2 items-center">
          <MonthPicker :model-value="selectedMonth" @update:model-value="handleMonthChange" />
          <Button
            size="lg"
            @click="isImportExportDialogOpen = true"
            class="gap-2 shadow-lg shadow-primary/25"
            variant="outline"
          >
            <FileSpreadsheet class="h-5 w-5" />
            Import/Export
          </Button>
          <Button
            size="lg"
            @click="isTenantDialogOpen = true"
            class="gap-2 shadow-lg shadow-primary/25"
            variant="outline"
          >
            <Plus class="h-5 w-5" />
            Add Tenant
          </Button>
          <Button
            size="lg"
            @click="handleRecordPayment"
            class="gap-2 shadow-lg shadow-primary/25"
          >
            <Plus class="h-5 w-5" />
            Record Payment
          </Button>
        </div>
      </div>

      <!-- Summary Cards -->
      <div class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <SummaryCard
          title="Collected This Month"
          :value="`${formatCurrency(stats.collected)} / ${formatCurrency(stats.totalRent)}`"
          :icon="DollarSign"
          variant="success"
        />
        <SummaryCard
          title="Pending"
          :value="formatCurrency(stats.pendingAmount)"
          :subtitle="`${stats.pendingCount} tenant${stats.pendingCount !== 1 ? 's' : ''} haven't paid`"
          :icon="Clock"
          variant="warning"
        />
        <SummaryCard
          title="Overdue"
          :value="formatCurrency(stats.overdueAmount)"
          :subtitle="stats.overdueCount > 0 ? `${stats.overdueCount} past due date` : 'All caught up!'"
          :icon="AlertTriangle"
          variant="destructive"
        />
      </div>

      <!-- Rent Roll Table -->
      <div class="space-y-4">
        <div class="flex items-center justify-between">
          <h2 class="text-lg font-semibold text-foreground">
            Current Month's Rent Roll
            <span class="ml-2 text-sm font-normal text-muted-foreground">
              ({{ currentMonthName }})
            </span>
          </h2>
        </div>

        <!-- Search and Filter Section -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
          <!-- Search Bar -->
          <div class="relative flex-1 max-w-2xl">
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search by tenant name or unit..."
              class="w-full rounded-md border border-input bg-background px-4 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
            />
          </div>

          <!-- Filter Buttons -->
          <div class="flex gap-2">
            <Button
              :variant="statusFilter === 'all' ? 'default' : 'outline'"
              size="sm"
              @click="statusFilter = 'all'"
            >
              All
            </Button>
            <Button
              :variant="statusFilter === 'paid' ? 'default' : 'outline'"
              size="sm"
              @click="statusFilter = 'paid'"
            >
              Paid
            </Button>
            <Button
              :variant="statusFilter === 'partial' ? 'default' : 'outline'"
              size="sm"
              @click="statusFilter = 'partial'"
            >
              Partial
            </Button>
            <Button
              :variant="statusFilter === 'unpaid' ? 'default' : 'outline'"
              size="sm"
              @click="statusFilter = 'unpaid'"
            >
              Unpaid
            </Button>
            <Button
              :variant="statusFilter === 'late' ? 'default' : 'outline'"
              size="sm"
              @click="statusFilter = 'late'"
            >
              Late
            </Button>
          </div>
        </div>

        <RentRollTable 
          :data="filteredRentStatus" 
          @edit-tenant="handleEditTenant"
          @delete-tenant="handleDeleteTenant"
          @send-notification="handleSendNotification"
        />
      </div>
    </main>

    <RecordPaymentDialog
      v-model:open="isPaymentDialogOpen"
      :tenants="tenants"
    />

    <AddTenantDialog
      v-model:open="isTenantDialogOpen"
    />

    <EditTenantDialog
      v-model:open="isEditDialogOpen"
      :tenant="selectedTenant"
    />

    <DeleteTenantDialog
      v-model:open="isDeleteDialogOpen"
      :tenant="selectedTenant"
    />

    <SendNotificationDialog
      v-model:open="isNotificationDialogOpen"
      :tenant="selectedTenant"
    />

    <ImportExportDialog
      v-model:open="isImportExportDialogOpen"
    />
  </div>
</template>
