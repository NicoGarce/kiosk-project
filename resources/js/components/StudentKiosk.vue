<template>
  <div class="kiosk-container">
    <header class="kiosk-header">
      <img src="/Logo2025.png" alt="UPHSL" class="kiosk-logo" />
      <div class="kiosk-title">University of Perpetual Help System Laguna — Kiosk</div>
      <div class="speech-indicators" role="status" aria-live="polite">
        <button class="speech-indicator" :class="{ available: ttsSupported }" @click="showSpeechDiagnostics" title="Text-to-speech status">TTS: <span v-if="ttsSupported">OK</span><span v-else>—</span></button>
      </div>
    </header>

    <main class="kiosk-main" :class="{ 'kiosk-active': !showScreensaver }" :aria-hidden="showScreensaver">
      <section class="kiosk-hero" v-if="messages.length === 0">
        <div class="hero-inner">
          <img src="/Logo2025.png" alt="UPHSL" class="hero-logo" />
          <h1 class="hero-title">Welcome to the UPHSL Information Kiosk</h1>
          <p class="hero-sub">Ask a question or find documents — start by typing below.</p>
        </div>
      </section>
      <div class="chat" ref="chatRef">
        <div v-for="(m, i) in messages" :key="i" :class="['message', m.role]">
          <div class="bubble">
            <div class="role">{{ m.role === 'user' ? 'You' : 'Assistant' }}</div>
            <div class="text">{{ m.text }}</div>
            <button v-if="m.role === 'ai' && ttsSupported" class="play-msg" @click="speak(m.text)" aria-label="Play message">▶</button>
          </div>
        </div>
      </div>

      <div class="composer">
        <textarea
          ref="textareaRef"
          v-model="question"
          class="question-input"
          :disabled="showScreensaver"
          placeholder="Type your question here..."
          rows="3"
          @keydown.enter.exact.prevent="submit"
          @focus="onTextareaFocus"
          @blur="onTextareaBlur"
        ></textarea>

        <!-- STT removed temporarily -->

        <button
          class="tts-btn"
          :class="{ enabled: ttsEnabled }"
          :disabled="showScreensaver || !ttsSupported"
          @click="toggleTts"
          :aria-pressed="ttsEnabled"
          title="Toggle text-to-speech for assistant responses"
        >
          <svg v-if="!ttsEnabled" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M15 9V5a3 3 0 0 0-3-3H9a3 3 0 0 0-3 3v14l4-2h2a3 3 0 0 0 3-3v-3" stroke-linecap="round" stroke-linejoin="round"/></svg>
          <svg v-else xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M15 9V5a3 3 0 0 0-3-3H9a3 3 0 0 0-3 3v14l4-2h2a3 3 0 0 0 3-3v-3" stroke-linecap="round" stroke-linejoin="round"/><path d="M19 8v8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>

        <button
          class="ask-btn"
          :disabled="showScreensaver || loading || !question.trim()"
          @click="submit"
          :aria-label="loading ? 'Thinking' : 'Send'">
          <svg v-if="!loading" class="send-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <path d="M22 2L11 13" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M22 2l-7 20-4-9-9-4 20-7z" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <svg v-else class="loading-spinner" viewBox="0 0 50 50" aria-hidden="true">
            <circle cx="25" cy="25" r="20" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-dasharray="31.4 31.4"></circle>
          </svg>
        </button>
      </div>
      <!-- virtual keyboard shown when composer is focused -->
      <div v-if="showKeyboard && !showScreensaver" ref="vkRef">
        <VirtualKeyboard @input="handleVKInput" @backspace="handleVKBackspace" @enter="handleVKEnter" />
      </div>
    </main>

    <!-- Screensaver overlay: uses public/FACADE.jpg as featured image -->
    <div
      v-show="true"
      :class="['screensaver', { 'screensaver--visible': showScreensaver }]"
      @click="enterKiosk"
      @mousemove.stop="onPointerMove"
      @keydown.enter.prevent="enterKiosk"
      @keydown.space.prevent="enterKiosk"
      role="button"
      tabindex="0"
    >
      <div class="screensaver-inner">
        <div class="screensaver-right full-center">
          <div class="screensaver-text">
            <h2 class="screensaver-title">Welcome to the UPHSL Information Kiosk</h2>
            <p class="screensaver-sub">Tap or press any key to begin.</p>
            <div class="screensaver-hint">Try asking things like "how to enroll" or "library hours"</div>
            <div class="actions-row">
              <button
                type="button"
                class="screensaver-button"
                aria-label="Enter kiosk"
                @click.stop.prevent="enterKiosk"
                @touchstart.stop.prevent="enterKiosk"
              >
                Enter Kiosk
              </button>
            </div>
          </div>
        </div>
      </div>

      <div class="screensaver-decor">
        <svg class="svg-decor decor-1" viewBox="0 0 600 200" preserveAspectRatio="none" aria-hidden="true">
          <polygon points="0,0 600,0 600,200" fill="url(#g1)" opacity="0.12"></polygon>
          <defs>
            <linearGradient id="g1" x1="0" x2="1">
              <stop offset="0%" stop-color="#1c4da1" />
              <stop offset="60%" stop-color="#eaf3ff" />
              <stop offset="100%" stop-color="#ffc63e" />
            </linearGradient>
          </defs>
        </svg>
        <div class="decor circle c-1" aria-hidden="true"></div>
      </div>
    </div>
    
    <!-- transient toast for session cleared -->
    <div v-if="toastVisible" class="kiosk-toast" role="status" aria-live="polite">{{ toastMessage }}</div>
  </div>
