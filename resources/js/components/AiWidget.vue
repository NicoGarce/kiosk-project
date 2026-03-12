<template>
  <Card class="flex flex-col">
    <CardHeader>
      <CardTitle>AI Assistant</CardTitle>
      <div class="text-sm text-muted-foreground">Ask a question — it searches FAQs first, then uses AI.</div>
    </CardHeader>

    <div class="flex-1 overflow-y-auto p-4 chat-area" ref="chatArea">
      <div v-for="(m, idx) in messages" :key="idx" class="chat-message" :class="m.role">
        <div class="bubble">{{ m.text }}</div>
      </div>
      <div v-if="loading" class="chat-message bot"><div class="bubble">Thinking…</div></div>
    </div>

    <div class="p-4">
      <Input v-model="question" placeholder="Type a message..." aria-label="Chat input" />
      <div class="flex items-center gap-2 mt-2">
        <Button variant="default" :disabled="loading || !question.trim()" @click="sendMessage">Send</Button>
        <Button variant="ghost" @click="clear">Clear</Button>
      </div>
    </div>
  </Card>
</template>

<script setup>
import axios from 'axios'
import { ref, nextTick } from 'vue'
import { Button } from '@/components/ui/button'
import { Card, CardHeader, CardTitle } from '@/components/ui/card'
import { Input } from '@/components/ui/input'

const question = ref('')
const messages = ref([])
const loading = ref(false)
const chatArea = ref(null)

async function sendMessage() {
  if (!question.value.trim()) {
return
}

  const text = question.value.trim()
  messages.value.push({ role: 'user', text })
  question.value = ''
  loading.value = true
  scrollToBottom()

  try {
    const res = await axios.post('/api/ask-ai', { question: text })
    const answer = res.data.answer ?? JSON.stringify(res.data)
    messages.value.push({ role: 'bot', text: answer })
  } catch (e) {
    console.error(e)
    messages.value.push({ role: 'bot', text: 'Error fetching answer' })
  } finally {
    loading.value = false
    await nextTick()
    scrollToBottom()
  }
}

function clear() {
  question.value = ''
  messages.value = []
}

function scrollToBottom() {
  if (!chatArea.value) {
return
}

  setTimeout(() => {
    try {
 chatArea.value.scrollTop = chatArea.value.scrollHeight 
} catch (e) {}
  }, 50)
}
</script>

<style scoped>
.modern-input { width:100%; padding:10px 12px; margin-bottom:8px; border-radius:10px; border:1px solid rgba(15,23,42,0.06); background:var(--card-bg, transparent); color:inherit }
.modern-input::placeholder { color: #9ca3af }
.ai-widget .answer { margin-top:12px; background:var(--muted-bg,#f8fafc); padding:12px; border-radius:8px }
.btn-primary { background:linear-gradient(90deg,#0ea5e9,#0369a1); color:#fff; border:none; padding:8px 14px; border-radius:8px }
.btn-ghost { background:transparent; color:inherit; border:1px solid rgba(15,23,42,0.06); padding:8px 12px; border-radius:8px }
.ai-form { display:flex; flex-direction:column }
</style>
