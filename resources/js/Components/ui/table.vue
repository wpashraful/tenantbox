<script setup>
import { cn } from '@/lib/utils';

defineProps({
  class: String
});
</script>

<template>
  <div :class="cn('w-full overflow-auto', $props.class)">
    <table class="w-full caption-bottom text-sm">
      <slot />
    </table>
  </div>
</template>