</template>

<script setup>
import axios from 'axios'
import { ref, nextTick, onMounted, onUnmounted, watch } from 'vue'
import VirtualKeyboard from './VirtualKeyboard.vue'

const question = ref('')
const messages = ref([])
const loading = ref(false)
const chatRef = ref(null)
const textareaRef = ref(null)
const vkRef = ref(null)
const showScreensaver = ref(true)
const showKeyboard = ref(false)
let idleTimer = null
let clearTimer = null
const CLEAR_GRACE = 7000 // milliseconds before clearing session after overlay appears
const toastMessage = ref('')
const toastVisible = ref(false)
const IDLE_TIMEOUT = 30000 // 30s
const decorRef = ref(null)

// TTS state
const ttsEnabled = ref(false)
const ttsSupported = ref(false)


function pushMessage(role, text) {
  messages.value.push({ role, text })
  nextTick(() => {
    const el = chatRef.value

    if (el) {
el.scrollTop = el.scrollHeight
}
    // auto-speak assistant messages when enabled
    if (role === 'ai' && ttsEnabled.value && ttsSupported.value) {
      speak(text)
    }
  })
}

async function submit() {
  const q = question.value.trim()

  if (!q) {
return
}

  pushMessage('user', q)
  question.value = ''
  loading.value = true

  try {
    const resp = await axios.post('/api/ask-ai', { question: q })
    const answer = resp?.data?.answer ?? 'No answer.'
    pushMessage('ai', answer)
  } catch (err) {
    pushMessage('ai', 'Sorry, something went wrong.')
  } finally {
    loading.value = false
  }
}

function focusInput() {
  nextTick(() => {
    if (textareaRef.value) {
textareaRef.value.focus()
}
  })
}

function onTextareaBlur() {
  // small delay to allow virtual keyboard button clicks to register
  setTimeout(() => {
    try {
      const vk = vkRef.value

      // if focus moved into the virtual keyboard, keep it open
      if (vk && vk.contains && vk.contains(document.activeElement)) {
return
}
    } catch (e) {
      // ignore
    }

    showKeyboard.value = false
  }, 150)
}

function ensureComposerVisible() {
  nextTick(() => {
    try {
      const ta = textareaRef.value

      if (ta && ta.scrollIntoView) {
        // center/end ensures textarea is visible above the on-screen keyboard
        ta.scrollIntoView({ behavior: 'smooth', block: 'end' })
      }

      // on some mobile browsers, scrolling the body to bottom helps
      setTimeout(() => {
        try {
 window.scrollTo({ top: document.body.scrollHeight, behavior: 'smooth' }) 
} catch (e) {}
      }, 160)
    } catch (e) {
      // ignore
    }
  })
}

