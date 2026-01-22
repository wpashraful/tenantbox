<script setup>
import { cn } from '@/lib/utils';

defineProps({
  class: String,
  disabled: Boolean,
  rows: {
    type: Number,
    default: 3
  },
  modelValue: String
});

const emit = defineEmits(['update:modelValue']);
</script>

<template>
  <textarea
    :class="cn(
      'flex min-h-[80px] w-full rounded-md border border-input bg-white px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50',
      $props.class
    )"
    :value="modelValue"
    @input="emit('update:modelValue', $event.target.value)"
    :disabled="disabled"
    :rows="rows"
  />
</template>
