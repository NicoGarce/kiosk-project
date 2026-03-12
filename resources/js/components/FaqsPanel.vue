<template>
  <Card>
    <CardHeader class="flex items-center justify-between">
      <div>
        <CardTitle>FAQs</CardTitle>
        <div class="text-sm text-muted-foreground">Total: {{ faqs.length }}</div>
      </div>

      <div class="flex items-center gap-2">
        <Input v-model="search" placeholder="Search FAQs" class="w-64" />
        <Dialog v-model:open="isOpen">
          <template #default>
            <DialogTrigger as-child>
              <Button variant="default">Add FAQ</Button>
            </DialogTrigger>
            <DialogContent class="sm:max-w-lg">
              <DialogHeader>
                <DialogTitle>{{ editingId ? 'Edit FAQ' : 'Add FAQ' }}</DialogTitle>
                <DialogDescription>Create or edit a Frequently Asked Question.</DialogDescription>
              </DialogHeader>
              <div class="space-y-3">
                <Input v-model="newFaq.question" placeholder="Question" />
                <Input v-model="newFaq.keywords" placeholder="Keywords (comma separated)" />
                <textarea class="modern-textarea" v-model="newFaq.answer" placeholder="Answer"></textarea>
              </div>
              <DialogFooter class="gap-2 mt-4">
                <DialogClose as-child>
                  <Button variant="ghost" @click="closeModal">Cancel</Button>
                </DialogClose>
                <Button variant="default" @click="saveFaq" :disabled="addingFaq">{{ editingId ? 'Save' : 'Create' }}</Button>
              </DialogFooter>
            </DialogContent>
          </template>
        </Dialog>
      </div>
    </CardHeader>

    <CardContent>
      <ul class="faq-list mt-2">
        <li v-for="faq in filteredFaqs" :key="faq.id">
          <div class="faq-item flex items-start justify-between">
            <div class="max-w-[75%]">
              <div class="q font-medium">{{ faq.question }}</div>
              <div class="a text-sm text-muted-foreground mt-1">{{ faq.answer }}</div>
              <div class="meta text-xs text-muted-foreground mt-2">{{ faq.keywords }}</div>
            </div>
            <div class="controls flex items-center gap-2 ml-4">
              <Button variant="ghost" size="sm" @click="openEdit(faq)">Edit</Button>
              <Button variant="destructive" size="sm" @click="removeFaq(faq.id)">Delete</Button>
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
import {
  Dialog,
  DialogTrigger,
  DialogContent,
  DialogHeader,
  DialogFooter,
  DialogTitle,
  DialogDescription,
  DialogClose,
} from '@/components/ui/dialog'
import { Input } from '@/components/ui/input'

const faqs = ref([])
const search = ref('')
const newFaq = ref({ question: '', answer: '', keywords: '' })
const addingFaq = ref(false)
const isOpen = ref(false)
const editingId = ref(null)

function resetNew() {
  newFaq.value = { question: '', answer: '', keywords: '' }
  editingId.value = null
}

function closeModal() {
  isOpen.value = false
  resetNew()
}

function openEdit(faq) {
  newFaq.value = { question: faq.question, answer: faq.answer, keywords: faq.keywords }
  editingId.value = faq.id
  isOpen.value = true
}

async function saveFaq() {
  if (!newFaq.value.question.trim() || !newFaq.value.answer.trim()) {
return
}

  addingFaq.value = true

  try {
    if (editingId.value) {
      const res = await axios.put(`/api/faqs/${editingId.value}`, newFaq.value)
      const idx = faqs.value.findIndex(f => f.id === editingId.value)

      if (idx !== -1) {
faqs.value.splice(idx, 1, res.data)
}
    } else {
      const res = await axios.post('/api/faqs', newFaq.value)
      faqs.value.unshift(res.data)
    }

    closeModal()
  } catch (e) {
 console.error(e) 
} finally {
 addingFaq.value = false 
}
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
  } catch (e) {
 console.error(e) 
}
}

const filteredFaqs = computed(() => {
  const q = search.value.trim().toLowerCase()

  if (!q) {
return faqs.value
}

  return faqs.value.filter(f => (f.question + ' ' + (f.keywords||'') + ' ' + f.answer).toLowerCase().includes(q))
})

onMounted(loadFaqs)
</script>

<style scoped>
.card { padding:12px; border-radius:10px; margin-bottom:18px; box-shadow:0 6px 18px rgba(13, 16, 23, 0.06) }
.modern-input { width:100%; padding:10px 12px; margin-bottom:8px; border-radius:10px; border:1px solid rgba(15,23,42,0.06); background:var(--card-bg, transparent); color:inherit; box-shadow:inset 0 -1px 0 rgba(15,23,42,0.02) }
.modern-input::placeholder { color: #9ca3af }
.modern-textarea { width:100%; min-height:96px; padding:10px 12px; margin-bottom:8px; border-radius:10px; border:1px solid rgba(15,23,42,0.06); background:var(--card-bg, transparent); color:inherit; resize:vertical }
.faq-list { list-style:none; padding:0; margin:12px 0 0 0 }
.faq-item { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:12px 0; border-bottom:1px solid rgba(15,23,42,0.04) }
.danger { background:#ef4444; color:#fff; border:none; padding:8px 10px; border-radius:8px }
.btn-primary { background:linear-gradient(90deg,#0ea5e9,#0369a1); color:#fff; border:none; padding:8px 14px; border-radius:8px; box-shadow:0 6px 12px rgba(3, 105, 161, 0.08) }
.btn-ghost { background:transparent; color:inherit; border:1px solid rgba(15,23,42,0.06); padding:8px 12px; border-radius:8px }
</style>