function onTextareaFocus() {
  showKeyboard.value = true
  // ensure composer and keyboard are visible after keyboard animation / OS keyboard open
  setTimeout(() => ensureComposerVisible(), 120)
}

function insertAtCursor(text) {
  const ta = textareaRef.value

  if (!ta) {
    question.value += text

    return
  }

  const start = ta.selectionStart || 0
  const end = ta.selectionEnd || 0
  const before = question.value.slice(0, start)
  const after = question.value.slice(end)
  question.value = before + text + after
  nextTick(() => {
    const pos = start + text.length
    ta.setSelectionRange(pos, pos)
    ta.focus()
  })
}

function handleVKInput(ch) {
  insertAtCursor(ch)
}

function handleVKBackspace() {
  const ta = textareaRef.value

  if (!ta) {
    question.value = question.value.slice(0, -1)

    return
  }

  const start = ta.selectionStart || 0
  const end = ta.selectionEnd || 0

  if (start === end && start > 0) {
    question.value = question.value.slice(0, start - 1) + question.value.slice(end)
    nextTick(() => ta.setSelectionRange(start - 1, start - 1))
  } else if (start !== end) {
    question.value = question.value.slice(0, start) + question.value.slice(end)
    nextTick(() => ta.setSelectionRange(start, start))
  }

  nextTick(() => ta.focus())
}

function handleVKEnter() {
  submit()
}

function enterKiosk() {
  // If the user returns before the clear grace period, cancel the pending clear
  if (typeof clearTimer !== 'undefined' && clearTimer) {
    clearTimeout(clearTimer)
    clearTimer = null
    // hide any pending toast
    toastVisible.value = false
  }

  showScreensaver.value = false
  updateBodyInert(false)
  nextTick(() => {
    if (textareaRef.value) {
textareaRef.value.focus()
}
  })
  resetIdleTimer()
}

function showScreensaverNow() {
  showScreensaver.value = true
  updateBodyInert(true)

  // schedule clearing after a short grace period so accidental triggers don't lose session immediately
  if (clearTimer) {
    clearTimeout(clearTimer)
    clearTimer = null
  }

  // only schedule a clear if there is something to clear
  if (messages.value && messages.value.length > 0) {
    clearTimer = setTimeout(() => {
      messages.value = []
      question.value = ''
      loading.value = false
      showTransientToast('Session cleared')
      clearTimer = null
    }, CLEAR_GRACE)
  }
}

function resetIdleTimer() {
  if (idleTimer) {
clearTimeout(idleTimer)
}

  idleTimer = setTimeout(() => {
    showScreensaverNow()
  }, IDLE_TIMEOUT)
}

function activityHandler() {
  // don't override when screensaver is visible
  if (showScreensaver.value) {
return
}

  resetIdleTimer()
}

function onPointerMove(e) {
  // small parallax on screensaver elements
  try {
    const el = e.currentTarget
    const rect = el.getBoundingClientRect()
    const cx = rect.left + rect.width / 2
    const cy = rect.top + rect.height / 2
    const dx = (e.clientX - cx) / rect.width
    const dy = (e.clientY - cy) / rect.height
    el.style.setProperty('--mx', (dx * 10).toFixed(2) + 'px')
    el.style.setProperty('--my', (dy * 8).toFixed(2) + 'px')
    // subtle rotate
    el.style.setProperty('--r', (dx * 2).toFixed(2) + 'deg')
  } catch (err) {
    // ignore
  }
}

