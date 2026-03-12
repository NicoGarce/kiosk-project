<template>
  <Head title="Manage Documents" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-4">
      <DocumentsPanel />
    </div>
  </AppLayout>
</template>

<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import DocumentsPanel from '@/components/DocumentsPanel.vue'
import AppLayout from '@/layouts/AppLayout.vue'
import { dashboard } from '@/routes'
import type { BreadcrumbItem } from '@/types'

const breadcrumbs: BreadcrumbItem[] = [{ title: 'Documents' }]
</script>
