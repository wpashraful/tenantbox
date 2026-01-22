<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { UserPlus, CalendarIcon } from 'lucide-vue-next';
import Dialog from '@/Components/ui/dialog.vue';
import DialogContent from '@/Components/ui/dialog-content.vue';
import DialogDescription from '@/Components/ui/dialog-description.vue';
import DialogFooter from '@/Components/ui/dialog-footer.vue';
import DialogHeader from '@/Components/ui/dialog-header.vue';
import DialogTitle from '@/Components/ui/dialog-title.vue';
import Button from '@/Components/ui/button.vue';
import Input from '@/Components/ui/input.vue';
import Label from '@/Components/ui/label.vue';
import Calendar from '@/Components/ui/calendar.vue';
import Popover from '@/Components/ui/popover.vue';
import PopoverContent from '@/Components/ui/popover-content.vue';
import PopoverTrigger from '@/Components/ui/popover-trigger.vue';
import { cn } from '@/lib/utils';
import { useToast } from '@/Components/ui/toast/use-toast';

const props = defineProps({
  open: Boolean,
});

const emit = defineEmits(['update:open']);

const { toast } = useToast();
const leaseStartDate = ref(new Date());
const leaseEndDate = ref(new Date(new Date().setFullYear(new Date().getFullYear() + 1)));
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
  lease_start: new Date().toISOString().split('T')[0],
  lease_end: new Date(new Date().setFullYear(new Date().getFullYear() + 1)).toISOString().split('T')[0],
  status: 'active',
});

const handleSubmit = () => {
  if (!form.name || !form.email || !form.property_unit || !form.rent_amount || !form.due_date) {
    toast({
      title: 'Missing fields',
      description: 'Please fill in all required fields.',
      variant: 'destructive',
    });
    return;
  }

  form.post('/tenants', {
    onSuccess: () => {
      toast({
        title: 'Tenant added',
        description: `${form.name} has been added successfully.`,
      });
      resetForm();
      emit('update:open', false);
    },
    onError: () => {
      toast({
        title: 'Error',
        description: 'Failed to add tenant. Please try again.',
        variant: 'destructive',
      });
    }
  });
};

const resetForm = () => {
  form.reset();
  leaseStartDate.value = new Date();
  leaseEndDate.value = new Date(new Date().setFullYear(new Date().getFullYear() + 1));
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
    form.lease_start = newDate.toISOString().split('T')[0];
    leaseStartOpen.value = false;
  }
};

const updateLeaseEndDate = (newDate) => {
  if (newDate) {
    leaseEndDate.value = newDate;
    form.lease_end = newDate.toISOString().split('T')[0];
    leaseEndOpen.value = false;
  }
};
</script>

<template>
  <Dialog :open="open" @update:open="(val) => emit('update:open', val)">
    <DialogContent class="sm:max-w-[600px] bg-card max-h-[90vh] overflow-y-auto">
      <DialogHeader>
        <DialogTitle class="text-xl">Add New Tenant</DialogTitle>
        <DialogDescription>
          Enter the tenant's information below. All fields marked with * are required.
        </DialogDescription>
      </DialogHeader>

      <div class="grid gap-4 py-4">
        <!-- Personal Information -->
        <div class="grid gap-4 sm:grid-cols-2">
          <div class="grid gap-2">
            <Label for="name">Full Name *</Label>
            <Input
              id="name"
              type="text"
              placeholder="John Doe"
              v-model="form.name"
              class="bg-background"
            />
          </div>

          <div class="grid gap-2">
            <Label for="email">Email *</Label>
            <Input
              id="email"
              type="email"
              placeholder="john@example.com"
              v-model="form.email"
              class="bg-background"
            />
          </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
          <div class="grid gap-2">
            <Label for="phone">Phone</Label>
            <Input
              id="phone"
              type="tel"
              placeholder="+1 (555) 123-4567"
              v-model="form.phone"
              class="bg-background"
            />
          </div>

          <div class="grid gap-2">
            <Label for="property_unit">Property Unit *</Label>
            <Input
              id="property_unit"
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
            <Label for="rent_amount">Monthly Rent *</Label>
            <div class="relative">
              <span class="absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground">
                $
              </span>
              <Input
                id="rent_amount"
                type="number"
                placeholder="0.00"
                v-model="form.rent_amount"
                class="bg-background pl-7"
              />
            </div>
          </div>

          <div class="grid gap-2">
            <Label for="due_date">Due Date (Day of Month) *</Label>
            <Input
              id="due_date"
              type="number"
              min="1"
              max="31"
              placeholder="1"
              v-model="form.due_date"
              class="bg-background"
            />
          </div>
        </div>

        <div class="grid gap-2">
          <Label for="security_deposit">Security Deposit</Label>
          <div class="relative">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground">
              $
            </span>
            <Input
              id="security_deposit"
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
                  :class="cn(
                    'justify-start text-left font-normal bg-background',
                    !leaseStartDate && 'text-muted-foreground'
                  )"
                >
                  <CalendarIcon class="mr-2 h-4 w-4" />
                  {{ formatDate(leaseStartDate) }}
                </Button>
              </PopoverTrigger>
              <PopoverContent class="w-auto p-0 bg-popover" align="start">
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
                  :class="cn(
                    'justify-start text-left font-normal bg-background',
                    !leaseEndDate && 'text-muted-foreground'
                  )"
                >
                  <CalendarIcon class="mr-2 h-4 w-4" />
                  {{ formatDate(leaseEndDate) }}
                </Button>
              </PopoverTrigger>
              <PopoverContent class="w-auto p-0 bg-popover" align="start">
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
      </div>

      <DialogFooter class="gap-2 sm:gap-0">
        <Button variant="outline" @click="emit('update:open', false)">
          Cancel
        </Button>
        <Button @click="handleSubmit" :disabled="form.processing">
          <template v-if="form.processing">
            Adding...
          </template>
          <template v-else>
            <UserPlus class="mr-2 h-4 w-4" />
            Add Tenant
          </template>
        </Button>
      </DialogFooter>
    </DialogContent>
  </Dialog>
</template>
