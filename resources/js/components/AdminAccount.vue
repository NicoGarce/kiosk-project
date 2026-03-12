<template>
  <div class="account">
    <div class="user">Signed in as</div>
    <div class="name">{{ user?.name ?? '—' }}</div>
    <div class="email">{{ user?.email ?? '—' }}</div>
    <button @click="logout" class="logout">Log out</button>
  </div>
</template>

<script setup>
import { usePage } from '@inertiajs/vue3'
import axios from 'axios'
import { computed } from 'vue'

const page = usePage()
const user = computed(() => {
  // guard against initial undefined page.props during HMR/initialization
  return page?.props?.value?.auth?.user ?? null
})

async function logout() {
  try {
    await axios.post('/logout')
    window.location.href = '/login'
  } catch (e) {
 console.error(e) 
}
}
</script>

<style scoped>
.account { margin-top:auto; font-size:13px }
.name { font-weight:600 }
.logout { margin-top:8px; background:#ef4444; color:#fff; border:none; padding:8px 10px; border-radius:6px }
</style>
