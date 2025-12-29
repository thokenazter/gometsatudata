<template>
  <div class="bg-white/95 rounded-full shadow border border-slate-200 px-2 py-1">
    <div class="flex items-center gap-1 overflow-x-auto whitespace-nowrap max-w-[92vw] md:max-w-[70vw]">
      <span class="hidden md:inline text-xs text-slate-600 px-2">Pilih Desa:</span>
      <button
        v-for="v in villages"
        :key="v.key"
        class="px-3 py-1 text-xs md:text-sm rounded-full border border-slate-200 bg-slate-50 hover:bg-slate-100 active:bg-slate-200 text-slate-700"
        @click="goToVillage(v)"
      >
        {{ v.label }}
      </button>
    </div>
  </div>
</template>

<script setup>
import { useMapStore } from '../../stores/mapStore'

const store = useMapStore()

const DEFAULT_ZOOM = 18 
const villages = [
  { key: 'gomarmeti', label: 'Desa gomarmeti', lat: -6.6206623261164905, lng: 134.5004950366667 },
  { key: 'gomarsungai', label: 'Desa Gomarsungai',  lat: -6.562857527059398, lng: 134.4897558747482 },
  { key: 'jorang',     label: 'Desa Jorang',      lat: -6.715458527268694, lng: 134.4226447568001 },
]  
function goToVillage(v) {
  const z = Math.max(store.zoom, DEFAULT_ZOOM)
  try {
    window.dispatchEvent(new CustomEvent('map:goto', { detail: { lat: v.lat, lng: v.lng, zoom: z } }))
  } catch (_) {}
  store.setCenter({ lat: v.lat, lng: v.lng })
  store.setZoom(z)
}
</script>

<style scoped>
/* no-op */
</style>