onMounted(() => {
  // start idle timer
  resetIdleTimer()
  updateBodyInert(showScreensaver.value)
  // detect TTS availability (guard for SSR)
  try {
    ttsSupported.value = typeof window !== 'undefined' && 'speechSynthesis' in window
  } catch (e) {}
  // listen for user activity to reset timer
  window.addEventListener('mousemove', activityHandler)
  window.addEventListener('keydown', activityHandler)
  window.addEventListener('touchstart', activityHandler)
  window.addEventListener('click', activityHandler)
  // keep composer visible when virtual keyboard appears
  watch(showKeyboard, (v) => {
    if (v) {
      setTimeout(() => ensureComposerVisible(), 140)
    }
  })
})

onUnmounted(() => {
  if (idleTimer) {
clearTimeout(idleTimer)
}

  if (clearTimer) {
clearTimeout(clearTimer)
}

  window.removeEventListener('mousemove', activityHandler)
  window.removeEventListener('keydown', activityHandler)
  window.removeEventListener('touchstart', activityHandler)
  window.removeEventListener('click', activityHandler)
  updateBodyInert(false)
})

function updateBodyInert(enable) {
  try {
    document.body.style.overflow = enable ? 'hidden' : ''
  } catch (e) {
    // ignore in non-browser environments
  }
}

// (Speech-to-text temporarily removed)

function toggleTts() {
  if (!ttsSupported.value) return
  ttsEnabled.value = !ttsEnabled.value
  showTransientToast(ttsEnabled.value ? 'TTS enabled' : 'TTS disabled')
}

function speak(text) {
  try {
    if (!ttsSupported.value) return
    const synth = window.speechSynthesis
    if (!synth) return
    // cancel any ongoing speech
    if (synth.speaking) synth.cancel()
    const u = new SpeechSynthesisUtterance(text)
    u.lang = 'en-US'
    u.rate = 1
    u.pitch = 1
    // pick a default voice if available
    const voices = synth.getVoices()
    if (voices && voices.length) {
      // prefer English female voice when available
      u.voice = voices.find(v => /en|english/i.test(v.lang) && /female/i.test(v.name)) || voices[0]
    }
    synth.speak(u)
  } catch (e) {
    console.warn('TTS failed', e)
  }
}

function showSpeechDiagnostics() {
  const tts = ttsSupported.value ? 'available' : 'unavailable'
  showTransientToast(`TTS: ${tts}`, 4000)
}

function showTransientToast(msg, ms = 3000) {
  toastMessage.value = msg
  toastVisible.value = true
  setTimeout(() => {
    toastVisible.value = false
  }, ms)
}
</script>

