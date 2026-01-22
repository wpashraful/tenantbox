<script setup>
import { Link } from '@inertiajs/vue3';
import { CheckCircle2, MoreHorizontal, Mail, FileText, Clock, Pencil, Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';
import Table from '@/Components/ui/table.vue';
import TableBody from '@/Components/ui/table-body.vue';
import TableCell from '@/Components/ui/table-cell.vue';
import TableHead from '@/Components/ui/table-head.vue';
import TableHeader from '@/Components/ui/table-header.vue';
import TableRow from '@/Components/ui/table-row.vue';
import Badge from '@/Components/ui/badge.vue';
import Button from '@/Components/ui/button.vue';
import DropdownMenu from '@/Components/ui/dropdown-menu.vue';
import DropdownMenuContent from '@/Components/ui/dropdown-menu-content.vue';
import DropdownMenuItem from '@/Components/ui/dropdown-menu-item.vue';
import DropdownMenuTrigger from '@/Components/ui/dropdown-menu-trigger.vue';
import { cn } from '@/lib/utils';

defineProps({
  data: {
    type: Array,
    required: true
  }
});

const emit = defineEmits(['edit-tenant', 'delete-tenant', 'send-notification']);

const openDropdown = ref(null);

const statusConfig = {
  paid: {
    label: 'Paid',
    variant: 'paid',
    icon: CheckCircle2,
  },
  partial: {
    label: 'Partial',
    variant: 'warning',
    icon: Clock,
  },
  unpaid: {
    label: 'Unpaid',
    variant: 'unpaid',
    icon: null,
  },
  late: {
    label: 'Late',
    variant: 'late',
    icon: Clock,
  },
};

const formatCurrency = (amount) => {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD',
    minimumFractionDigits: 0,
  }).format(amount);
};

const formatDate = (dateString) => {
  if (!dateString) return '—';
  return new Date(dateString).toLocaleDateString('en-US', {
    month: 'short',
    day: 'numeric',
    year: 'numeric'
  });
};
</script>

<template>
  <div class="rounded-lg border border-border bg-card">
    <Table>
      <TableHeader>
        <TableRow class="hover:bg-transparent">
          <TableHead class="font-semibold">Tenant Name</TableHead>
          <TableHead class="font-semibold">Unit</TableHead>
          <TableHead class="font-semibold text-right">Rent Amount</TableHead>
          <TableHead class="font-semibold text-right">Paid Amount</TableHead>
          <TableHead class="font-semibold text-right">Balance/Credit</TableHead>
          <TableHead class="font-semibold">Due Date</TableHead>
          <TableHead class="font-semibold">Status</TableHead>
          <TableHead class="font-semibold">Last Payment</TableHead>
          <TableHead class="w-[50px]"></TableHead>
        </TableRow>
      </TableHeader>
      <TableBody>
        <TableRow
          v-for="item in data"
          :key="item.tenant.id"
          :class="cn(
            'transition-colors',
            item.status === 'paid' && 'bg-success/5',
            item.status === 'late' && 'bg-destructive/5'
          )"
        >
          <TableCell>
            <Link
              :href="`/tenant/${item.tenant.id}`"
              class="font-medium text-foreground hover:text-primary hover:underline"
            >
              {{ item.tenant.name }}
            </Link>
          </TableCell>
          <TableCell class="text-muted-foreground">
            {{ item.tenant.property_unit }}
          </TableCell>
          <TableCell class="text-right font-medium">
            {{ formatCurrency(item.tenant.rent_amount) }}
          </TableCell>
          <TableCell :class="cn(
            'text-right font-medium',
            item.payment?.amount ? 'text-success' : 'text-muted-foreground'
          )">
            {{ item.payment?.amount ? formatCurrency(item.payment.amount) : '—' }}
          </TableCell>
          <TableCell class="text-right">
            <span v-if="item.currentBalance > 0" class="font-medium text-destructive">
              Due: {{ formatCurrency(item.currentBalance) }}
            </span>
            <span v-else-if="item.currentBalance < 0" class="font-medium text-success">
              Adv: {{ formatCurrency(Math.abs(item.currentBalance)) }}
            </span>
            <span v-else class="text-muted-foreground flex items-center justify-end gap-1">
              <CheckCircle2 class="h-3 w-3" /> All Clear
            </span>
          </TableCell>
          <TableCell class="text-muted-foreground">
            {{ item.tenant.due_date }}{{ item.tenant.due_date === 1 ? 'st' : item.tenant.due_date === 2 ? 'nd' : item.tenant.due_date === 3 ? 'rd' : 'th' }} of month
          </TableCell>
          <TableCell>
            <Badge :variant="statusConfig[item.status].variant" class="gap-1">
              <component v-if="statusConfig[item.status].icon" :is="statusConfig[item.status].icon" class="h-3 w-3" />
              {{ statusConfig[item.status].label }}
              <CheckCircle2 v-if="item.status === 'paid' && item.payment?.receipt_sent" class="h-3 w-3 ml-0.5" />
            </Badge>
          </TableCell>
          <TableCell class="text-muted-foreground">
            {{ formatDate(item.lastPaymentDate) }}
          </TableCell>
          <TableCell>
            <DropdownMenu :open="openDropdown === item.tenant.id" @update:open="(open) => openDropdown = open ? item.tenant.id : null">
              <DropdownMenuTrigger as-child>
                <button class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 hover:bg-accent hover:text-accent-foreground h-8 w-8 p-0 cursor-pointer">
                  <span class="sr-only">Open menu</span>
                  <MoreHorizontal class="h-4 w-4" />
                </button>
              </DropdownMenuTrigger>
              <DropdownMenuContent align="end" class="w-56">
                <DropdownMenuItem as-child>
                  <Link :href="`/tenant/${item.tenant.id}`" class="flex w-full cursor-pointer items-center">
                    <FileText class="mr-2 h-4 w-4" />
                    <span>View Ledger</span>
                  </Link>
                </DropdownMenuItem>
                <DropdownMenuItem 
                  class="cursor-pointer"
                  @click="() => {
                    emit('edit-tenant', item.tenant);
                    openDropdown = null;
                  }"
                >
                  <Pencil class="mr-2 h-4 w-4" />
                  <span>Edit Tenant</span>
                </DropdownMenuItem>
                <DropdownMenuItem 
                  class="cursor-pointer"
                  @click="() => {
                    emit('send-notification', item.tenant);
                    openDropdown = null;
                  }"
                >
                  <Mail class="mr-2 h-4 w-4" />
                  <span>Send Reminder</span>
                </DropdownMenuItem>
                <DropdownMenuItem 
                  class="cursor-pointer text-destructive focus:text-destructive"
                  @click="() => {
                    emit('delete-tenant', item.tenant);
                    openDropdown = null;
                  }"
                >
                  <Trash2 class="mr-2 h-4 w-4" />
                  <span>Delete Tenant</span>
                </DropdownMenuItem>
              </DropdownMenuContent>
            </DropdownMenu>
          </TableCell>
        </TableRow>
      </TableBody>
    </Table>
  </div>
</template>
