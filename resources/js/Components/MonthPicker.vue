<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { ChevronLeft, ChevronRight } from 'lucide-vue-next';

const props = defineProps({
  modelValue: String,
});

const emit = defineEmits(['update:modelValue']);

const isOpen = ref(false);
const currentYear = ref(new Date().getFullYear());
const currentMonth = ref(new Date().getMonth());

const months = [
  'January', 'February', 'March', 'April', 'May', 'June',
  'July', 'August', 'September', 'October', 'November', 'December'
];

const selectedValue = computed({
  get: () => props.modelValue,
  set: (value) => emit('update:modelValue', value),
});

const displayText = computed(() => {
  if (!selectedValue.value) return 'Select Month';
  const [year, month] = selectedValue.value.split('-');
  return `${months[parseInt(month) - 1]} ${year}`;
});

const selectMonth = (monthIndex) => {
  const month = String(monthIndex + 1).padStart(2, '0');
  selectedValue.value = `${currentYear.value}-${month}`;
  isOpen.value = false;
};

const previousYear = () => {
  currentYear.value--;
};

const nextYear = () => {
  currentYear.value++;
};

const toggleDropdown = () => {
  isOpen.value = !isOpen.value;
};

const closeDropdown = (event) => {
  if (!event.target.closest('.month-picker')) {
    isOpen.value = false;
  }
};

onMounted(() => {
  document.addEventListener('click', closeDropdown);
});

onUnmounted(() => {
  document.removeEventListener('click', closeDropdown);
});
</script>

<template>
  <div class="month-picker relative">
    <button
      type="button"
      @click="toggleDropdown"
      class="flex h-10 w-[180px] items-center justify-between rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 cursor-pointer hover:bg-accent"
    >
      <span>{{ displayText }}</span>
      <svg
        class="h-4 w-4 opacity-50"
        fill="none"
        stroke="currentColor"
        viewBox="0 0 24 24"
      >
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M19 9l-7 7-7-7"
        />
      </svg>
    </button>

    <div
      v-if="isOpen"
      class="absolute z-50 mt-2 w-[320px] rounded-md border bg-popover p-4 shadow-md"
    >
      <!-- Year Navigation -->
      <div class="flex items-center justify-between mb-4">
        <button
          type="button"
          @click="previousYear"
          class="p-1 hover:bg-accent rounded"
        >
          <ChevronLeft class="h-4 w-4" />
        </button>
        <span class="font-semibold">{{ currentYear }}</span>
        <button
          type="button"
          @click="nextYear"
          class="p-1 hover:bg-accent rounded"
        >
          <ChevronRight class="h-4 w-4" />
        </button>
      </div>

      <!-- Month Grid (4 columns) -->
      <div class="grid grid-cols-4 gap-2">
        <button
          v-for="(month, index) in months"
          :key="index"
          type="button"
          @click="selectMonth(index)"
          :class="[
            'px-3 py-2 text-sm rounded-md transition-colors',
            selectedValue === `${currentYear}-${String(index + 1).padStart(2, '0')}`
              ? 'bg-primary text-primary-foreground'
              : 'hover:bg-accent'
          ]"
        >
          {{ month.substring(0, 3) }}
        </button>
      </div>
    </div>
  </div>
</template>
