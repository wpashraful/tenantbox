<script setup>
defineProps({
  class: String,
});
</script>

<template>
  <div :class="['text-sm [&_p]:leading-relaxed', $props.class]">
    <slot />
  </div>
</template>
