<template>
  <nav class="admin-nav">
    <ul>
      <li :class="{ active: isActive('/dashboard') }"><Link href="/dashboard">Dashboard</Link></li>
      <li :class="{ active: isActive('/admin/faqs') }"><Link href="/admin/faqs">FAQ Management</Link></li>
      <li :class="{ active: isActive('/admin/documents') }"><Link href="/admin/documents">Knowledge Management</Link></li>
      <li :class="{ active: isActive('/admin/accounts') }"><Link href="/admin/accounts">Accounts</Link></li>
      <li :class="{ active: isActive('/admin/ai') }"><Link href="/admin/ai">AI Assistant</Link></li>
      <li :class="{ active: isActive('/settings/profile') }"><Link href="/settings/profile">Account</Link></li>
    </ul>
  </nav>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'

function isActive(path) {
  try {
    return window.location.pathname === path
  } catch (e) {
    return false
  }
}
</script>

<style scoped>
.admin-nav ul { list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:8px }
.admin-nav li { padding:10px 12px; border-radius:6px; cursor:pointer }
.admin-nav li.active { background:#1f2937; font-weight:600 }
.admin-nav li:hover { background:rgba(255,255,255,0.04) }
</style>
