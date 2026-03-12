<template>
  <div class="vk" role="application" aria-label="Virtual keyboard">
    <div class="vk-row" v-for="(row, rIndex) in rows" :key="rIndex">
      <button
        v-for="key in row"
        :key="key.label"
        :class="['vk-key', { wide: key.wide, control: key.control, active: key.active } ]"
        @mousedown.prevent="onPress(key)">
        {{ key.label }}
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
const emit = defineEmits(['input', 'backspace', 'enter', 'close'])

const shift = ref(false)
const mode = ref('alpha') // 'alpha' or 'numeric'

const alphaBase = [
  ['q','w','e','r','t','y','u','i','o','p'],
  ['a','s','d','f','g','h','j','k','l'],
  ['SHIFT','z','x','c','v','b','n','m','BACK'],
  ['123','space','ENTER']
]

const numericBase = [
  ['1','2','3','4','5','6','7','8','9','0'],
  ['-','/',':',';','(',')','$','&','@','"'],
  ['#+=','.',',','?','!','\'', 'BACK'],
  ['ABC','space','ENTER']
]

function buildRows() {
  const base = mode.value === 'alpha' ? alphaBase : numericBase

  return base.map(row => row.map(k => {
    if (k === 'SHIFT') {
return { label: 'SHIFT', control: true, action: 'shift' }
}

    if (k === 'BACK') {
return { label: '⌫', control: true, action: 'backspace' }
}

    if (k === 'ENTER') {
return { label: 'Enter', wide: true, control: true, action: 'enter' }
}

    if (k === 'space') {
return { label: 'Space', wide: true, control: true, action: 'space' }
}

    if (k === '123' || k === 'ABC' || k === '#+=') {
return { label: k, control: true, action: 'mode' }
}

    return { label: (mode.value === 'alpha' && shift.value) ? k.toUpperCase() : k, value: (mode.value === 'alpha' && shift.value) ? k.toUpperCase() : k }
  }))
}

const rows = ref(buildRows())

function refresh() {
  rows.value = buildRows()
}

function onPress(key) {
  if (key.action === 'shift') {
    shift.value = !shift.value
    refresh()

    return
  }

  if (key.action === 'backspace') {
    emit('backspace')

    return
  }

  if (key.action === 'enter') {
    emit('enter')

    return
  }

  if (key.action === 'space') {
    emit('input', ' ')

    return
  }

  if (key.action === 'mode') {
    // toggle between modes: numeric <-> alpha (ABC)
    if (mode.value === 'alpha') {
      mode.value = 'numeric'
      // disable shift in numeric mode
      shift.value = false
    } else {
      mode.value = 'alpha'
    }

    refresh()

    return
  }

  if (key.value) {
    emit('input', key.value)

    // if shift was active, turn off after a key press (behavior like mobile)
    if (shift.value) {
      shift.value = false
      refresh()
    }
  }
}
</script>

<style scoped>
.vk { width: 100%; max-width: 760px; margin: 8px auto 0; user-select: none; }
.vk { position: sticky; bottom: 72px; z-index: 11001; }
.vk-row { display:flex; gap:8px; justify-content:center; margin-bottom:8px }
.vk-key { background: linear-gradient(180deg,#ffffff,#f2f7ff); border:1px solid rgba(2,10,28,0.06); padding:10px 12px; border-radius:8px; min-width:36px; font-weight:700; color:#07203a }
.vk-key.wide { min-width:140px }
.vk-key.control { background: linear-gradient(180deg,#eaf3ff,#dbefff); }
.vk-key:active { transform: translateY(1px); }
</style>