<script setup>
import { SelectRoot } from 'radix-vue';

defineProps({
  modelValue: [String, Number],
  defaultValue: [String, Number],
  disabled: Boolean
});

const emit = defineEmits(['update:modelValue']);
</script>

<template>
  <SelectRoot :model-value="modelValue" :default-value="defaultValue" :disabled="disabled" @update:model-value="emit('update:modelValue', $event)">
    <slot />
  </SelectRoot>
</template>
