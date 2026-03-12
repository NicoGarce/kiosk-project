<template>
    <Head title="Analytics" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-4">
            <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl">
                <div class="grid gap-4 md:grid-cols-3">
                    <div class="rounded-xl border border-sidebar-border/70 bg-white/50 p-4 dark:bg-gray-900">
                        <div class="text-sm text-muted-foreground">Active Users</div>
                        <div class="mt-2 text-2xl font-semibold">1,234</div>
                        <div class="text-xs text-muted-foreground mt-1">+4.2% since last week</div>
                    </div>
                    <div class="rounded-xl border border-sidebar-border/70 bg-white/50 p-4 dark:bg-gray-900">
                        <div class="text-sm text-muted-foreground">Documents</div>
                        <div class="mt-2 text-2xl font-semibold">452</div>
                        <div class="text-xs text-muted-foreground mt-1">+1.1% since last month</div>
                    </div>
                    <div class="rounded-xl border border-sidebar-border/70 bg-white/50 p-4 dark:bg-gray-900">
                        <div class="text-sm text-muted-foreground">FAQ Searches</div>
                        <div class="mt-2 text-2xl font-semibold">8,901</div>
                        <div class="text-xs text-muted-foreground mt-1">-0.6% since yesterday</div>
                    </div>
                </div>

                <div class="grid md:grid-cols-3 gap-4 mt-4">
                    <div class="md:col-span-2">
                        <div class="rounded-xl border border-sidebar-border/70 p-4 bg-white/50 dark:bg-gray-900">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-medium">Usage Over Time</h3>
                                <div class="text-sm text-muted-foreground">Last 30 days</div>
                            </div>
                            <div class="mt-4 aspect-[16/6] w-full overflow-hidden rounded-md">
                                <PlaceholderPattern :visible="false" />
                            </div>
                        </div>
                    </div>
                    <aside>
                        <div class="rounded-xl border border-sidebar-border/70 p-4 bg-white/50 dark:bg-gray-900">
                            <h4 class="text-sm font-medium">Recent Activity</h4>
                            <ul class="mt-3 space-y-2 text-sm text-muted-foreground">
                                <li>Admin uploaded "Student Handbook.pdf"</li>
                                <li>FAQ "How to register" was edited</li>
                                <li>User john.doe started a kiosk session</li>
                                <li>AI request "lost badge" completed</li>
                            </ul>
                        </div>
                    </aside>
                </div>

                <div class="relative min-h-[30vh] flex-1 rounded-xl border border-sidebar-border/70 md:min-h-min dark:border-sidebar-border mt-4">
                    <PlaceholderPattern :visible="false" />
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import PlaceholderPattern from '@/components/PlaceholderPattern.vue'
import AppLayout from '@/layouts/AppLayout.vue'
import { dashboard } from '@/routes'
import type { BreadcrumbItem } from '@/types'

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Analytics',
    },
]
</script>

<style scoped>
.grid { display:flex; gap:12px; margin-top:12px }
.box { background:#fff; padding:12px; border-radius:8px; box-shadow:0 1px 4px rgba(0,0,0,0.06) }
</style>
