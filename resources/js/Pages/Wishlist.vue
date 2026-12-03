<script setup>
import { Link } from '@inertiajs/vue3'
import { ArrowRight, Heart, ShoppingCart, Trash2 } from 'lucide-vue-next'
import { ref } from 'vue'
import PublicLayout from '../Components/PublicLayout.vue'
import SeoHead from '../Components/SeoHead.vue'

const props = defineProps({ items: Array })
const entries = ref([...(props.items || [])])
const message = ref('')
const imageUrl = (design) => design.cover_image?.startsWith('http') ? design.cover_image : design.cover_image ? '/storage/' + design.cover_image : ''
const toggle = (entry) => window.axios.post('/wishlist/' + entry.design.slug).then(({ data }) => { entries.value = entries.value.filter((item) => item.id !== entry.id); const message = data.message || 'Design removed from your wishlist.'; window.dispatchEvent(new CustomEvent('stichhead-wishlist-updated', { detail: { wishlistCount: data.wishlistCount, message } })) })
const addToCart = (entry) => window.axios.post('/cart/items/' + entry.design.slug).then(({ data }) => { message.value = data.message || 'Design added to your cart.'; window.dispatchEvent(new CustomEvent('stichhead-cart-updated', { detail: { cartCount: data.cartCount, message: message.value } })); window.setTimeout(() => { message.value = '' }, 2500) })
</script>

<template>
    <PublicLayout>
        <SeoHead title="Wishlist" noindex />
        <main class="shopping-page shell">
            <div class="shopping-heading"><div><div class="eyebrow">YOUR WISHLIST</div><h1>Save what you <em>love.</em></h1><p class="muted">Keep your favourite designs close for the next project.</p></div><Link href="/designs" class="text-link">Explore designs <ArrowRight :size="15" /></Link></div>
            <p v-if="message" class="shopping-message">{{ message }}</p>
            <div v-if="entries.length" class="saved-grid"><article v-for="entry in entries" :key="entry.id" class="saved-card"><Link :href="'/designs/' + entry.design.slug" class="saved-image"><img :src="imageUrl(entry.design)" :alt="entry.design.title" /></Link><div class="saved-card-copy"><span>{{ entry.design.category?.name || 'Design' }}</span><h2>{{ entry.design.title }}</h2><div><strong>&#8377;{{ entry.design.price }}</strong><button type="button" class="saved-cart" @click="addToCart(entry)"><ShoppingCart :size="15" /> Add to cart</button></div><button type="button" class="remove-link" @click="toggle(entry)"><Trash2 :size="14" /> Remove</button></div></article></div>
            <div v-else class="shopping-empty"><Heart :size="38" /><h2>Your wishlist is empty.</h2><p class="muted">Save designs you want to revisit later.</p><Link href="/designs" class="button">Browse designs <ArrowRight :size="15" /></Link></div>
        </main>
    </PublicLayout>
</template>
