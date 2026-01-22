<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import {
  ArrowLeft,
  Mail,
  Phone,
  Calendar,
  DollarSign,
  FileText,
  CheckCircle2,
  Clock,
  Pencil,
  Download,
} from 'lucide-vue-next';
import Button from '@/Components/ui/button.vue';
import Card from '@/Components/ui/card.vue';
import CardContent from '@/Components/ui/card-content.vue';
import CardHeader from '@/Components/ui/card-header.vue';
import CardTitle from '@/Components/ui/card-title.vue';
import Badge from '@/Components/ui/badge.vue';
import Table from '@/Components/ui/table.vue';
import TableBody from '@/Components/ui/table-body.vue';
import TableCell from '@/Components/ui/table-cell.vue';
import TableHead from '@/Components/ui/table-head.vue';
import TableHeader from '@/Components/ui/table-header.vue';
import TableRow from '@/Components/ui/table-row.vue';
import Header from '@/Components/Header.vue';
import EditPaymentDialog from '@/Components/EditPaymentDialog.vue';
import ReceiptDialog from '@/Components/ReceiptDialog.vue';
import DocumentUpload from '@/Components/DocumentUpload.vue';
import AdditionalDocuments from '@/Components/AdditionalDocuments.vue';
import { cn } from '@/lib/utils';

const props = defineProps({
  tenant: Object,
  payments: Array,
  user: Object
});

const isEditPaymentDialogOpen = ref(false);
const isReceiptDialogOpen = ref(false);
const selectedPayment = ref(null);
const selectedYear = ref(new Date().getFullYear());
const selectedMonth = ref('all'); // 'all' or month number (1-12)

const handleEditPayment = (payment) => {
  selectedPayment.value = payment;
  isEditPaymentDialogOpen.value = true;
};

const handleDownloadReceipt = (payment) => {
  selectedPayment.value = payment;
  isReceiptDialogOpen.value = true;
};

const formatCurrency = (amount) => {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD',
    minimumFractionDigits: 0,
  }).format(amount);
};

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString('en-US', {
    month: 'short',
    day: 'numeric',
    year: 'numeric'
  });
};

const formatLongDate = (dateString) => {
  return new Date(dateString).toLocaleDateString('en-US', {
    month: 'long',
    day: 'numeric',
    year: 'numeric'
  });
};

const getMonthName = (monthStr) => {
  const [year, month] = monthStr.split('-');
  return new Date(parseInt(year), parseInt(month) - 1).toLocaleDateString('en-US', {
    month: 'long',
    year: 'numeric'
  });
};

// Get unique years from payments
const availableYears = computed(() => {
  const years = new Set();
  props.payments.forEach(payment => {
    const [year] = payment.rent_month.split('-');
    years.add(parseInt(year));
  });
  return Array.from(years).sort((a, b) => b - a);
});

// Filter payments by selected year and month
const filteredPayments = computed(() => {
  let filtered = props.payments;
  
  // Filter by year
  filtered = filtered.filter(payment => {
    const [year] = payment.rent_month.split('-');
    return parseInt(year) === selectedYear.value;
  });
  
  // Filter by month if not 'all'
  if (selectedMonth.value !== 'all') {
    filtered = filtered.filter(payment => {
      const [, month] = payment.rent_month.split('-');
      return parseInt(month) === parseInt(selectedMonth.value);
    });
  }
  
  return filtered;
});
</script>

