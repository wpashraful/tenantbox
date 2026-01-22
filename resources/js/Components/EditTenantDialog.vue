<script setup>
import { ref, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { UserPen, CalendarIcon } from 'lucide-vue-next';
import Dialog from '@/Components/ui/dialog.vue';
import DialogContent from '@/Components/ui/dialog-content.vue';
import DialogDescription from '@/Components/ui/dialog-description.vue';
import DialogFooter from '@/Components/ui/dialog-footer.vue';
import DialogHeader from '@/Components/ui/dialog-header.vue';
import DialogTitle from '@/Components/ui/dialog-title.vue';
import Button from '@/Components/ui/button.vue';
import Input from '@/Components/ui/input.vue';
import Label from '@/Components/ui/label.vue';
import Select from '@/Components/ui/select.vue';
import SelectContent from '@/Components/ui/select-content.vue';
import SelectItem from '@/Components/ui/select-item.vue';
import SelectTrigger from '@/Components/ui/select-trigger.vue';
import SelectValue from '@/Components/ui/select-value.vue';
import Popover from '@/Components/ui/popover.vue';
import PopoverContent from '@/Components/ui/popover-content.vue';
import PopoverTrigger from '@/Components/ui/popover-trigger.vue';
import Calendar from '@/Components/ui/calendar.vue';
import { useToast } from '@/Components/ui/toast/use-toast';

const props = defineProps({
  open: Boolean,
  tenant: Object,
});

const emit = defineEmits(['update:open']);

const { toast } = useToast();
const leaseStartDate = ref(new Date());
const leaseEndDate = ref(new Date());
const leaseStartOpen = ref(false);
const leaseEndOpen = ref(false);

const form = useForm({
  name: '',
  email: '',
  phone: '',
  property_unit: '',
  rent_amount: '',
  due_date: 1,
  security_deposit: '',
  lease_start: '',
  lease_end: '',
  status: 'active',
});

// Watch for tenant prop changes and populate form
watch(() => props.tenant, (newTenant) => {
  if (newTenant) {
    form.name = newTenant.name || '';
    form.email = newTenant.email || '';
    form.phone = newTenant.phone || '';
    form.property_unit = newTenant.property_unit || '';
    form.rent_amount = newTenant.rent_amount || '';
    form.due_date = newTenant.due_date || 1;
    form.security_deposit = newTenant.security_deposit || '';
    form.lease_start = newTenant.lease_start || '';
    form.lease_end = newTenant.lease_end || '';
    form.status = newTenant.status || 'active';
    
    // Update date pickers
    if (newTenant.lease_start) {
      leaseStartDate.value = new Date(newTenant.lease_start);
    }
    if (newTenant.lease_end) {
      leaseEndDate.value = new Date(newTenant.lease_end);
    }
  }
}, { immediate: true });

const handleSubmit = () => {
  if (!props.tenant?.id) return;
  
  form.put(`/tenants/${props.tenant.id}`, {
    preserveScroll: true,
    onSuccess: () => {
      toast({
        title: 'Success',
        description: 'Tenant updated successfully',
        variant: 'default',
      });
      emit('update:open', false);
    },
    onError: () => {
      toast({
        title: 'Error',
        description: 'Failed to update tenant. Please check the form and try again.',
        variant: 'destructive',
      });
    }
  });
};

const formatDate = (date) => {
  if (!date) return 'Pick a date';
  return new Date(date).toLocaleDateString('en-US', {
    month: 'long',
    day: 'numeric',
    year: 'numeric'
  });
};

const updateLeaseStartDate = (newDate) => {
  if (newDate) {
    leaseStartDate.value = newDate;
    form.lease_start = new Date(newDate).toISOString().split('T')[0];
    leaseStartOpen.value = false;
  }
};

const updateLeaseEndDate = (newDate) => {
  if (newDate) {
    leaseEndDate.value = newDate;
    form.lease_end = new Date(newDate).toISOString().split('T')[0];
    leaseEndOpen.value = false;
  }
};
</script>

<template>
  <Dialog :open="open" @update:open="(val) => emit('update:open', val)">
    <DialogContent class="sm:max-w-[600px] bg-card max-h-[90vh] overflow-y-auto">
      <DialogHeader>
        <DialogTitle class="text-xl">Edit Tenant</DialogTitle>
        <DialogDescription>
          Update the tenant's information below.
        </DialogDescription>
      </DialogHeader>

      <div class="grid gap-4 py-4">
        <!-- Personal Information -->
        <div class="grid gap-4 sm:grid-cols-2">
          <div class="grid gap-2">
            <Label for="edit-name">Full Name *</Label>
            <Input
              id="edit-name"
              type="text"
              placeholder="John Doe"
              v-model="form.name"
              class="bg-background"
            />
          </div>
          <div class="grid gap-2">
            <Label for="edit-email">Email *</Label>
            <Input
              id="edit-email"
              type="email"
              placeholder="john@example.com"
              v-model="form.email"
              class="bg-background"
            />
          </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
          <div class="grid gap-2">
            <Label for="edit-phone">Phone</Label>
            <Input
              id="edit-phone"
              type="tel"
              placeholder="+1 (555) 000-0000"
              v-model="form.phone"
              class="bg-background"
            />
          </div>
          <div class="grid gap-2">
            <Label for="edit-property_unit">Property Unit *</Label>
            <Input
              id="edit-property_unit"
              type="text"
              placeholder="Apt 101"
              v-model="form.property_unit"
              class="bg-background"
            />
          </div>
        </div>

        <!-- Financial Information -->
        <div class="grid gap-4 sm:grid-cols-2">
          <div class="grid gap-2">
            <Label for="edit-rent_amount">Monthly Rent *</Label>
            <div class="relative">
              <span class="absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground">$</span>
              <Input
                id="edit-rent_amount"
                type="number"
                placeholder="1500.00"
                v-model="form.rent_amount"
                class="bg-background pl-7"
              />
            </div>
          </div>
          <div class="grid gap-2">
            <Label for="edit-due_date">Due Date *</Label>
            <Select v-model="form.due_date">
              <SelectTrigger id="edit-due_date" class="bg-background">
                <SelectValue />
              </SelectTrigger>
              <SelectContent>
                <SelectItem v-for="day in 31" :key="day" :value="day">
                  {{ day }}{{ day === 1 ? 'st' : day === 2 ? 'nd' : day === 3 ? 'rd' : 'th' }} of month
                </SelectItem>
              </SelectContent>
            </Select>
          </div>
        </div>

        <div class="grid gap-2">
          <Label for="edit-security_deposit">Security Deposit</Label>
          <div class="relative">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground">$</span>
            <Input
              id="edit-security_deposit"
              type="number"
              placeholder="0.00"
              v-model="form.security_deposit"
              class="bg-background pl-7"
            />
          </div>
        </div>

        <!-- Lease Dates -->
        <div class="grid gap-4 sm:grid-cols-2">
          <div class="grid gap-2">
            <Label>Lease Start Date *</Label>
            <Popover v-model:open="leaseStartOpen">
              <PopoverTrigger as-child>
                <Button
                  type="button"
                  variant="outline"
                  class="justify-start text-left font-normal bg-background"
                >
                  <CalendarIcon class="mr-2 h-4 w-4" />
                  {{ formatDate(leaseStartDate) }}
                </Button>
              </PopoverTrigger>
              <PopoverContent class="w-auto p-0">
                <Calendar
                  mode="single"
                  :selected="leaseStartDate"
                  @update:selected="updateLeaseStartDate"
                  :initial-focus="true"
                />
              </PopoverContent>
            </Popover>
          </div>

          <div class="grid gap-2">
            <Label>Lease End Date *</Label>
            <Popover v-model:open="leaseEndOpen">
              <PopoverTrigger as-child>
                <Button
                  type="button"
                  variant="outline"
                  class="justify-start text-left font-normal bg-background"
                >
                  <CalendarIcon class="mr-2 h-4 w-4" />
                  {{ formatDate(leaseEndDate) }}
                </Button>
              </PopoverTrigger>
              <PopoverContent class="w-auto p-0">
                <Calendar
                  mode="single"
                  :selected="leaseEndDate"
                  @update:selected="updateLeaseEndDate"
                  :initial-focus="true"
                />
              </PopoverContent>
            </Popover>
          </div>
        </div>

        <!-- Status -->
        <div class="grid gap-2">
          <Label for="edit-status">Status *</Label>
          <Select v-model="form.status">
            <SelectTrigger id="edit-status" class="bg-background">
              <SelectValue />
            </SelectTrigger>
            <SelectContent>
              <SelectItem value="active">Active</SelectItem>
              <SelectItem value="inactive">Inactive</SelectItem>
            </SelectContent>
          </Select>
        </div>
      </div>

      <DialogFooter class="gap-2 sm:gap-0">
        <Button variant="outline" @click="emit('update:open', false)">
          Cancel
        </Button>
        <Button @click="handleSubmit" :disabled="form.processing">
          <template v-if="form.processing">
            Updating...
          </template>
          <template v-else>
            <UserPen class="mr-2 h-4 w-4" />
            Update Tenant
          </template>
        </Button>
      </DialogFooter>
    </DialogContent>
  </Dialog>
</template>
