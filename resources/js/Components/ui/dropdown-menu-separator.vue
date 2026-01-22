<script setup>
import { DropdownMenuSeparator } from 'radix-vue';
import { cn } from '@/lib/utils';

defineProps({
  class: String
});
</script>

<template>
  <DropdownMenuSeparator :class="cn('-mx-1 my-1 h-px bg-muted', $props.class)" />
</template>
