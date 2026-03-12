<template>
  <Head title="Manage FAQs" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-4">
      <FaqsPanel />
    </div>
  </AppLayout>
</template>

<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import FaqsPanel from '@/components/FaqsPanel.vue'
import AppLayout from '@/layouts/AppLayout.vue'
import { dashboard } from '@/routes'
import type { BreadcrumbItem } from '@/types'

const breadcrumbs: BreadcrumbItem[] = [{ title: 'FAQs' }]
</script>
