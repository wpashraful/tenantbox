<script setup>
import { DropdownMenuTrigger } from 'radix-vue';

defineProps({
  asChild: Boolean,
  disabled: Boolean
});
</script>

<template>
  <DropdownMenuTrigger :as-child="asChild" :disabled="disabled">
    <slot />
  </DropdownMenuTrigger>
</template>
