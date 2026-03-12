<template>
  <div class="admin-panel">
    <header class="admin-header">
      <h2>Admin Panel</h2>
      <div class="actions">
        <input v-model="search" placeholder="Search FAQs or Documents" class="search" />
      </div>
    </header>

    <nav class="tabs">
      <button :class="{ active: tab === 'faqs' }" @click="tab = 'faqs'">FAQs</button>
      <button :class="{ active: tab === 'documents' }" @click="tab = 'documents'">Documents</button>
      <button :class="{ active: tab === 'accounts' }" @click="tab = 'accounts'">Accounts</button>
    </nav>

    <main class="tab-content">
      <section v-if="tab === 'faqs'" class="card">
        <div class="section-head">
          <h3>FAQ Management</h3>
          <div class="small-meta">Total: {{ faqs.length }}</div>
        </div>

        <div class="faq-form grid">
          <input v-model="newFaq.question" placeholder="Question" />
          <input v-model="newFaq.keywords" placeholder="Keywords (comma separated)" />
          <textarea v-model="newFaq.answer" placeholder="Answer"></textarea>
          <button @click="addFaq" :disabled="addingFaq">Add FAQ</button>
        </div>

        <ul class="faq-list">
          <li v-for="faq in filteredFaqs" :key="faq.id">
            <div class="faq-item">
              <div>
                <div class="q">{{ faq.question }}</div>
                <div class="a">{{ faq.answer }}</div>
                <div class="meta">{{ faq.keywords }}</div>
              </div>
              <div class="controls">
                <button class="danger" @click="removeFaq(faq.id)">Delete</button>
              </div>
            </div>
          </li>
        </ul>
      </section>

      <section v-if="tab === 'documents'" class="card">
        <div class="section-head">
          <h3>Document Management</h3>
          <div class="small-meta">Total: {{ documents.length }}</div>
        </div>

        <form @submit.prevent="uploadDocument" class="upload-form grid">
          <input v-model="newDoc.title" placeholder="Title" />
          <input type="file" ref="fileInput" accept="application/pdf" />
          <button type="submit" :disabled="uploading">Upload PDF</button>
        </form>

        <ul class="doc-list">
          <li v-for="doc in filteredDocs" :key="doc.id">
            <div class="doc-item">
              <div>
                <a :href="storageUrl(doc.filename)" target="_blank" class="doc-link">{{ doc.title }}</a>
                <div class="meta">{{ doc.uploaded_at }}</div>
              </div>
              <div>
                <button class="danger" @click="removeDoc(doc.id)">Delete</button>
              </div>
            </div>
          </li>
        </ul>
      </section>

      <section v-if="tab === 'accounts'" class="card">
        <AccountsPanel />
      </section>
    </main>

    <transition name="toast">
      <div v-if="toast" class="toast">{{ toast }}</div>
    </transition>
  </div>
</template>

<script setup>
import axios from 'axios'
import { ref, onMounted, computed } from 'vue'
import AccountsPanel from './AccountsPanel.vue'

const faqs = ref([])
const documents = ref([])

const tab = ref('faqs')
const search = ref('')

const newFaq = ref({ question: '', answer: '', keywords: '' })
const addingFaq = ref(false)

const newDoc = ref({ title: '' })
const uploading = ref(false)
const fileInput = ref(null)

const toast = ref('')

function showToast(msg = '', ms = 2500) {
  toast.value = msg
  setTimeout(() => (toast.value = ''), ms)
}

function storageUrl(path) {
  if (!path) {
return '#'
}

  // files stored with public disk; path is like uploads/xxx.pdf
  return `/storage/${path}`
}

async function loadFaqs() {
  try {
    const res = await axios.get('/api/faqs')
    faqs.value = res.data
  } catch (e) {
    console.error(e)
  }
}

async function addFaq() {
  if (!newFaq.value.question.trim() || !newFaq.value.answer.trim()) {
return
}

  addingFaq.value = true

  try {
    const payload = {
      question: newFaq.value.question,
      answer: newFaq.value.answer,
      keywords: newFaq.value.keywords,
    }
    const res = await axios.post('/api/faqs', payload)
    faqs.value.unshift(res.data)
    newFaq.value = { question: '', answer: '', keywords: '' }
    showToast('FAQ added')
  } catch (e) {
    console.error(e)
  } finally {
    addingFaq.value = false
  }
}

async function removeFaq(id) {
  if (!confirm('Delete this FAQ?')) {
return
}

  try {
    await axios.delete(`/api/faqs/${id}`)
    faqs.value = faqs.value.filter(f => f.id !== id)
    showToast('FAQ deleted')
  } catch (e) {
 console.error(e) 
}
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
    const res = await axios.post('/api/documents/upload', fd, {
      headers: { 'Content-Type': 'multipart/form-data' }
    })
    documents.value.unshift(res.data)
    newDoc.value.title = ''

    if (fileInput.value) {
fileInput.value.value = null
}

    showToast('Document uploaded')
  } catch (e) {
 console.error(e) 
} finally {
 uploading.value = false 
}
}

async function removeDoc(id) {
  if (!confirm('Delete this document?')) {
return
}

  try {
    await axios.delete(`/api/documents/${id}`)
    documents.value = documents.value.filter(d => d.id !== id)
    showToast('Document deleted')
  } catch (e) {
 console.error(e) 
}
}

onMounted(() => {
  loadFaqs()
  loadDocs()
})

const filteredFaqs = computed(() => {
  const q = search.value.trim().toLowerCase()

  if (!q) {
return faqs.value
}

  return faqs.value.filter(f => (f.question+ ' ' + (f.keywords||'') + ' ' + f.answer).toLowerCase().includes(q))
})

const filteredDocs = computed(() => {
  const q = search.value.trim().toLowerCase()

  if (!q) {
return documents.value
}

  return documents.value.filter(d => (d.title || '').toLowerCase().includes(q))
})
</script>

<style scoped>
.admin-panel { max-width: 900px; margin: 20px auto; padding: 12px; }
.card { background: #fff; padding: 12px; border-radius: 8px; margin-bottom: 18px; box-shadow: 0 1px 4px rgba(0,0,0,0.06); }
.faq-form input, .faq-form textarea, .upload-form input[type="text"] { width: 100%; padding: 8px; margin-bottom: 8px; border-radius: 6px; border: 1px solid #e5e7eb }
.faq-list, .doc-list { list-style: none; padding: 0; margin: 12px 0 0 0 }
.faq-item, .doc-item { display:flex; align-items:center; justify-content:space-between; gap:12px; padding: 8px 0; border-bottom: 1px solid #f1f5f9 }
.faq-item .q { font-weight:600 }
.danger { background:#ef4444; color:#fff; border:none; padding:8px 10px; border-radius:6px }
button { background:#0b74de; color:#fff; border:none; padding:8px 12px; border-radius:6px }
@media (pointer: coarse) { button, .danger { padding:14px 16px; font-size:16px } }
</style>
