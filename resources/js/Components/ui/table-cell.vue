<script setup>
import { cn } from '@/lib/utils';

defineProps({
  class: String,
  colspan: Number
});
</script>

<template>
  <td :class="cn('p-4 align-middle [&:has([role=checkbox])]:pr-0', $props.class)" :colspan="colspan">
    <slot />
  </td>
</template>
