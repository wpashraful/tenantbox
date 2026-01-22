<script setup>
import { useForm } from '@inertiajs/vue3';
import { AlertTriangle } from 'lucide-vue-next';
import Dialog from '@/Components/ui/dialog.vue';
import DialogContent from '@/Components/ui/dialog-content.vue';
import DialogDescription from '@/Components/ui/dialog-description.vue';
import DialogFooter from '@/Components/ui/dialog-footer.vue';
import DialogHeader from '@/Components/ui/dialog-header.vue';
import DialogTitle from '@/Components/ui/dialog-title.vue';
import Button from '@/Components/ui/button.vue';
import { useToast } from '@/Components/ui/toast/use-toast';

const props = defineProps({
  open: Boolean,
  tenant: Object,
});

const emit = defineEmits(['update:open']);

const { toast } = useToast();

const form = useForm({});

const handleDelete = () => {
  if (!props.tenant?.id) return;
  
  form.delete(`/tenants/${props.tenant.id}`, {
    preserveScroll: true,
    onSuccess: () => {
      toast({
        title: 'Success',
        description: 'Tenant deleted successfully',
        variant: 'default',
      });
      emit('update:open', false);
    },
    onError: () => {
      toast({
        title: 'Error',
        description: 'Failed to delete tenant. Please try again.',
        variant: 'destructive',
      });
    }
  });
};
</script>

<template>
  <Dialog :open="open" @update:open="(val) => emit('update:open', val)">
    <DialogContent class="sm:max-w-[425px]">
      <DialogHeader>
        <DialogTitle class="flex items-center gap-2 text-destructive">
          <AlertTriangle class="h-5 w-5" />
          Delete Tenant
        </DialogTitle>
        <DialogDescription class="pt-2">
          Are you sure you want to delete <strong class="text-foreground">{{ tenant?.name }}</strong>?
          <br><br>
          This action cannot be undone and will permanently remove all tenant data including payment history.
        </DialogDescription>
      </DialogHeader>
      <DialogFooter class="gap-2 sm:gap-0">
        <Button variant="outline" @click="emit('update:open', false)">
          Cancel
        </Button>
        <Button 
          variant="destructive"
          @click="handleDelete"
          :disabled="form.processing"
        >
          {{ form.processing ? 'Deleting...' : 'Delete Tenant' }}
        </Button>
      </DialogFooter>
    </DialogContent>
  </Dialog>
</template>

