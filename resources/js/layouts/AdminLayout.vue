<template>
  <div class="admin-root">
    <aside class="sidebar">
      <div class="brand">Kiosk Admin</div>
      <slot name="sidebar" />
      <AdminAccount />
    </aside>
    <div class="main">
      <header class="topbar">
        <h1><slot name="title">Admin</slot></h1>
      </header>
      <section class="content">
        <slot />
      </section>
    </div>
  </div>
</template>

<script setup>
import AdminAccount from '@/components/AdminAccount.vue'
</script>

<style scoped>
.admin-root { display:flex; min-height:100vh; background:#f3f4f6 }
.sidebar { width:260px; background:#111827; color:#fff; padding:18px; display:flex; flex-direction:column; gap:18px }
.brand { font-weight:700; font-size:18px }
.main { flex:1; display:flex; flex-direction:column }
.topbar { background:#fff; padding:12px 18px; border-bottom:1px solid #e5e7eb }
.content { padding:18px }
</style>
