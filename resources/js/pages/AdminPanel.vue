<template>
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-4">
      <AdminPanel />
    </div>
  </AppLayout>
</template>

<script setup lang="ts">
import AdminPanel from '@/components/AdminPanel.vue'
import AppLayout from '@/layouts/AppLayout.vue'
import type { BreadcrumbItem } from '@/types'

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Admin' },
]
</script>
