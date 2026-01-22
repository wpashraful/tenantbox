<script setup>
import { computed, ref, watch } from 'vue'
import {
  CalendarRoot,
  CalendarCell,
  CalendarCellTrigger,
  CalendarGrid,
  CalendarGridBody,
  CalendarGridHead,
  CalendarGridRow,
  CalendarHeadCell,
  CalendarHeader,
  CalendarHeading,
  CalendarNext,
  CalendarPrev,
} from 'radix-vue'
import { CalendarDate, getLocalTimeZone, today, fromDate } from '@internationalized/date'
import { ChevronLeft, ChevronRight } from 'lucide-vue-next'
import { cn } from '@/lib/utils'

const props = defineProps({
  selected: { type: [Date, Object], default: undefined }, // Changed from modelValue to selected to match usage
  class: { type: String, default: '' },
  locale: { type: String, default: 'en-US' },
  mode: { type: String, default: 'single' },
  initialFocus: { type: Boolean, default: false }
})

const emits = defineEmits(['update:selected']) // Changed from update:modelValue to update:selected

// Helper to convert JS Date to CalendarDate (Radix Vue expects this)
function toCalendarDate(date) {
  if (!date) return undefined
  // If it's already a CalendarDate (checking generic structure or instance)
  if (date && typeof date.day === 'number' && typeof date.month === 'number' && typeof date.year === 'number') {
    return date
  }
  try {
    return fromDate(date, getLocalTimeZone())
  } catch (e) {
    // Fallback or handle invalid date
    return undefined
  }
}

// Helper to convert CalendarDate back to JS Date
function toDate(calendarDate) {
  if (!calendarDate) return undefined
  try {
    return calendarDate.toDate(getLocalTimeZone())
  } catch (e) {
    return new Date()
  }
}

const placeholder = ref(toCalendarDate(props.selected) || today(getLocalTimeZone()))

const model = computed({
  get: () => toCalendarDate(props.selected),
  set: (v) => {
    emits('update:selected', v ? toDate(v) : undefined)
  }
})

watch(() => props.selected, (v) => {
  if (v) {
    placeholder.value = toCalendarDate(v)
  }
})
</script>

<template>
  <CalendarRoot
    v-slot="{ weekDays, grid }"
    v-model="model"
    v-model:placeholder="placeholder"
    :class="cn('p-3', props.class)"
  >
    <CalendarHeader>
      <CalendarPrev
        :class="cn(
          'h-7 w-7 bg-transparent p-0 opacity-50 hover:opacity-100 flex items-center justify-center rounded-md border border-input hover:bg-accent hover:text-accent-foreground',
        )"
      >
        <ChevronLeft class="h-4 w-4" />
      </CalendarPrev>
      <CalendarHeading class="text-sm font-medium" />
      <CalendarNext
         :class="cn(
          'h-7 w-7 bg-transparent p-0 opacity-50 hover:opacity-100 flex items-center justify-center rounded-md border border-input hover:bg-accent hover:text-accent-foreground',
        )"
      >
        <ChevronRight class="h-4 w-4" />
      </CalendarNext>
    </CalendarHeader>
    <div class="flex flex-col space-y-4 pt-4 sm:flex-row sm:gap-x-4 sm:gap-y-0">
      <CalendarGrid v-for="month in grid" :key="month.value.toString()" class="w-full border-collapse space-y-1">
        <CalendarGridHead>
          <CalendarGridRow class="flex">
            <CalendarHeadCell
              v-for="day in weekDays"
              :key="day"
              class="text-muted-foreground rounded-md w-9 font-normal text-[0.8rem]"
            >
              {{ day }}
            </CalendarHeadCell>
          </CalendarGridRow>
        </CalendarGridHead>
        <CalendarGridBody class="grid">
          <CalendarGridRow
            v-for="(weekDates, index) in month.rows"
            :key="index"
            class="flex w-full mt-2"
          >
            <CalendarCell
              v-for="weekDate in weekDates"
              :key="weekDate.toString()"
              :date="weekDate"
            >
              <CalendarCellTrigger
                :day="weekDate"
                :month="month.value"
                :class="cn(
                  'relative flex items-center justify-center whitespace-nowrap rounded-md p-0 text-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50 hover:bg-accent hover:text-accent-foreground h-9 w-9 p-0 font-normal aria-selected:opacity-100 cursor-pointer',
                  '[&[data-selected]]:bg-primary [&[data-selected]]:text-primary-foreground [&[data-selected]]:hover:bg-primary [&[data-selected]]:hover:text-primary-foreground',
                  '[&[data-today]]:bg-accent [&[data-today]]:text-accent-foreground',
                  '[&[data-outside-month]]:text-muted-foreground [&[data-outside-month]]:opacity-50'
                )"
              >
                {{ weekDate.day }}
              </CalendarCellTrigger>
            </CalendarCell>
          </CalendarGridRow>
        </CalendarGridBody>
      </CalendarGrid>
    </div>
  </CalendarRoot>
</template>
