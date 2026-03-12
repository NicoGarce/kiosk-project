<template>
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-6 max-w-3xl mx-auto">

      <Card>
        <CardHeader class="flex items-center justify-between">
          <div>
            <CardTitle>Accounts</CardTitle>
            <div class="text-sm text-muted-foreground">Total: {{ users.length }}</div>
          </div>
          <div class="flex items-center gap-2">
            <Input v-model="search" placeholder="Search users" class="w-64" />
            <Dialog v-model:open="isOpen">
              <template #default>
                <DialogTrigger as-child>
                  <Button variant="default">Add account</Button>
                </DialogTrigger>
                <DialogContent class="sm:max-w-md">
                  <DialogHeader>
                    <DialogTitle>Create account</DialogTitle>
                    <DialogDescription>Fill name, email and a temporary password.</DialogDescription>
                  </DialogHeader>

                  <form @submit.prevent="createUser" class="space-y-3">
                    <Input v-model="form.name" placeholder="Full name" />
                    <Input v-model="form.email" placeholder="Email" />
                    <Input v-model="form.password" type="password" placeholder="Password" />
                    <label class="flex items-center gap-2"><input type="checkbox" v-model="form.is_admin" /> Make admin</label>
                    <DialogFooter class="gap-2 mt-2">
                      <DialogClose as-child>
                        <Button variant="ghost" @click="closeModal">Cancel</Button>
                      </DialogClose>
                      <Button type="submit" :disabled="creating">Create</Button>
                    </DialogFooter>
                  </form>
                </DialogContent>
              </template>
            </Dialog>
          </div>
        </CardHeader>

        <CardContent>
          <template v-if="loading">
            <div class="space-y-3">
              <div class="h-6 w-48 bg-muted rounded-md animate-pulse"></div>
              <div class="h-4 w-72 bg-muted rounded-md animate-pulse"></div>
              <div class="h-4 w-40 bg-muted rounded-md animate-pulse"></div>
            </div>
          </template>
          <template v-else>
            <ul class="space-y-3">
              <li v-for="u in filteredUsers" :key="u.id" class="flex items-center justify-between gap-4">
                <div>
                  <div class="font-medium">{{ u.name }}</div>
                  <div class="text-sm text-muted-foreground">{{ u.email }} · Joined {{ new Date(u.created_at).toLocaleDateString() }}</div>
                </div>
                <div class="flex items-center gap-2">
                  <template v-if="currentUser && currentUser.is_admin">
                    <Button size="sm" variant="outline" @click="toggleAdmin(u)">{{ u.is_admin ? 'Revoke admin' : 'Make admin' }}</Button>
                    <Button size="sm" variant="destructive" @click="deleteUser(u)">Delete</Button>
                  </template>
                  <template v-else>
                    <div class="text-sm text-muted-foreground">(admin actions hidden)</div>
                  </template>
                </div>
              </li>
            </ul>
          </template>
        </CardContent>
      </Card>
    </div>
  </AppLayout>
</template>

<script setup>
import { usePage } from '@inertiajs/vue3'
import axios from 'axios'
import { ref, onMounted, computed } from 'vue'
import { Button } from '@/components/ui/button'
import { Card, CardHeader, CardTitle, CardContent } from '@/components/ui/card'
import { Dialog, DialogTrigger, DialogContent, DialogHeader, DialogFooter, DialogTitle, DialogDescription, DialogClose } from '@/components/ui/dialog'
import { Input } from '@/components/ui/input'
import AppLayout from '@/layouts/AppLayout.vue'
// deleted DeleteUser usage; using inline delete action

const breadcrumbs = [{ title: 'Accounts' }]
const users = ref([])
const loading = ref(true)
const search = ref('')
const isOpen = ref(false)
const form = ref({ name: '', email: '', password: '', is_admin: false })
const creating = ref(false)
const page = usePage()
const currentUser = computed(() => page.props.auth?.user || null)

async function load() {
  try {
    const res = await axios.get('/api/users')
    users.value = res.data
  } catch (e) {
 console.error(e) 
} finally {
 loading.value = false 
}
}

async function toggleAdmin(u) {
  try {
    const res = await axios.post(`/api/users/${u.id}/toggle-admin`)
    Object.assign(u, res.data)
  } catch (e) {
 console.error(e); alert('Failed') 
}
}

async function createUser() {
  if (!form.value.name || !form.value.email || !form.value.password) {
 alert('Fill name, email, password');

 return 
}

  creating.value = true

  try {
    const res = await axios.post('/api/users', form.value)
    users.value.unshift(res.data)
    form.value = { name: '', email: '', password: '', is_admin: false }
    isOpen.value = false
  } catch (e) {
 console.error(e); alert(e?.response?.data?.message || 'Failed to create user') 
} finally {
 creating.value = false 
}
}

function closeModal() {
 isOpen.value = false 
}

async function onUserDeleted(user) {
  users.value = users.value.filter(u => u.id !== user.id)
}

async function deleteUser(u) {
  if (!confirm(`Delete ${u.email}?`)) {
return
}

  try {
    await axios.delete(`/api/users/${u.id}`)
    users.value = users.value.filter(x => x.id !== u.id)
    alert('Deleted')
  } catch (e) {
 console.error(e); alert(e?.response?.data?.message || 'Failed to delete') 
}
}

const filteredUsers = computed(() => {
  const q = search.value.trim().toLowerCase()

  if (!q) {
return users.value
}

  return users.value.filter(u => ((u.name || '') + ' ' + (u.email || '')).toLowerCase().includes(q))
})

onMounted(load)
</script>
