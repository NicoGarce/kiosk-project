<template>
  <div class="card">
    <h3>Accounts</h3>
    <p>Manage user accounts (list, promote, deactivate).</p>
    <div class="list">
      <ul>
        <li v-for="u in users" :key="u.id">
          <div class="row">
            <div>
              <div class="name">{{ u.name }}</div>
              <div class="email">{{ u.email }}</div>
            </div>
            <div>
              <button @click="toggleAdmin(u)">{{ u.is_admin ? 'Revoke' : 'Make admin' }}</button>
            </div>
          </div>
        </li>
      </ul>
    </div>
  </div>
</template>

<script setup>
import axios from 'axios'
import { ref, onMounted } from 'vue'

const users = ref([])

async function load() {
  try {
    const res = await axios.get('/api/users')
    users.value = res.data
  } catch (e) {
 console.error(e) 
}
}

async function toggleAdmin(u) {
  try {
    await axios.post(`/api/users/${u.id}/toggle-admin`)
    u.is_admin = !u.is_admin
  } catch (e) {
 console.error(e) 
}
}

onMounted(load)
</script>

<style scoped>
.row { display:flex; justify-content:space-between; gap:12px; padding:8px 0 }
</style>
