<script setup>
import { Link } from '@inertiajs/vue3'
import { ArrowRight, Download, ShieldCheck, Sparkles, Star, Wallet } from 'lucide-vue-next'
import { computed } from 'vue'
import PublicLayout from '../Components/PublicLayout.vue'
import SeoHead from '../Components/SeoHead.vue'

const props = defineProps({ featured: Array, categories: Array })
const mediaUrl = (path) => path?.startsWith('http') ? path : path ? `/storage/${path}` : ''
const fallbackImage = 'https://images.unsplash.com/photo-1601370690183-1c7796ecec61?auto=format&fit=crop&w=1000&q=85'
const displayCategories = computed(() => (props.categories || []).map((category) => ({
    ...category,
    image: category.image_path ? mediaUrl(category.image_path) : fallbackImage,
    subcategories: category.children || [],
    count: (category.designs_count || 0) + (category.children || []).reduce((total, child) => total + (child.designs_count || 0), 0),
})))
const displayProducts = computed(() => (props.featured || []).map((design, index) => ({
    ...design,
    image: mediaUrl(design.cover_image),
    tag: index === 0 ? 'Trending' : index === 1 ? 'Bestseller' : index === 2 ? 'New' : 'Featured',
    seller: design.vendor?.vendor_profile?.store_name || design.vendor?.name || 'Independent creator',
})))
const exploreTypes = ['Bit & Butti', 'Lace & Border', 'Neck designs', 'Allover & fabric', 'Sequin work', 'Cording & dori', 'Patch & applique', 'Logo & monogram', 'Traditional motifs', 'Design bundles', 'Digital textile prints', 'Machine designs']
</script>

<template>
    <PublicLayout>
        <SeoHead
            title="Digital Embroidery & Textile Designs"
            description="Discover stitch-ready digital embroidery and textile designs from independent creators on TexMela. Shop machine-ready files with instant downloads."
            canonical="/"
        />
        <main class="stichhead-home">
            <section class="stichhead-hero-area"><div class="stichhead-container"><div class="stichhead-hero-grid"><section class="stichhead-hero"><div class="stichhead-hero-copy"><div class="stichhead-eyebrow">The creative design marketplace</div><h1>Every stitch<br />starts with a <span>great design.</span></h1><p>Explore unique, stitch-ready embroidery and textile designs from talented creators. Find your perfect pattern in seconds.</p><div class="stichhead-hero-buttons"><Link href="/designs" class="stichhead-primary">Explore designs <ArrowRight :size="16" /></Link><Link href="/register?role=vendor" class="stichhead-secondary">Become a seller</Link></div></div><div class="stichhead-hero-art"><div class="stichhead-fabric-board"><img v-if="displayProducts[0]?.image" :src="displayProducts[0].image" alt="Featured embroidery design" /><Sparkles v-else :size="80" /></div></div></section><div class="stichhead-promos"><article><div><small>Stitch-ready files</small><h3>Beautiful butti<br />& border designs</h3><p>Delicate details, endless possibilities.</p><Link href="/designs">Shop collection <ArrowRight :size="13" /></Link></div><span class="stichhead-promo-art rose"></span></article><article><div><small>Made for creators</small><h3>Share your art.<br />Grow your business.</h3><p>Turn your digital designs into income.</p><Link href="/register?role=vendor">Start selling <ArrowRight :size="13" /></Link></div><span class="stichhead-promo-art teal"></span></article></div></div><div class="stichhead-trust"><div><Download :size="24" /><span><b>Instant downloads</b><small>Access your files anytime</small></span></div><div><ShieldCheck :size="24" /><span><b>Creator-listed designs</b><small>Explore independent artwork</small></span></div><div><Wallet :size="24" /><span><b>Multiple file formats</b><small>DST, EMB, PES and more</small></span></div><div><Sparkles :size="24" /><span><b>Made for professionals</b><small>Browse by machine & style</small></span></div></div></div></section>

            <section id="categories" class="stichhead-container stichhead-section"><div class="stichhead-section-head"><div><div class="stichhead-eyebrow">Find your inspiration</div><h2>Shop by category</h2><p>Quickly explore designs that match your next project.</p></div><Link href="/designs" class="stichhead-view-link">View all categories <ArrowRight :size="15" /></Link></div><div class="stichhead-category-grid"><Link v-for="category in displayCategories" :key="category.id" :href="'/designs?category=' + category.slug" class="stichhead-category-card"><div class="stichhead-category-art"><img :src="category.image" :alt="category.name" /></div><strong>{{ category.name }}</strong><small>{{ category.count }} designs</small><em v-if="category.subcategories.length">{{ category.subcategories.map(child => child.name).join('  /  ') }}</em></Link><div v-if="!displayCategories.length" class="stichhead-empty">Categories will appear here once published by admin.</div></div></section>

            <section class="stichhead-explore"><div class="stichhead-container"><div class="stichhead-section-head"><div><div class="stichhead-eyebrow">Discover your next pattern</div><h2>Explore by design type</h2><p>Browse the way embroidery professionals work.</p></div></div><div class="stichhead-explore-grid"><Link v-for="type in exploreTypes" :key="type" href="/designs" class="stichhead-explore-tile"><span>{{ type.slice(0, 1) }}</span><div><b>{{ type }}</b><small>Explore collection</small></div><ArrowRight :size="15" /></Link></div></div></section>

            <section id="products" class="stichhead-container stichhead-section"><div class="stichhead-section-head"><div><div class="stichhead-eyebrow">Handpicked for inspiration</div><h2>Discover digital designs</h2><p>Curated sample listings from independent creators.</p></div><Link href="/designs" class="stichhead-view-link">Browse all designs <ArrowRight :size="15" /></Link></div><div class="stichhead-products"><article v-for="product in displayProducts" :key="product.id" class="stichhead-product"><Link :href="'/designs/' + product.slug" class="stichhead-product-image"><img :src="product.image" :alt="product.title" /><span>{{ product.tag }}</span></Link><div class="stichhead-product-info"><h3>{{ product.title }}</h3><p>{{ product.seller }}  /  Instant download</p><div><strong>&#8377;{{ product.price }}</strong><Star :size="13" fill="currentColor" /></div></div></article><div v-if="!displayProducts.length" class="stichhead-empty">Approved designs will appear here.</div></div><div class="stichhead-more"><Link href="/designs" class="stichhead-secondary">Explore all designs <ArrowRight :size="15" /></Link></div></section>

            <section id="seller" class="stichhead-container"><div class="stichhead-seller"><div><div class="stichhead-eyebrow">Creators, this is your space</div><h2>Design it. Upload it. Sell it.</h2><p>Open your digital storefront and connect with embroidery enthusiasts, garment makers and textile professionals.</p></div><Link href="/register?role=vendor" class="stichhead-primary">Become a seller <ArrowRight :size="16" /></Link></div></section>

            <section id="how" class="stichhead-container stichhead-section stichhead-how"><div class="stichhead-section-head"><div><div class="stichhead-eyebrow">Simple and seamless</div><h2>How TexMela works</h2></div></div><div class="stichhead-how-grid"><article><b>01 / Discover</b><h3>Find the right design</h3><p>Explore categories and refine your search by clothing type, machine, stitch technique or file format.</p></article><article><b>02 / Choose</b><h3>Check the details</h3><p>Review preview, size, file format and machine compatibility before purchasing.</p></article><article><b>03 / Download</b><h3>Get ready to create</h3><p>Complete checkout and access your purchased digital file from your account.</p></article></div></section>
        </main>
    </PublicLayout>
</template>
