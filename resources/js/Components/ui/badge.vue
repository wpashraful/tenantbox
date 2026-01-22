<script setup>
import { computed } from 'vue';
import { cn } from '@/lib/utils';

const props = defineProps({
  variant: {
    type: String,
    default: 'default'
  },
  class: String
});

const badgeVariants = computed(() => {
  const variants = {
    default: 'border-transparent bg-primary text-primary-foreground hover:bg-primary/80',
    secondary: 'border-transparent bg-secondary text-secondary-foreground hover:bg-secondary/80',
    destructive: 'border-transparent bg-destructive text-destructive-foreground hover:bg-destructive/80',
    outline: 'text-foreground',
    paid: 'border-transparent bg-success/10 text-success hover:bg-success/20',
    warning: 'border-transparent bg-amber-500/10 text-amber-600 hover:bg-amber-500/20',
    unpaid: 'border-transparent bg-muted text-muted-foreground',
    late: 'border-transparent bg-destructive/10 text-destructive hover:bg-destructive/20',
  };

  return cn(
    'inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2',
    variants[props.variant],
    props.class
  );
});
</script>

<template>
  <div :class="badgeVariants">
    <slot />
  </div>
</template>
