<script setup>
import Dialog from '@/Components/ui/dialog.vue';
import DialogContent from '@/Components/ui/dialog-content.vue';
import DialogTitle from '@/Components/ui/dialog-title.vue';
import DialogDescription from '@/Components/ui/dialog-description.vue';
import PaymentReceipt from '@/Components/PaymentReceipt.vue';

const props = defineProps({
  open: Boolean,
  payment: Object,
});

const emit = defineEmits(['update:open']);
</script>

<template>
  <Dialog :open="open" @update:open="(val) => emit('update:open', val)">
    <DialogContent class="sm:max-w-[500px] max-h-[90vh] overflow-y-auto p-6">
      <DialogTitle class="sr-only">Payment Receipt</DialogTitle>
      <DialogDescription class="sr-only">View and download payment receipt</DialogDescription>
      <PaymentReceipt v-if="payment" :payment="payment" />
    </DialogContent>
  </Dialog>
</template>
