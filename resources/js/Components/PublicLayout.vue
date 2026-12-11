<script setup>
import { Link, router, usePage } from '@inertiajs/vue3'
import { ArrowRight, ChevronDown, Heart, Menu, Search, ShoppingCart, UserRound, X } from 'lucide-vue-next'
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'

const page = usePage()
const menuOpen = ref(false)
const megaOpen = ref(false)
const activeMenu = ref('all')
const mobileCategory = ref(null)
const search = ref('')
const liveCartCount = ref(Number(page.props?.cartCount || 0))
const liveWishlistCount = ref(Number(page.props?.wishlistCount || 0))
const toast = ref('')
let toastTimer = null

const categories = computed(() => page.props?.categories || [])
const cartCount = computed(() => liveCartCount.value)
const wishlistCount = computed(() => liveWishlistCount.value)
const navCategories = computed(() => categories.value.slice(0, 3))
const activeCategory = computed(() => categories.value.find((category) => category.slug === activeMenu.value) || null)

const categoryHref = (slug) => '/designs?category=' + encodeURIComponent(slug)
const submitSearch = () => router.get('/designs', { q: search.value || undefined })

const handleCartUpdated = (event) => {
    liveCartCount.value = Number(event.detail?.cartCount ?? event.detail?.count ?? liveCartCount.value)
    liveWishlistCount.value = Number(event.detail?.wishlistCount ?? liveWishlistCount.value)
    if (event.detail?.message) {
        toast.value = event.detail.message
        window.clearTimeout(toastTimer)
        toastTimer = window.setTimeout(() => { toast.value = '' }, 2800)
    }
}

onMounted(() => {
    window.addEventListener('stichhead-cart-updated', handleCartUpdated)
    window.addEventListener('stichhead-wishlist-updated', handleCartUpdated)
})
onBeforeUnmount(() => {
    window.removeEventListener('stichhead-cart-updated', handleCartUpdated)
    window.removeEventListener('stichhead-wishlist-updated', handleCartUpdated)
    window.clearTimeout(toastTimer)
})

const openMega = (slug = 'all') => {
    activeMenu.value = slug
    megaOpen.value = true
}

const closeMega = () => {
    megaOpen.value = false
}

const toggleMega = (slug) => {
    if (megaOpen.value && activeMenu.value === slug) {
        closeMega()
        return
    }
    openMega(slug)
}
</script>

