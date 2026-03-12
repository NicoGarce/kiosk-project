<template>
  <Head title="AI Assistant" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-4">
      <AiWidget />
    </div>
  </AppLayout>
</template>

<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import AiWidget from '@/components/AiWidget.vue'
import { dashboard } from '@/routes'
import type { BreadcrumbItem } from '@/types'

const breadcrumbs: BreadcrumbItem[] = [{ title: 'AI Assistant' }]
</script>