<template>
  <div class="min-h-screen bg-background">
    <Head :title="`${tenant?.name} - Ledger`" />
    <Header :user="user" />
    
    <main v-if="!tenant" class="container py-8">
      <p class="text-muted-foreground">Tenant not found.</p>
      <Link href="/">
        <Button variant="outline" class="mt-4">
          <ArrowLeft class="mr-2 h-4 w-4" />
          Back to Dashboard
        </Button>
      </Link>
    </main>

    <main v-else class="container py-8">
      <!-- Back Button -->
      <Link href="/">
        <Button variant="ghost" class="mb-6 -ml-2 text-muted-foreground hover:text-foreground">
          <ArrowLeft class="mr-2 h-4 w-4" />
          Back to Dashboard
        </Button>
      </Link>

      <!-- Page Header -->
      <div class="mb-8">
        <h1 class="text-2xl font-bold text-foreground">
          {{ tenant.name }}
          <span class="ml-2 text-lg font-normal text-muted-foreground">
            - Unit {{ tenant.property_unit }}
          </span>
        </h1>
      </div>

      <!-- Info Cards -->
      <div class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <!-- Lease Information -->
        <Card class="animate-fade-in border-border bg-card">
          <CardHeader class="pb-3">
            <CardTitle class="text-base font-semibold text-foreground">
              Lease Information
            </CardTitle>
          </CardHeader>
          <CardContent class="space-y-3">
            <div class="flex items-center gap-3 text-sm">
              <DollarSign class="h-4 w-4 text-muted-foreground" />
              <span class="text-muted-foreground">Monthly Rent:</span>
              <span class="font-medium text-foreground">
                {{ formatCurrency(tenant.rent_amount) }}
              </span>
            </div>
            <div class="flex items-center gap-3 text-sm">
              <DollarSign class="h-4 w-4 text-muted-foreground" />
              <span class="text-muted-foreground">Security Deposit:</span>
              <span class="font-medium text-foreground">
                {{ formatCurrency(tenant.security_deposit || 0) }}
              </span>
            </div>
            <div class="flex items-center gap-3 text-sm">
              <Calendar class="h-4 w-4 text-muted-foreground" />
              <span class="text-muted-foreground">Lease Period:</span>
              <span class="font-medium text-foreground">
                {{ formatLongDate(tenant.lease_start) }} - {{ formatLongDate(tenant.lease_end) }}
              </span>
            </div>
            <div class="flex items-center gap-3 text-sm">
              <Calendar class="h-4 w-4 text-muted-foreground" />
              <span class="text-muted-foreground">Due Date:</span>
              <span class="font-medium text-foreground">
                {{ tenant.due_date }}{{ tenant.due_date === 1 ? 'st' : tenant.due_date === 2 ? 'nd' : tenant.due_date === 3 ? 'rd' : 'th' }} of each month
              </span>
            </div>
          </CardContent>
        </Card>

        <!-- Contact Information -->
        <Card class="animate-fade-in border-border bg-card" style="animation-delay: 0.1s">
          <CardHeader class="pb-3">
            <CardTitle class="text-base font-semibold text-foreground">
              Contact Information
            </CardTitle>
          </CardHeader>
          <CardContent class="space-y-3">
            <div class="flex items-center gap-3 text-sm">
              <Mail class="h-4 w-4 text-muted-foreground" />
              <a
                :href="`mailto:${tenant.email}`"
                class="font-medium text-primary hover:underline"
              >
                {{ tenant.email }}
              </a>
            </div>
            <div class="flex items-center gap-3 text-sm">
              <Phone class="h-4 w-4 text-muted-foreground" />
              <span class="font-medium text-foreground">{{ tenant.phone }}</span>
            </div>
          </CardContent>
        </Card>

        <!-- Current Balance -->
        <Card class="animate-fade-in border-border bg-card" style="animation-delay: 0.2s">
          <CardHeader class="pb-3">
            <CardTitle class="text-base font-semibold text-foreground">
              Current Balance
            </CardTitle>
          </CardHeader>
          <CardContent class="space-y-3">
            <div v-if="tenant.current_balance > 0" class="flex items-start gap-3">
              <DollarSign class="h-5 w-5 text-destructive mt-0.5" />
              <div>
                <p class="text-sm text-muted-foreground mb-1">Amount Due</p>
                <p class="text-2xl font-bold text-destructive">
                  {{ formatCurrency(tenant.current_balance) }}
                </p>
              </div>
            </div>
            <div v-else-if="tenant.current_balance < 0" class="flex items-start gap-3">
              <DollarSign class="h-5 w-5 text-success mt-0.5" />
              <div>
                <p class="text-sm text-muted-foreground mb-1">Advance Credit</p>
                <p class="text-2xl font-bold text-success">
                  {{ formatCurrency(Math.abs(tenant.current_balance)) }}
                </p>
              </div>
            </div>
            <div v-else class="flex items-start gap-3">
              <CheckCircle2 class="h-5 w-5 text-muted-foreground mt-0.5" />
              <div>
                <p class="text-sm text-muted-foreground mb-1">Status</p>
                <p class="text-xl font-semibold text-muted-foreground">All Clear</p>
              </div>
            </div>
          </CardContent>
        </Card>
      </div>

      <!-- Documents Section -->
      <div class="mb-8 space-y-4">
        <h2 class="text-lg font-semibold text-foreground">Standard Documents</h2>
        
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
          <!-- Government ID -->
          <Card class="animate-fade-in border-border bg-card">
            <CardHeader class="pb-3">
              <CardTitle class="text-base font-semibold text-foreground">
                Government ID
              </CardTitle>
            </CardHeader>
            <CardContent>
              <DocumentUpload
                document-type="nid"
                :existing-document="tenant.nid_document"
                :tenant-id="tenant.id"
              />
            </CardContent>
          </Card>

          <!-- Photo -->
          <Card class="animate-fade-in border-border bg-card" style="animation-delay: 0.1s">
            <CardHeader class="pb-3">
              <CardTitle class="text-base font-semibold text-foreground">
                Tenant Photo
              </CardTitle>
            </CardHeader>
            <CardContent>
              <DocumentUpload
                document-type="photo"
                :existing-document="tenant.photo"
                :tenant-id="tenant.id"
              />
            </CardContent>
          </Card>

          <!-- Agreement -->
          <Card class="animate-fade-in border-border bg-card" style="animation-delay: 0.2s">
            <CardHeader class="pb-3">
              <CardTitle class="text-base font-semibold text-foreground">
                Rental Agreement
              </CardTitle>
            </CardHeader>
            <CardContent>
              <DocumentUpload
                document-type="agreement"
                :existing-document="tenant.agreement_document"
                :tenant-id="tenant.id"
              />
            </CardContent>
          </Card>
        </div>
      </div>

      <!-- Additional Documents Section -->
      <div class="mb-8">
        <AdditionalDocuments
          :documents="tenant.additional_documents || []"
          :tenant-id="tenant.id"
        />
      </div>

      <!-- Payment History Table -->
      <div class="space-y-4">
        <div class="flex items-center justify-between">
          <h2 class="text-lg font-semibold text-foreground">
            Payment History
          </h2>
          
          <!-- Filter Controls -->
          <div class="flex items-center gap-2">
            <!-- Year Filter -->
            <select 
              v-model="selectedYear" 
              class="px-3 py-1.5 text-sm border border-input bg-background rounded-md focus:outline-none focus:ring-2 focus:ring-ring"
            >
              <option v-for="year in availableYears" :key="year" :value="year">
                {{ year }}
              </option>
            </select>
            
            <!-- Month Filter -->
            <select 
              v-model="selectedMonth" 
              class="px-3 py-1.5 text-sm border border-input bg-background rounded-md focus:outline-none focus:ring-2 focus:ring-ring"
            >
              <option value="all">All Months</option>
              <option value="1">January</option>
              <option value="2">February</option>
              <option value="3">March</option>
              <option value="4">April</option>
              <option value="5">May</option>
              <option value="6">June</option>
              <option value="7">July</option>
              <option value="8">August</option>
              <option value="9">September</option>
              <option value="10">October</option>
              <option value="11">November</option>
              <option value="12">December</option>
            </select>
          </div>
        </div>

        <div class="rounded-lg border border-border bg-card">
          <Table>
            <TableHeader>
              <TableRow class="hover:bg-transparent">
                <TableHead class="font-semibold">Month</TableHead>
                <TableHead class="font-semibold text-right">Amount Paid</TableHead>
                <TableHead class="font-semibold">Date Paid</TableHead>
                <TableHead class="font-semibold">Status</TableHead>
                <TableHead class="font-semibold">Actions</TableHead>
              </TableRow>
            </TableHeader>
            <TableBody>
              <TableRow v-if="filteredPayments.length === 0">
                <TableCell colspan="5" class="text-center text-muted-foreground py-8">
                  No payment history found for the selected period.
                </TableCell>
              </TableRow>
              <TableRow
                v-else
                v-for="payment in filteredPayments"
                :key="payment.id"
                :class="cn(
                  'transition-colors',
                  payment.status === 'completed' && 'bg-success/5',
                  payment.status === 'late' && 'bg-destructive/5'
                )"
              >
                <TableCell class="font-medium">
                  {{ getMonthName(payment.rent_month) }}
                </TableCell>
                <TableCell class="text-right font-medium">
                  {{ formatCurrency(payment.amount) }}
                </TableCell>
                <TableCell class="text-muted-foreground">
                  {{ formatDate(payment.payment_date) }}
                </TableCell>
                <TableCell>
                  <Badge
                    :variant="payment.status === 'completed' ? 'paid' : 'late'"
                    class="gap-1"
                  >
                    <CheckCircle2 v-if="payment.status === 'completed'" class="h-3 w-3" />
                    <Clock v-else class="h-3 w-3" />
                    {{ payment.status === 'completed' ? 'On Time' : 'Late' }}
                  </Badge>
                </TableCell>
                <TableCell>
                  <div class="flex items-center gap-2">
                    <Button
                      variant="ghost"
                      size="sm"
                      @click="handleEditPayment(payment)"
                      class="gap-1 text-muted-foreground hover:text-foreground"
                    >
                      <Pencil class="h-4 w-4" />
                      Edit
                    </Button>
                    <Button
                      variant="ghost"
                      size="sm"
                      @click="handleDownloadReceipt(payment)"
                      class="gap-1 text-primary hover:text-primary"
                    >
                      <Download class="h-4 w-4" />
                      Receipt
                    </Button>
                  </div>
                </TableCell>
              </TableRow>
            </TableBody>
          </Table>
        </div>
      </div>
    </main>

    <EditPaymentDialog
      v-model:open="isEditPaymentDialogOpen"
      :payment="selectedPayment"
    />

    <ReceiptDialog
      v-model:open="isReceiptDialogOpen"
      :payment="selectedPayment"
    />
  </div>
</template>
