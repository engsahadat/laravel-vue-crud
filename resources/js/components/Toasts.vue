<template>
  <div class="fixed top-4 right-4 space-y-2 z-50 w-72" v-if="toasts.items.length">
    <div v-for="t in toasts.items" :key="t.id" :class="wrapperClass(t)">
      <div class="flex justify-between items-start gap-3">
        <span class="text-sm leading-5">{{ t.message }}</span>
        <button class="text-xs opacity-60 hover:opacity-100" @click="remove(t.id)">✕</button>
      </div>
    </div>
  </div>
</template>
<script setup>
import { useToasts } from '../composables/useToasts';
const { state: toasts, remove } = useToasts();
function wrapperClass(t) {
  const base = 'px-4 py-3 rounded shadow text-white animate-fade-in';
  const color = t.type === 'error' ? 'bg-red-600' : t.type === 'info' ? 'bg-blue-600' : 'bg-green-600';
  return base + ' ' + color;
}
</script>
<style scoped>
@keyframes fadeIn { from { opacity:0; transform: translateY(-4px);} to { opacity:1; transform: translateY(0);} }
.animate-fade-in { animation: fadeIn .18s ease-out; }
</style>
