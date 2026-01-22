<script setup>
import Card from '@/Components/ui/card.vue';
import CardContent from '@/Components/ui/card-content.vue';
import { cn } from '@/lib/utils';

const props = defineProps({
  title: String,
  value: String,
  subtitle: String,
  icon: null,
  variant: {
    type: String,
    validator: (value) => ['success', 'warning', 'destructive'].includes(value)
  }
});

const variantStyles = {
  success: {
    icon: 'bg-success/10 text-success',
    value: 'text-success',
  },
  warning: {
    icon: 'bg-warning/10 text-warning',
    value: 'text-warning',
  },
  destructive: {
    icon: 'bg-destructive/10 text-destructive',
    value: 'text-destructive',
  },
};

const styles = variantStyles[props.variant];
</script>

<template>
  <Card class="animate-fade-in border-border bg-card transition-shadow hover:shadow-md">
    <CardContent class="p-6">
      <div class="flex items-start justify-between">
        <div class="space-y-1">
          <p class="text-sm font-medium text-muted-foreground">{{ title }}</p>
          <p :class="cn('text-2xl font-bold', styles.value)">{{ value }}</p>
          <p v-if="subtitle" class="text-sm text-muted-foreground">{{ subtitle }}</p>
        </div>
        <div :class="cn('flex h-10 w-10 items-center justify-center rounded-lg', styles.icon)">
          <component :is="icon" class="h-5 w-5" />
        </div>
      </div>
    </CardContent>
  </Card>
</template>
