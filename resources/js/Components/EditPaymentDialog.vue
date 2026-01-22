<script setup>
import { ref, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { DollarSign, CalendarIcon } from 'lucide-vue-next';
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
import Textarea from '@/Components/ui/textarea.vue';
import { useToast } from '@/Components/ui/toast/use-toast';

const props = defineProps({
  open: Boolean,
  payment: Object,
});

const emit = defineEmits(['update:open']);

const { toast } = useToast();
const paymentDate = ref(new Date());
const paymentDateOpen = ref(false);

const form = useForm({
  amount: '',
  payment_date: '',
  payment_method: 'cash',
  notes: '',
});

// Watch for payment prop changes and populate form
watch(() => props.payment, (newPayment) => {
  if (newPayment) {
    form.amount = newPayment.amount || '';
    form.payment_date = newPayment.payment_date || '';
    form.payment_method = newPayment.payment_method || 'cash';
    form.notes = newPayment.notes || '';
    
    // Update date picker
    if (newPayment.payment_date) {
      paymentDate.value = new Date(newPayment.payment_date);
    }
  }
}, { immediate: true });

const handleSubmit = () => {
  if (!props.payment?.id) return;
  
  form.put(`/payments/${props.payment.id}`, {
    preserveScroll: true,
    onSuccess: () => {
      toast({
        title: 'Success',
        description: 'Payment updated successfully',
        variant: 'default',
      });
      emit('update:open', false);
    },
    onError: () => {
      toast({
        title: 'Error',
        description: 'Failed to update payment. Please check the form and try again.',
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

const updatePaymentDate = (newDate) => {
  if (newDate) {
    paymentDate.value = newDate;
    form.payment_date = new Date(newDate).toISOString().split('T')[0];
    paymentDateOpen.value = false;
  }
};
</script>

<template>
  <Dialog :open="open" @update:open="(val) => emit('update:open', val)">
    <DialogContent class="sm:max-w-[500px] bg-card">
      <DialogHeader>
        <DialogTitle class="text-xl">Edit Payment</DialogTitle>
        <DialogDescription>
          Update the payment information below.
        </DialogDescription>
      </DialogHeader>

      <div class="grid gap-4 py-4">
        <!-- Amount -->
        <div class="grid gap-2">
          <Label for="edit-amount">Amount Paid *</Label>
          <div class="relative">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground">$</span>
            <Input
              id="edit-amount"
              type="number"
              step="0.01"
              placeholder="1500.00"
              v-model="form.amount"
              class="bg-background pl-7"
            />
          </div>
        </div>

        <!-- Payment Date -->
        <div class="grid gap-2">
          <Label>Payment Date *</Label>
          <Popover v-model:open="paymentDateOpen">
            <PopoverTrigger as-child>
              <Button
                type="button"
                variant="outline"
                class="justify-start text-left font-normal bg-background"
              >
                <CalendarIcon class="mr-2 h-4 w-4" />
                {{ formatDate(paymentDate) }}
              </Button>
            </PopoverTrigger>
            <PopoverContent class="w-auto p-0">
              <Calendar
                mode="single"
                :selected="paymentDate"
                @update:selected="updatePaymentDate"
                :initial-focus="true"
              />
            </PopoverContent>
          </Popover>
        </div>

        <!-- Payment Method -->
        <div class="grid gap-2">
          <Label for="edit-payment_method">Payment Method *</Label>
          <Select v-model="form.payment_method">
            <SelectTrigger id="edit-payment_method" class="bg-background">
              <SelectValue />
            </SelectTrigger>
            <SelectContent>
              <SelectItem value="cash">Cash</SelectItem>
              <SelectItem value="check">Check</SelectItem>
              <SelectItem value="bank_transfer">Bank Transfer</SelectItem>
              <SelectItem value="credit_card">Credit Card</SelectItem>
              <SelectItem value="mobile_payment">Mobile Payment</SelectItem>
            </SelectContent>
          </Select>
        </div>

        <!-- Notes -->
        <div class="grid gap-2">
          <Label for="edit-notes">Notes (Optional)</Label>
          <Textarea
            id="edit-notes"
            placeholder="Add any additional notes about this payment..."
            v-model="form.notes"
            class="bg-background resize-none"
            rows="3"
          />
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
            <DollarSign class="mr-2 h-4 w-4" />
            Update Payment
          </template>
        </Button>
      </DialogFooter>
    </DialogContent>
  </Dialog>
</template>
