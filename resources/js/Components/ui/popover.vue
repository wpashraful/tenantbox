<script setup>
import { PopoverRoot } from 'radix-vue';

defineProps({
  open: Boolean,
  defaultOpen: Boolean
});

const emit = defineEmits(['update:open']);
</script>

<template>
  <PopoverRoot :open="open" :default-open="defaultOpen" @update:open="emit('update:open', $event)">
    <slot />
  </PopoverRoot>
</template>
