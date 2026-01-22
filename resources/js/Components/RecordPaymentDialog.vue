<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { CalendarIcon, Send } from 'lucide-vue-next';
import Dialog from '@/Components/ui/dialog.vue';
import DialogContent from '@/Components/ui/dialog-content.vue';
import DialogDescription from '@/Components/ui/dialog-description.vue';
import DialogFooter from '@/Components/ui/dialog-footer.vue';
import DialogHeader from '@/Components/ui/dialog-header.vue';
import DialogTitle from '@/Components/ui/dialog-title.vue';
import Button from '@/Components/ui/button.vue';
import Input from '@/Components/ui/input.vue';
import Label from '@/Components/ui/label.vue';
import Textarea from '@/Components/ui/textarea.vue';
import Select from '@/Components/ui/select.vue';
import SelectContent from '@/Components/ui/select-content.vue';
import SelectItem from '@/Components/ui/select-item.vue';
import SelectTrigger from '@/Components/ui/select-trigger.vue';
import SelectValue from '@/Components/ui/select-value.vue';
import Calendar from '@/Components/ui/calendar.vue';
import Popover from '@/Components/ui/popover.vue';
import PopoverContent from '@/Components/ui/popover-content.vue';
import PopoverTrigger from '@/Components/ui/popover-trigger.vue';
import { cn } from '@/lib/utils';
import { useToast } from '@/Components/ui/toast/use-toast';

const props = defineProps({
  open: Boolean,
  tenants: {
    type: Array,
    default: () => []
  }
});

const emit = defineEmits(['update:open']);

const { toast } = useToast();
const date = ref(new Date());
const calendarOpen = ref(false);

const form = useForm({
  tenant_id: '',
  amount: '',
  payment_date: new Date().toISOString().split('T')[0],
  payment_method: '',
  notes: '',
});

const handleSubmit = () => {
  if (!form.tenant_id || !form.amount || !form.payment_method) {
    toast({
      title: 'Missing fields',
      description: 'Please fill in all required fields.',
      variant: 'destructive',
    });
    return;
  }

  form.post('/payments', {
    onSuccess: () => {
      const tenant = props.tenants.find(t => t.id === form.tenant_id);
      toast({
        title: 'Payment recorded',
        description: `Receipt sent to ${tenant?.name} at ${tenant?.email}`,
      });
      resetForm();
      emit('update:open', false);
    },
    onError: () => {
      toast({
        title: 'Error',
        description: 'Failed to record payment. Please try again.',
        variant: 'destructive',
      });
    }
  });
};

const resetForm = () => {
  form.reset();
  date.value = new Date();
};

const formatDate = (date) => {
  if (!date) return 'Pick a date';
  return new Date(date).toLocaleDateString('en-US', {
    month: 'long',
    day: 'numeric',
    year: 'numeric'
  });
};

const updateDate = (newDate) => {
  if (newDate) {
    date.value = newDate;
    form.payment_date = newDate.toISOString().split('T')[0];
    calendarOpen.value = false; // Close the popover after selecting a date
  }
};
</script>

<template>
  <Dialog :open="open" @update:open="(val) => emit('update:open', val)">
    <DialogContent class="sm:max-w-[480px] bg-card">
      <DialogHeader>
        <DialogTitle class="text-xl">Record Rent Payment</DialogTitle>
        <DialogDescription>
          Enter the payment details below. A receipt will be automatically sent to the tenant.
        </DialogDescription>
      </DialogHeader>

      <div class="grid gap-5 py-4">
        <div class="grid gap-2">
          <Label for="tenant">Tenant *</Label>
          <Select v-model="form.tenant_id">
            <SelectTrigger id="tenant" class="bg-background">
              <SelectValue placeholder="Select a tenant" />
            </SelectTrigger>
            <SelectContent class="bg-popover">
              <SelectItem v-for="tenant in tenants" :key="tenant.id" :value="tenant.id">
                {{ tenant.name }} - Unit {{ tenant.property_unit }}
              </SelectItem>
            </SelectContent>
          </Select>
        </div>

        <div class="grid gap-2">
          <Label for="amount">Amount Received *</Label>
          <div class="relative">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground">
              $
            </span>
            <Input
              id="amount"
              type="number"
              placeholder="0.00"
              v-model="form.amount"
              class="bg-background pl-7"
            />
          </div>
        </div>

        <div class="grid gap-2">
          <Label>Payment Date *</Label>
          <Popover v-model:open="calendarOpen">
            <PopoverTrigger as-child>
              <Button
                type="button"
                variant="outline"
                :class="cn(
                  'justify-start text-left font-normal bg-background',
                  !date && 'text-muted-foreground'
                )"
              >
                <CalendarIcon class="mr-2 h-4 w-4" />
                {{ formatDate(date) }}
              </Button>
            </PopoverTrigger>
            <PopoverContent class="w-auto p-0 bg-popover" align="start">
              <Calendar
                mode="single"
                :selected="date"
                @update:selected="updateDate"
                :initial-focus="true"
              />
            </PopoverContent>
          </Popover>
        </div>

        <div class="grid gap-2">
          <Label for="method">Payment Method *</Label>
          <Select v-model="form.payment_method">
            <SelectTrigger id="method" class="bg-background">
              <SelectValue placeholder="Select payment method" />
            </SelectTrigger>
            <SelectContent class="bg-popover">
              <SelectItem value="cash">Cash</SelectItem>
              <SelectItem value="bank">Bank Transfer</SelectItem>
              <SelectItem value="bkash">Bkash</SelectItem>
              <SelectItem value="check">Check</SelectItem>
            </SelectContent>
          </Select>
        </div>

        <div class="grid gap-2">
          <Label for="notes">Notes (Optional)</Label>
          <Textarea
            id="notes"
            placeholder="Add any additional notes..."
            v-model="form.notes"
            class="bg-background resize-none"
            :rows="3"
          />
        </div>
      </div>

      <DialogFooter class="gap-2 sm:gap-0">
        <Button variant="outline" @click="emit('update:open', false)">
          Cancel
        </Button>
        <Button @click="handleSubmit" :disabled="form.processing">
          <template v-if="form.processing">
            Saving...
          </template>
          <template v-else>
            <Send class="mr-2 h-4 w-4" />
            Save Payment & Send Receipt
          </template>
        </Button>
      </DialogFooter>
    </DialogContent>
  </Dialog>
</template>
