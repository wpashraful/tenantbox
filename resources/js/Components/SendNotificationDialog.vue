 <script setup>
import { ref, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { Mail, Send } from 'lucide-vue-next';
import Dialog from '@/Components/ui/dialog.vue';
import DialogContent from '@/Components/ui/dialog-content.vue';
import DialogDescription from '@/Components/ui/dialog-description.vue';
import DialogFooter from '@/Components/ui/dialog-footer.vue';
import DialogHeader from '@/Components/ui/dialog-header.vue';
import DialogTitle from '@/Components/ui/dialog-title.vue';
import Button from '@/Components/ui/button.vue';
import Label from '@/Components/ui/label.vue';
import Textarea from '@/Components/ui/textarea.vue';
import Select from '@/Components/ui/select.vue';
import SelectContent from '@/Components/ui/select-content.vue';
import SelectItem from '@/Components/ui/select-item.vue';
import SelectTrigger from '@/Components/ui/select-trigger.vue';
import SelectValue from '@/Components/ui/select-value.vue';
import { useToast } from '@/Components/ui/toast/use-toast';

const props = defineProps({
  open: Boolean,
  tenant: Object,
});

const emit = defineEmits(['update:open']);

const { toast } = useToast();

const form = useForm({
  type: 'payment_reminder',
  message: '',
});

const notificationTypes = {
  payment_reminder: {
    label: 'Payment Reminder',
    defaultMessage: `Dear {tenant_name},\n\nThis is a friendly reminder that your rent payment of {rent_amount} is due on the {due_date} of this month.\n\nPlease make your payment at your earliest convenience.\n\nThank you,\nYour Landlord`
  },
  late_payment: {
    label: 'Late Payment Notice',
    defaultMessage: `Dear {tenant_name},\n\nWe noticed that your rent payment of {rent_amount} for {property_unit} is overdue.\n\nPlease contact us to arrange payment as soon as possible.\n\nThank you,\nYour Landlord`,
    partialMessage: `Dear {tenant_name},\n\nThank you for your recent payment of {paid_amount}.\n\nHowever, your rent payment for {property_unit} is now overdue. You still have an outstanding balance of {remaining_amount}.\n\nPlease contact us to arrange payment of the remaining balance as soon as possible.\n\nThank you,\nYour Landlord`
  },
  partial_payment: {
    label: 'Partial Payment Reminder',
    defaultMessage: `Dear {tenant_name},\n\nThank you for your recent payment of {paid_amount}.\n\nHowever, we notice there is still an outstanding balance of {remaining_amount} for {property_unit}.\n\nPlease arrange to pay the remaining balance at your earliest convenience.\n\nThank you,\nYour Landlord`
  },
  general: {
    label: 'General Message',
    defaultMessage: ''
  }
};

const updateMessage = (type) => {
  const notificationType = notificationTypes[type];
  
  // For general message type, always clear the message
  if (type === 'general') {
    form.message = '';
    return;
  }
  
  // Determine which template to use
  let template = notificationType.defaultMessage;
  
  // For late payment, check if there's a partial payment and use appropriate template
  if (type === 'late_payment' && props.tenant?.paid_amount > 0) {
    template = notificationType.partialMessage;
  }
  
  // For other types, populate the template
  if (template && props.tenant) {
    let message = template
      .replace('{tenant_name}', props.tenant.name)
      .replace('{rent_amount}', `$${parseFloat(props.tenant.rent_amount).toFixed(2)}`)
      .replace('{due_date}', props.tenant.due_date + (props.tenant.due_date === 1 ? 'st' : props.tenant.due_date === 2 ? 'nd' : props.tenant.due_date === 3 ? 'rd' : 'th'))
      .replace('{property_unit}', props.tenant.property_unit);
    
    // Handle partial payment placeholders if they exist in the template
    if (props.tenant.paid_amount !== undefined && props.tenant.paid_amount > 0) {
      const paidAmount = parseFloat(props.tenant.paid_amount);
      const rentAmount = parseFloat(props.tenant.rent_amount);
      const remainingAmount = rentAmount - paidAmount;
      
      message = message
        .replace('{paid_amount}', `$${paidAmount.toFixed(2)}`)
        .replace('{remaining_amount}', `$${remainingAmount.toFixed(2)}`);
    }
    
    form.message = message;
  } else if (template) {
    form.message = template;
  }
};

// Initialize with default message when dialog opens
const handleTypeChange = (newType) => {
  form.type = newType;
  updateMessage(newType);
};

// Watch for changes to tenant or dialog open state and update message
watch([() => props.tenant, () => props.open], ([newTenant, isOpen]) => {
  if (isOpen && newTenant) {
    // Reset to default type when opening
    form.type = 'payment_reminder';
    updateMessage(form.type);
  }
}, { immediate: true });

const handleSubmit = () => {
  if (!props.tenant?.id) {
    toast({
      title: 'Error',
      description: 'No tenant selected. Please try again.',
      variant: 'destructive',
    });
    return;
  }
  
  form.post(`/tenants/${props.tenant.id}/notify`, {
    preserveScroll: true,
    onSuccess: () => {
      toast({
        title: 'Notification Sent',
        description: `Email sent successfully to ${props.tenant.name} at ${props.tenant.email}`,
        variant: 'default',
      });
      form.reset();
      emit('update:open', false);
    },
    onError: (errors) => {
      toast({
        title: 'Error',
        description: errors.message || 'Failed to send notification. Please try again.',
        variant: 'destructive',
      });
    }
  });
};
</script>

<template>
  <Dialog :open="open" @update:open="(val) => emit('update:open', val)">
    <DialogContent class="sm:max-w-[550px] bg-card">
      <DialogHeader>
        <DialogTitle class="text-xl flex items-center gap-2">
          <Mail class="h-5 w-5 text-primary" />
          Send Notification
        </DialogTitle>
        <DialogDescription>
          Send a notification to {{ tenant?.name }} at {{ tenant?.email }}
        </DialogDescription>
      </DialogHeader>

      <div class="grid gap-4 py-4">
        <!-- Notification Type -->
        <div class="grid gap-2">
          <Label for="notification-type">Notification Type</Label>
          <Select :model-value="form.type" @update:model-value="handleTypeChange">
            <SelectTrigger id="notification-type" class="bg-background">
              <SelectValue />
            </SelectTrigger>
            <SelectContent>
              <SelectItem 
                v-for="(config, key) in notificationTypes" 
                :key="key" 
                :value="key"
              >
                {{ config.label }}
              </SelectItem>
            </SelectContent>
          </Select>
        </div>

        <!-- Message -->
        <div class="grid gap-2">
          <Label for="message">Message</Label>
          <Textarea
            id="message"
            v-model="form.message"
            placeholder="Enter your message..."
            class="bg-background resize-none min-h-[200px]"
            :rows="8"
          />
          <p class="text-xs text-muted-foreground">
            Customize the message above before sending.
          </p>
        </div>
      </div>

      <DialogFooter class="gap-2 sm:gap-0">
        <Button variant="outline" @click="emit('update:open', false)">
          Cancel
        </Button>
        <Button @click="handleSubmit" :disabled="form.processing || !form.message">
          <template v-if="form.processing">
            Sending...
          </template>
          <template v-else>
            <Send class="mr-2 h-4 w-4" />
            Send Notification
          </template>
        </Button>
      </DialogFooter>
    </DialogContent>
  </Dialog>
</template>
