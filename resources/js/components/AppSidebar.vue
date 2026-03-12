<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3'
import { LayoutGrid, FileText, File, Cpu, User } from 'lucide-vue-next';
import { computed } from 'vue'
import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard, admin } from '@/routes';
import type { NavItem } from '@/types';

const page = usePage()
const currentUser = computed(() => page.props.auth?.user)

const mainNavItems = computed<NavItem[]>(() => {
    const items: NavItem[] = [
        {
            title: 'Dashboard',
            href: dashboard(),
            icon: LayoutGrid,
        },
        {
            title: 'FAQ Management',
            href: '/admin/faqs',
            icon: FileText,
        },
        {
            title: 'Knowledge Management',
            href: '/admin/documents',
            icon: File,
        },
        {
            title: 'Accounts',
            href: '/admin/accounts',
            icon: User,
        },
    ]

    if (currentUser.value && currentUser.value.is_admin) {
        items.push({ title: 'API Settings', href: '/admin/settings', icon: Cpu })
    }

    items.push({ title: 'AI Assistant', href: '/admin/ai', icon: Cpu })

    return items
})

// footer nav removed per user request (keep only account widget)
// const page = usePage()  -- already defined above
const isAdminRoute = computed(() => {
    const inertiaUrl = (page.url || '')

    try {
        const path = inertiaUrl || (typeof window !== 'undefined' ? window.location.pathname : '')

        return path.startsWith('/admin') || path.startsWith('/dashboard') || path.startsWith('/settings')
    } catch (e) {
        return false
    }
})
const sidebarTitle = computed(() => (isAdminRoute.value ? 'UPHSL KIOSK ADMIN' : (import.meta.env.VITE_APP_NAME || 'University of Perpetual Help System Laguna')))
const useSvg = computed(() => isAdminRoute.value)
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo :title="sidebarTitle" :svg="useSvg" />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
