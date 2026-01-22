<script setup>
import { AvatarFallback as AvatarFallbackPrimitive } from 'radix-vue';
import { cn } from '@/lib/utils';

defineProps({
  class: String
});
</script>

<template>
  <AvatarFallbackPrimitive :class="cn('flex h-full w-full items-center justify-center rounded-full bg-muted', $props.class)">
    <slot />
  </AvatarFallbackPrimitive>
</template>
