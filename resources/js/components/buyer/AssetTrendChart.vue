<template>
  <svg :viewBox="`0 0 ${width} ${chartHeight}`" class="h-full w-full" preserveAspectRatio="none">
    <line
      x1="0"
      :y1="chartHeight - 8"
      :x2="width"
      :y2="chartHeight - 8"
      stroke="#e6eaf2"
      stroke-width="1"
    />
    <polyline
      :points="points"
      fill="none"
      stroke="#2f6bff"
      stroke-width="2"
      stroke-linecap="round"
      stroke-linejoin="round"
    />
    <circle
      v-for="(point, index) in pointPairs"
      :key="index"
      :cx="point.x"
      :cy="point.y"
      r="3"
      fill="#2f6bff"
    />
  </svg>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  seed: {
    type: Number,
    required: true,
  },
  height: {
    type: Number,
    default: 120,
  },
});

const width = 220;
const chartHeight = computed(() => props.height);
const years = 6;

const values = computed(() => {
  const data = [];

  for (let index = 0; index < years; index += 1) {
    const wave = Math.sin((props.seed + index) * 1.7) * 18;
    const trend = index * 11;
    data.push(35 + trend + wave);
  }

  return data;
});

const pointPairs = computed(() => {
  const max = Math.max(...values.value);
  const min = Math.min(...values.value);
  const range = Math.max(max - min, 1);
  const height = chartHeight.value;

  return values.value.map((value, index) => ({
    x: 8 + (index * (width - 16)) / (years - 1),
    y: height - 12 - ((value - min) / range) * (height - 28),
  }));
});

const points = computed(() => pointPairs.value.map((point) => `${point.x},${point.y}`).join(' '));
</script>