<style scoped>
.kiosk-container {
  display: flex;
  flex-direction: column;
  height: 100vh;
  background: var(--background);
  font-family: var(--font-body, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial);
  color: var(--foreground, #0f172a);
}
  .kiosk-header {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 18px 20px;
  background: #1c4da1; /* perpetual blue */
  color: #ffffff;
  font-family: var(--font-head, 'Barlow Semi Condensed');
}
.kiosk-hero {
  padding: 28px 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(180deg, rgba(28,77,161,0.06), transparent);
}
.hero-inner {
  text-align: center;
  max-width: 760px;
  width: 100%;
  animation: fadeInUp 600ms ease both;
}
.hero-logo { width:64px; height:64px; object-fit:contain; margin:0 auto 12px; border-radius:12px; animation: pop 700ms ease both; }
.hero-title { font-family: var(--font-head); font-size:28px; margin:0 0 6px; color:var(--primary, #1c4da1); }
.hero-sub { margin:0 0 12px; color:var(--muted,#475569); }
.hero-start { display:none }

.screensaver {
  position:fixed;
  inset:0;
  display:flex;
  align-items:center;
  justify-content:center;
    /* Use the facade photo as the base, render the brand gradient in ::before so
      we can tune its opacity independently and always keep the image available */
    background-image: url('/FACADE.jpg');
    background-size: cover;
    background-position: center center;
    background-repeat: no-repeat;
  color: var(--foreground, #ffffff);
  z-index:10000;
  cursor:pointer;
}

/* darken the background image so text reads above it */
.screensaver::before {
  /* Brand gradient overlay placed above the photo. Adjust the alpha to tune
     how much of the facade shows through. Increase alpha to emphasize the
     brand gradient (0.9), decrease to reveal more of the photo. */
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, rgba(28,77,161,0.88), rgba(42,105,217,0.78) 45%, rgba(255,198,62,0.80));
  pointer-events: none;
  z-index: 1;
}
.screensaver-inner { max-width:1200px; width:100%; display:flex; gap:28px; align-items:center; padding:28px; color:var(--foreground,#ffffff); position:relative; z-index:2 }
.screensaver-media { display:none }
.screensaver-media-overlay { display:none }
.screensaver-image { display:none }
.screensaver-text { width:100%; display:flex; flex-direction:column; gap:12px; align-items:center; text-align:center; animation: slideUp 700ms cubic-bezier(.2,.9,.2,1) both; transform: none }
.screensaver-text { background: rgba(2,10,28,0.28); padding: 18px; border-radius: 14px; box-shadow: 0 18px 40px rgba(2,10,28,0.5); border: 1px solid rgba(255,255,255,0.04) }
.screensaver-left { display:none }
.screensaver-right { width:100%; display:flex; align-items:center; justify-content:center }
.full-center { justify-content:center; align-items:center }
.card { position:relative; width:100%; max-width:520px }
.glass-features { display:none }
.feature { display:none }
.feature-icon { display:none }
.feature-label { display:none }
.image-shadow { position:absolute; inset:auto 8px 8px 8px; height:10px; border-radius:8px; box-shadow: 0 20px 40px rgba(0,0,0,0.5); pointer-events:none }
.screensaver-title { margin:0; font-size:38px; color: #fff; text-shadow: 0 16px 48px rgba(2,10,28,0.86); letter-spacing:0.2px }
.screensaver-sub { margin:0; color: rgba(255,255,255,0.98); font-weight:700 }
.screensaver-hint { margin-top:6px; color: rgba(255,255,255,0.92); font-size:14px }
.screensaver-button { margin-top:12px; background: linear-gradient(90deg,#ffd35a,#ffc63e); color:#07203a; padding:16px 28px; border-radius:18px; font-weight:800; border:none; cursor:pointer; font-size:20px; box-shadow:0 22px 54px rgba(28,77,161,0.24); touch-action:manipulation; -webkit-tap-highlight-color: transparent; min-width:200px; max-width:84%; display:inline-flex; align-items:center; justify-content:center; transition: transform 120ms ease, box-shadow 120ms ease; }
.screensaver-button:active { transform: translateY(2px) scale(0.995); box-shadow:0 12px 30px rgba(28,77,161,0.18); }
.ghost { display:none }

/* Responsive: stack on small screens, make image full-bleed background */
@media (max-width: 768px) {
  .screensaver-inner { flex-direction:column; gap:18px; padding:18px }
  .screensaver-media { width:100%; height:60vh; border-radius:8px }
  .screensaver-image { height:100%; border-radius:8px }
  .screensaver-text { position: relative; left:auto; right:auto; top:auto; transform:none; width:100%; padding:12px 18px; align-items:center; text-align:center }
  .screensaver-title { font-size:26px }
  .screensaver-sub { font-size:15px }
  .screensaver-button { width:60%; max-width:320px }
}

/* Portrait / vertical specific layout: message first, image below, animated diagonals */
@media (orientation: portrait) {
  .screensaver-inner { flex-direction: column-reverse; align-items: stretch }
  .screensaver-media { order: 2; width:100%; height:48vh }
  .screensaver-text { order: 1; padding:18px; background:transparent }
  .screensaver-title { font-size:28px }
  .screensaver-sub { font-size:15px }
  .screensaver-decor { position: absolute; inset:0; pointer-events:none; z-index:9998 }
    .decor { position:absolute; opacity:0.18; backdrop-filter: blur(0); }
  .diag { width:160%; height:140px; left:-30%; top:8%; transform: rotate(-12deg); background:linear-gradient(90deg, rgba(28,77,161,0.22), rgba(255,198,62,0.18)); box-shadow:0 8px 24px rgba(0,0,0,0.18) }
  .diag-2 { left:-10%; top:36%; transform: rotate(-8deg); opacity:0.14; background:linear-gradient(90deg, rgba(255,198,62,0.16), rgba(28,77,161,0.12)) }
  .circle { width:120px; height:120px; border-radius:999px; right:8%; bottom:6%; background: radial-gradient(circle at 30% 30%, rgba(255,198,62,0.24), rgba(28,77,161,0.12)); opacity:0.18 }
  .diag, .circle { animation: floaty 8s ease-in-out infinite }
}

@keyframes kenburns {
  0% { transform: scale(1) translateX(-4%); }
  100% { transform: scale(1.08) translateX(4%); }
}

@keyframes slideUp {
  from { opacity:0; transform: translateY(12px) }
  to { opacity:1; transform: translateY(0) }
}

@keyframes floaty {
  0% { transform: translateY(0) }
  50% { transform: translateY(-4px) }
  100% { transform: translateY(0) }
}

.chat { /* keep chat visually distinct */ }
.bubble { animation: pop 280ms cubic-bezier(.2,.9,.2,1) both; }

@keyframes fadeInUp {
  from { opacity:0; transform:translateY(10px); }
  to { opacity:1; transform:translateY(0); }
}
@keyframes pop {
  0% { opacity:0; transform:scale(.96) translateY(6px); }
  60% { opacity:1; transform:scale(1.02) translateY(-2px); }
  100% { transform:scale(1) translateY(0); }
}

/* screensaver animations and moving decor */
.screensaver {
  transition: opacity 420ms cubic-bezier(.2,.9,.2,1), transform 520ms cubic-bezier(.2,.9,.2,1);
  opacity: 0;
  transform: scale(1.02) translateY(6px);
  pointer-events: none;
}
.screensaver--visible { opacity: 1; transform: scale(1) translateY(0); pointer-events: auto; animation: screensaverPop 520ms cubic-bezier(.2,.9,.2,1) both }

.kiosk-main { transition: opacity 420ms ease, transform 520ms cubic-bezier(.2,.9,.2,1); opacity: 0; transform: translateY(6px); }
.kiosk-active { opacity: 1; transform: none }

/* chat reveal when kiosk becomes active */
.kiosk-active .chat { animation: chatFadeIn 560ms cubic-bezier(.2,.9,.2,1) both; }
@keyframes chatFadeIn { from { opacity: 0; transform: translateY(8px) } to { opacity: 1; transform: translateY(0) } }

/* subtle pop-in when screensaver appears again */
@keyframes screensaverPop {
  0% { opacity: 0; transform: scale(0.98) translateY(6px); }
  60% { opacity: 1; transform: scale(1.01) translateY(-2px); }
  100% { opacity: 1; transform: scale(1) translateY(0); }
}

/* decorative shapes removed per user request */
.screensaver-decor { position: absolute; inset: 0; pointer-events: none; z-index: 1 }

@media (prefers-reduced-motion: reduce) {
  .hero-inner, .bubble, .hero-logo { animation: none !important; }
}
.kiosk-logo { height: 36px; width: 36px; object-fit: contain; border-radius: 6px; }
.kiosk-title { font-size: 18px; font-weight: 700; }
.kiosk-main {
  flex: 1;
  display: flex;
  flex-direction: column;
  padding: 12px;
  /* lighter, friendlier background for chat area */
  background: linear-gradient(180deg, #fbfdff 0%, #f6f9ff 40%, #ffffff 100%);
  color: #07203a;
}
.chat {
  flex: 1;
  overflow-y: auto;
  min-height: 0; /* allow flex children to shrink properly */
  padding: 8px;
  display: flex;
  flex-direction: column;
  gap: 10px;
}
.message { display: flex; }
.message.user { justify-content: flex-end; }
.message.ai { justify-content: flex-start; }
.bubble {
  max-width: 85%;
  padding: 12px;
  border-radius: 12px;
  background: #ffffff;
  color: #07203a;
  box-shadow: 0 8px 18px rgba(2,10,28,0.06);
  border: 1px solid rgba(2,10,28,0.04);
}
.message.ai .bubble { background: #eef6ff; color: #07203a; }
.message.user .bubble { background: #fff4d6; color: #091425; border: 1px solid rgba(0,0,0,0.04) }
.role { font-size: 11px; color: #666; margin-bottom: 6px; }
.text { font-size: 16px; white-space: pre-wrap; }
.composer {
  display: flex;
  gap: 8px;
  padding: 8px 0;
  position: sticky;
  bottom: 0;
  z-index: 11000;
  backdrop-filter: blur(6px);
  background: linear-gradient(180deg, rgba(255,255,255,0.0), rgba(255,255,255,0.6));
}
.question-input {
  flex: 1;
  font-size: 18px;
  padding: 12px;
  border-radius: 12px;
  border: 1px solid rgba(2,10,28,0.06);
  background: #ffffff;
  resize: none;
  color: #07203a;
  box-shadow: inset 0 1px 2px rgba(2,10,28,0.04);
  padding: 14px;
}
.question-input::placeholder { color: rgba(7,32,58,0.44) }
.question-input:focus { outline: none; box-shadow: 0 8px 28px rgba(28,77,161,0.12); border-color: #1c4da1 }
.question-input[disabled] { background: rgba(255,255,255,0.7); color: rgba(7,32,58,0.5) }
.ask-btn {
  background: linear-gradient(180deg,#1c4da1,#1550a8);
  color: #ffffff;
  border: none;
  width: 56px;
  height: 56px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  border-radius: 14px;
  padding: 0;
  cursor: pointer;
  box-shadow: 0 10px 30px rgba(28,77,161,0.14);
}
.ask-btn:disabled { opacity: 0.6; cursor: default }
.send-icon { width: 20px; height: 20px; color: #ffffff; transform: rotate(18deg); }
.loading-spinner { width: 20px; height: 20px; color: #ffffff; animation: spin 900ms linear infinite }

@keyframes spin { to { transform: rotate(360deg) } }

/* Dark mode fallback for environments that set dark theme on <html> */
@media (prefers-color-scheme: dark) {
  .kiosk-container { background: #0b1220; color: #e6eef8; }
  .bubble { background: #0f172a; color: #e6eef8; box-shadow: none; }
  .message.user .bubble { background: #1e293b; color: #e6eef8; }
  .kiosk-header { background: #0757a3; }
  .question-input { background: rgba(255,255,255,0.03); border-color: rgba(255,255,255,0.06); color: inherit }
}

@media (hover: none) {
  .question-input, .ask-btn { touch-action: manipulation; }
}

.kiosk-toast {
  position: fixed;
  bottom: 28px;
  left: 50%;
  transform: translateX(-50%);
  background: rgba(2,10,28,0.9);
  color: #fff;
  padding: 10px 16px;
  border-radius: 10px;
  z-index: 12000;
  box-shadow: 0 12px 40px rgba(2,10,28,0.4);
  font-weight: 700;
  opacity: 0.98;
}

.mic-btn, .tts-btn {
}
.mic-btn.recording { background: rgba(255, 100, 100, 0.12); border-color: rgba(255,80,80,0.18) }
.tts-btn {
  background: transparent;
  border: 1px solid rgba(2,10,28,0.06);
  width: 48px;
  height: 48px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  border-radius: 10px;
  cursor: pointer;
}
.tts-btn.enabled { background: rgba(100, 200, 255, 0.06); border-color: rgba(28,77,161,0.12) }
.play-msg { margin-left:8px; background:transparent; border:none; color:var(--primary,#1c4da1); font-weight:800; cursor:pointer }
.speech-indicators { margin-left: 12px; display:flex; gap:6px; align-items:center }
.speech-indicator { background: transparent; border: none; color: #fff; font-weight:700; padding:6px 8px; border-radius:8px; cursor:pointer }
.speech-indicator.available { color: #cdeffd; }
</style>
