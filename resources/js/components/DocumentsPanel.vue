<template>
  <Card>
    <CardHeader class="flex items-center justify-between">
      <div>
        <CardTitle>Documents</CardTitle>
        <div class="text-sm text-muted-foreground">Total: {{ documents.length }}</div>
      </div>
      <div class="flex items-center gap-2">
        <Input v-model="search" placeholder="Search documents" class="w-64" />
        <Dialog v-model:open="isOpen">
          <template #default>
            <DialogTrigger as-child>
              <Button variant="default">Upload</Button>
            </DialogTrigger>
            <DialogContent class="sm:max-w-md">
              <DialogHeader>
                <DialogTitle>Upload Document</DialogTitle>
                <DialogDescription>Upload a PDF and give it a title.</DialogDescription>
              </DialogHeader>

              <form @submit.prevent="uploadDocument" class="space-y-3">
                <Input v-model="newDoc.title" placeholder="Title" />
                <div class="file-row">
                  <input class="file-input" type="file" ref="fileInput" accept="application/pdf" @change="onFileChange" />
                  <label class="file-button" @click.prevent="$refs.fileInput.click()">Choose PDF</label>
                  <span class="file-name" v-if="fileName">{{ fileName }}</span>
                </div>
                <DialogFooter class="gap-2 mt-2">
                  <DialogClose as-child>
                    <Button variant="ghost" @click="closeModal">Cancel</Button>
                  </DialogClose>
                  <Button variant="default" type="submit" :disabled="uploading">Upload</Button>
                </DialogFooter>
              </form>
            </DialogContent>
          </template>
        </Dialog>
      </div>
    </CardHeader>

    <CardContent>
      <ul class="doc-list mt-4">
        <li v-for="doc in filteredDocs" :key="doc.id">
          <div class="doc-item flex items-center justify-between">
            <div>
              <a :href="storageUrl(doc.filename)" target="_blank" class="doc-link font-medium">{{ doc.title }}</a>
              <div class="meta text-sm text-muted-foreground">{{ doc.uploaded_at }}</div>
            </div>
            <div>
              <Button variant="destructive" size="sm" @click="removeDoc(doc.id)">Delete</Button>
            </div>
          </div>
        </li>
      </ul>
    </CardContent>
  </Card>
</template>

<script setup>
import axios from 'axios'
import { ref, computed, onMounted } from 'vue'
import { Button } from '@/components/ui/button'
import { Card, CardHeader, CardTitle, CardContent } from '@/components/ui/card'
import { Dialog, DialogTrigger, DialogContent, DialogHeader, DialogFooter, DialogTitle, DialogDescription, DialogClose } from '@/components/ui/dialog'
import { Input } from '@/components/ui/input'

const documents = ref([])
const search = ref('')
const newDoc = ref({ title: '' })
const uploading = ref(false)
const fileInput = ref(null)
const fileName = ref('')
const isOpen = ref(false)

function storageUrl(path) {
  if (!path) {
return '#'
}

  return `/storage/${path}`
}

async function loadDocs() {
  try {
    const res = await axios.get('/api/documents')
    documents.value = res.data
  } catch (e) {
 console.error(e) 
}
}

async function uploadDocument() {
  const file = fileInput.value?.files?.[0]

  if (!file) {
 alert('Select a PDF file');

 return 
}

  if (!newDoc.value.title.trim()) {
 alert('Enter a title');

 return 
}

  uploading.value = true
  const fd = new FormData()
  fd.append('title', newDoc.value.title)
  fd.append('file', file)

  try {
    const res = await axios.post('/api/documents/upload', fd, { headers: { 'Content-Type': 'multipart/form-data' } })
    documents.value.unshift(res.data)
    newDoc.value.title = ''

    if (fileInput.value) {
fileInput.value.value = null
}

    fileName.value = ''
  } catch (e) {
 console.error(e) 
} finally {
 uploading.value = false 
}
}

function onFileChange(e) {
  const file = e.target.files?.[0]
  fileName.value = file ? file.name : ''
}

function closeModal() {
  isOpen.value = false
  resetDoc()
}

async function removeDoc(id) {
  if (!confirm('Delete this document?')) {
return
}

  try {
    await axios.delete(`/api/documents/${id}`)
    documents.value = documents.value.filter(d => d.id !== id)
  } catch (e) {
 console.error(e) 
}
}

const filteredDocs = computed(() => {
  const q = search.value.trim().toLowerCase()

  if (!q) {
return documents.value
}

  return documents.value.filter(d => (d.title || '').toLowerCase().includes(q))
})

onMounted(loadDocs)

function resetDoc() {
  newDoc.value.title = ''

  if (fileInput.value) {
fileInput.value.value = null
}

  fileName.value = ''
}
</script>

<style scoped>
.card { padding:12px; border-radius:10px; margin-bottom:18px; box-shadow:0 6px 18px rgba(13, 16, 23, 0.06) }
.modern-input { width:100%; padding:10px 12px; margin-bottom:8px; border-radius:10px; border:1px solid rgba(15,23,42,0.06); background:var(--card-bg, transparent); color:inherit }
.modern-input::placeholder { color: #9ca3af }
.file-row { display:flex; align-items:center; gap:8px }
.file-input { display:none }
.file-button { cursor:pointer; background:linear-gradient(90deg,#06b6d4,#0ea5e9); color:#fff; padding:8px 12px; border-radius:8px }
.file-name { font-size:0.9rem; color:var(--muted,#64748b) }
.doc-list { list-style:none; padding:0; margin:12px 0 0 0 }
.doc-item { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:12px 0; border-bottom:1px solid rgba(15,23,42,0.04) }
.danger { background:#ef4444; color:#fff; border:none; padding:8px 10px; border-radius:8px }
.btn-primary { background:linear-gradient(90deg,#0ea5e9,#0369a1); color:#fff; border:none; padding:8px 14px; border-radius:8px; box-shadow:0 6px 12px rgba(3, 105, 161, 0.08) }
.btn-ghost { background:transparent; color:inherit; border:1px solid rgba(15,23,42,0.06); padding:8px 12px; border-radius:8px }
</style>
