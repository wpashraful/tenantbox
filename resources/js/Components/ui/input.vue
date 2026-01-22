<script setup>
import { cn } from '@/lib/utils';

defineProps({
  class: String,
  type: {
    type: String,
    default: 'text'
  },
  disabled: Boolean,
  modelValue: [String, Number]
});

const emit = defineEmits(['update:modelValue']);
</script>

<template>
  <input
    :type="type"
    :class="cn(
      'flex h-10 w-full rounded-md border border-input bg-white px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50',
      $props.class
    )"
    :value="modelValue"
    @input="emit('update:modelValue', $event.target.value)"
    :disabled="disabled"
  />
</template>