<template>
    <div class="stichhead-layout">
        <div class="stichhead-announcement">Discover premium embroidery files from independent designers. <strong>Instant digital downloads</strong></div>
        <div class="stichhead-utility"><div class="stichhead-container"><span>India's creative marketplace for stitch-ready designs</span><div><a href="/contact">Help &amp; support</a><a href="/#how">How it works</a><a href="/register?role=vendor">Become a seller</a></div></div></div>
        <header class="stichhead-header">
            <div class="stichhead-container stichhead-topbar">
                <button class="stichhead-mobile-toggle" type="button" aria-label="Open menu" @click="menuOpen = !menuOpen"><X v-if="menuOpen" :size="22" /><Menu v-else :size="22" /></button>
                <Link href="/" class="stichhead-logo"><img :src="'/image/logo.png'" alt="TexMela" class="stichhead-logo-image" /></Link>
                <form class="stichhead-search" @submit.prevent="submitSearch"><Search :size="18" /><input v-model="search" aria-label="Search designs" placeholder="Search saree borders, butti, neck, DST files..." /><button type="submit">Search</button></form>
                <div class="stichhead-actions"><Link href="/wishlist" class="stichhead-icon-action"><Heart :size="21" /><span>Wishlist</span><b v-if="wishlistCount" class="stichhead-count">{{ wishlistCount }}</b></Link><Link href="/cart" class="stichhead-icon-action"><ShoppingCart :size="21" /><span>Cart</span><b v-if="cartCount" class="stichhead-count">{{ cartCount }}</b></Link><Link href="/login" class="stichhead-icon-action"><UserRound :size="21" /><span>Account</span></Link><Link href="/register?role=vendor" class="stichhead-sell">Start selling <ArrowRight :size="14" /></Link></div>
            </div>
            <div class="stichhead-container stichhead-mobile-search"><form class="stichhead-search" @submit.prevent="submitSearch"><Search :size="18" /><input v-model="search" aria-label="Search designs" placeholder="Search embroidery &amp; textile designs..." /><button type="submit">Go</button></form></div>
        </header>
        <div class="stichhead-nav-wrap" @mouseleave="closeMega">
            <nav class="stichhead-nav"><div class="stichhead-container stichhead-nav-row">
                <button class="stichhead-nav-category" type="button" @mouseenter="openMega('all')" @focus="openMega('all')" @click="toggleMega('all')"><span class="stichhead-category-glyph">+</span>All categories<ChevronDown :size="14" :class="{ 'stichhead-chevron-open': megaOpen &amp;&amp; activeMenu === 'all' }" /></button>
                <button v-for="category in navCategories" :key="category.id" class="stichhead-nav-link stichhead-nav-parent" type="button" @mouseenter="openMega(category.slug)" @focus="openMega(category.slug)" @click="toggleMega(category.slug)">{{ category.name }}<ChevronDown :size="13" :class="{ 'stichhead-chevron-open': megaOpen &amp;&amp; activeMenu === category.slug }" /></button>
                <Link href="/designs?sort=new" class="stichhead-nav-link">New arrivals</Link><Link href="/designs?sort=popular" class="stichhead-nav-link">Best sellers</Link><Link v-if="categories.length > 2" :href="categoryHref(categories[2].slug)" class="stichhead-nav-link">Design bundles</Link><Link href="/register?role=vendor" class="stichhead-nav-right">Become a seller <ArrowRight :size="14" /></Link>
            </div></nav>
            <div v-if="megaOpen" class="stichhead-mega" @mouseenter="megaOpen = true"><div class="stichhead-container stichhead-mega-inner"><div class="stichhead-mega-intro"><span class="stichhead-eyebrow">Explore the marketplace</span><h3>{{ activeCategory?.name || 'All categories' }}</h3><p>{{ activeCategory?.description || 'Find stitch-ready designs organised by technique, style and project.' }}</p><Link :href="activeCategory ? categoryHref(activeCategory.slug) : '/designs'" class="stichhead-mega-view" @click="closeMega">View all designs <ArrowRight :size="14" /></Link></div><div v-if="activeMenu === 'all'" class="stichhead-mega-columns"><div v-for="category in categories" :key="category.id" class="stichhead-mega-column"><Link :href="categoryHref(category.slug)" class="stichhead-mega-heading" @click="closeMega">{{ category.name }} <ArrowRight :size="13" /></Link><Link v-for="child in category.children || []" :key="child.id" :href="categoryHref(child.slug)" class="stichhead-mega-item" @click="closeMega">{{ child.name }}</Link><span v-if="!(category.children || []).length" class="stichhead-mega-empty">More designs coming soon</span></div></div><div v-else class="stichhead-mega-columns stichhead-mega-columns-active"><div v-for="child in activeCategory?.children || []" :key="child.id" class="stichhead-mega-feature"><Link :href="categoryHref(child.slug)" @click="closeMega"><span class="stichhead-mega-feature-icon">{{ child.name.slice(0, 1) }}</span><span><b>{{ child.name }}</b><small>{{ child.designs_count || 0 }} designs</small></span><ArrowRight :size="14" /></Link></div><div v-if="!(activeCategory?.children || []).length" class="stichhead-mega-empty">Subcategories will appear here once added by admin.</div></div></div></div>
        </div>
        <nav v-if="menuOpen" class="stichhead-mobile-nav"><Link href="/designs" @click="menuOpen = false">All categories</Link><div v-for="category in categories" :key="category.id" class="stichhead-mobile-category"><button type="button" @click="mobileCategory = mobileCategory === category.slug ? null : category.slug"><span>{{ category.name }}</span><ChevronDown :size="16" :class="{ 'stichhead-chevron-open': mobileCategory === category.slug }" /></button><div v-if="mobileCategory === category.slug" class="stichhead-mobile-children"><Link :href="categoryHref(category.slug)" @click="menuOpen = false">All {{ category.name }}</Link><Link v-for="child in category.children || []" :key="child.id" :href="categoryHref(child.slug)" @click="menuOpen = false">{{ child.name }}</Link></div></div><Link href="/designs?sort=new" @click="menuOpen = false">New arrivals</Link><Link href="/designs?sort=popular" @click="menuOpen = false">Best sellers</Link><Link href="/contact" @click="menuOpen = false">Help &amp; support</Link><Link href="/register?role=vendor" @click="menuOpen = false" class="stichhead-mobile-seller">Become a seller <ArrowRight :size="14" /></Link></nav>
        <div v-if="toast" class="stichhead-toast" role="status"><ShoppingCart :size="17" /><span>{{ toast }}</span></div>
        <slot />
        <footer class="stichhead-footer"><div class="stichhead-container stichhead-footer-grid"><div><Link href="/" class="stichhead-logo"><img :src="'/image/logo.png'" alt="TexMela" class="stichhead-logo-image" /></Link><p>Your destination for embroidery patterns, stitch-ready files and digital textile creativity. Find it. Stitch it. Make it yours.</p><a href="mailto:support@texmela.com">support@texmela.com</a></div><div><h4>Marketplace</h4><Link href="/designs">All categories</Link><Link href="/designs?sort=new">New arrivals</Link><Link href="/designs?sort=popular">Best sellers</Link><Link href="/designs">Design types</Link></div><div><h4>For creators</h4><Link href="/register?role=vendor">Start selling</Link><Link href="/#how">How it works</Link><Link href="/seller-guidelines">Seller guidelines</Link><Link href="/contact">File requirements</Link></div><div><h4>Support</h4><Link href="/faq">FAQs</Link><Link href="/buyer-guidelines">Buyer guidelines</Link><Link href="/privacy">Privacy policy</Link><Link href="/contact">Help center</Link><Link href="/contact">Contact us</Link><Link href="/licensing">Licensing and usage</Link><Link href="/terms">Terms and conditions</Link></div></div><div class="stichhead-container stichhead-copyright"><span>Copyright 2026 TexMela. Made for makers, creators and designers.</span><span>Secure digital downloads</span></div></footer>
    </div>
</template>
