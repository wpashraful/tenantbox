<script setup>
import { SelectValue } from 'radix-vue';

defineProps({
  placeholder: String
});
</script>

<template>
  <SelectValue :placeholder="placeholder">
    <slot />
  </SelectValue>
</template>
