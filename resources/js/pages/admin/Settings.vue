<template>
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-6 max-w-3xl mx-auto">

      <div class="card p-4">
        <div class="mb-3 text-sm text-muted-foreground">
          <p class="mb-2 font-medium">How to get an API key</p>
          <ol class="list-decimal pl-5">
            <li>Sign in at <a class="underline" href="https://platform.openai.com/">platform.openai.com</a></li>
            <li>Open <strong>API Keys</strong> in your account and create a new secret key</li>
            <li>Copy the secret and paste it below — we store it encrypted on the server</li>
          </ol>
          <p class="mt-2 text-sm text-foreground"><strong>Do not paste other users' keys.</strong> This key grants access to the AI service.</p>
        </div>
        <label class="block mb-2 font-semibold">OpenAI API Key</label>
        <input v-model="apiKey" type="password" placeholder="Paste OpenAI API key here" class="w-full p-2 border rounded" />
        <div class="mt-3 flex gap-2">
          <button :disabled="saving" @click="save" class="btn">Save</button>
          <button @click="clearKey" class="btn ghost">Clear</button>
        </div>
        <p class="mt-3 text-sm text-foreground">This key is stored encrypted on the server. Do not paste user keys here.</p>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import axios from 'axios'
import { ref, onMounted } from 'vue'
import AppLayout from '@/layouts/AppLayout.vue'

const breadcrumbs = [{ title: 'API Settings' }]

const apiKey = ref('')
const saving = ref(false)

async function load() {
  try {
    const res = await axios.get('/api/admin/settings')

    // only indicate presence; not returning the value
    if (res.data?.has_api_key) {
apiKey.value = ''
} // leave empty; admin can replace
  } catch (e) {
 console.error(e) 
}
}

async function save() {
  saving.value = true

  try {
    await axios.post('/api/admin/settings', { api_key: apiKey.value || null })
    alert('API key saved')
    apiKey.value = ''
    await load()
  } catch (e) {
 console.error(e); alert('Save failed') 
} finally {
 saving.value = false 
}
}

async function clearKey() {
  if (!confirm('Clear saved API key?')) {
return
}

  try {
    await axios.post('/api/admin/settings', { api_key: null })
    alert('Cleared')
  } catch (e) {
 console.error(e); alert('Failed') 
}
}

onMounted(load)
</script>

<style scoped>
.card { background: var(--card); color: var(--card-foreground); border-radius: 8px }
.btn { background: var(--primary); color: var(--primary-foreground); padding: 8px 12px; border-radius:6px }
.btn.ghost { background: transparent; border: 1px solid var(--border); color: var(--foreground) }
</style>
