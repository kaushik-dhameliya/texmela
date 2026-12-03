<script setup>
import { computed } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import SeoHead from './SeoHead.vue'
import {
    FilePenLine,
    LayoutDashboard,
    LockKeyhole,
    LogOut,
    Package,
    ShieldCheck,
    Sparkles,
    Upload,
    Wallet,
} from 'lucide-vue-next'

const props = defineProps({
    role: { type: String, required: true },
    current: { type: String, default: 'overview' },
})

const menus = computed(() => props.role === 'vendor'
    ? [
        { key: 'overview', label: 'Overview', href: '/dashboard', icon: LayoutDashboard },
        { key: 'upload', label: 'Upload design', href: '/vendor/designs/create', icon: Upload },
        { key: 'designs', label: 'My designs', href: '/vendor/designs', icon: FilePenLine },
        { key: 'payouts', label: 'Wallet & payouts', href: '/vendor/withdrawals', icon: Wallet },
        { key: 'profile', label: 'Payout profile', href: '/vendor/profile/edit', icon: ShieldCheck },
        { key: 'security', label: 'Security', href: '/account/password', icon: LockKeyhole },
    ]
    : [
        { key: 'overview', label: 'Overview', href: '/dashboard', icon: LayoutDashboard },
        { key: 'explore', label: 'Explore designs', href: '/designs', icon: Sparkles },
        { key: 'purchases', label: 'My purchases', href: '/purchases', icon: Package },
        { key: 'security', label: 'Security', href: '/account/password', icon: LockKeyhole },
    ])
const seoTitle = computed(() => {
    const currentMenu = menus.value.find((item) => item.key === props.current)
    return `${props.role === 'vendor' ? 'Vendor' : 'Buyer'} ${currentMenu?.label || 'dashboard'}`
})

const logout = () => router.post('/logout')
</script>

<template>
    <aside class="dashboard-side">
        <SeoHead :title="seoTitle" noindex />
        <Link href="/" class="brand dashboard-brand">
            <img :src="'/image/logo.png'" alt="TexMela" class="stichhead-logo-image dashboard-logo-image" />
        </Link>

        <div class="side-label">{{ role === 'vendor' ? 'YOUR STUDIO' : 'YOUR ACCOUNT' }}</div>

        <nav class="dashboard-nav" :aria-label="role === 'vendor' ? 'Vendor navigation' : 'Buyer navigation'">
            <Link
                v-for="item in menus"
                :key="item.key"
                :href="item.href"
                class="side-link"
                :class="{ active: current === item.key }"
            >
                <component :is="item.icon" :size="17" :stroke-width="1.8" />
                <span class="dashboard-nav-label">{{ item.label }}</span>
            </Link>
        </nav>

        <button type="button" class="side-logout" @click="logout">
            <LogOut :size="16" :stroke-width="1.8" />
            <span class="dashboard-nav-label">Sign out</span>
        </button>
    </aside>
</template>
