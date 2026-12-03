<script setup>
import { Link, router } from '@inertiajs/vue3'
import { ArrowUpRight, Download, Heart, LoaderCircle, ShieldCheck, ShoppingBag, ShoppingCart } from 'lucide-vue-next'
import { computed, ref } from 'vue'
import PublicLayout from '../Components/PublicLayout.vue'
import SeoHead from '../Components/SeoHead.vue'
import DesignGallery from '../Components/DesignGallery.vue'

const props = defineProps({ design: Object, isAuthenticated: Boolean })
const mediaUrl = (path) => path?.startsWith('http') ? path : path ? `/storage/${path}` : ''
const formats = computed(() => [...new Set([...(props.design?.supported_formats || []), ...(props.design?.files || []).map((file) => file.format)].filter(Boolean))])
const seoTitle = computed(() => `${props.design?.title || 'Embroidery design'}${props.design?.category?.name ? ` – ${props.design.category.name}` : ''}`)
const seoDescription = computed(() => {
    const details = [
        props.design?.description,
        props.design?.area ? `Area ${props.design.area}.` : '',
        props.design?.needle_count ? `${props.design.needle_count} needle/colour.` : '',
        formats.value.length ? `Formats: ${formats.value.join(', ')}.` : '',
        'Instant digital download from TexMela.',
    ].filter(Boolean).join(' ')

    return details
})
const seoImage = computed(() => mediaUrl(props.design?.cover_image))
const breadcrumbSchema = computed(() => ({
    '@type': 'BreadcrumbList',
    itemListElement: [
        { '@type': 'ListItem', position: 1, name: 'Home', item: '/' },
        { '@type': 'ListItem', position: 2, name: 'Designs', item: '/designs' },
        { '@type': 'ListItem', position: 3, name: props.design?.title || 'Design' },
    ],
}))
const processing = ref(false)
const paymentConfirming = ref(false)
const cartProcessing = ref(false)
const wishlistProcessing = ref(false)
const isWishlisted = ref(Boolean(props.design?.is_wishlisted))
const gatewayError = ref('')
const cartMessage = ref('')
let razorpayPromise = null
let activeOrderId = null
let paymentCompleted = false

const loginRedirect = () => {
    const returnUrl = window.location.pathname + window.location.search
    window.location.assign('/login?redirect=' + encodeURIComponent(returnUrl))
}

const loadRazorpay = () => {
    if (window.Razorpay) return Promise.resolve(window.Razorpay)
    if (razorpayPromise) return razorpayPromise

    razorpayPromise = new Promise((resolve, reject) => {
        const existing = document.querySelector('script[data-razorpay-checkout]')
        if (existing) {
            existing.addEventListener('load', () => window.Razorpay ? resolve(window.Razorpay) : reject(new Error('Razorpay failed to initialize.')), { once: true })
            existing.addEventListener('error', () => reject(new Error('Razorpay checkout could not load.')), { once: true })
            return
        }

        const script = document.createElement('script')
        script.src = 'https://checkout.razorpay.com/v1/checkout.js'
        script.async = true
        script.dataset.razorpayCheckout = 'true'
        script.onload = () => window.Razorpay ? resolve(window.Razorpay) : reject(new Error('Razorpay failed to initialize.'))
        script.onerror = () => reject(new Error('Razorpay checkout could not load.'))
        document.head.appendChild(script)
    })

    return razorpayPromise
}

const openPayment = async (data) => {
    activeOrderId = data.order?.id || null
    paymentCompleted = false
    if (data.demoMode || !data.razorpayKey || !data.razorpayOrderId) {
        processing.value = false
        gatewayError.value = 'Razorpay is not configured. Please add the Razorpay key and secret in Admin > Platform Settings.'
        return
    }

    try {
        const Razorpay = await loadRazorpay()
        const checkout = new Razorpay({
            key: data.razorpayKey,
            amount: Math.round(Number(data.order.total) * 100),
            currency: 'INR',
            name: 'TexMela',
            description: 'Embroidery design purchase',
            order_id: data.razorpayOrderId,
            prefill: { name: data.order.buyer?.name || '', email: data.order.buyer?.email || '' },
            theme: { color: '#0e7067' },
            handler: (response) => { paymentCompleted = true; paymentConfirming.value = true; router.post('/razorpay/verify', response, { onFinish: () => { processing.value = false; paymentConfirming.value = false } }) },
            modal: { ondismiss: () => { if (!paymentCompleted && activeOrderId) window.axios.post('/checkout/' + activeOrderId + '/cancel', {}, { headers: { Accept: 'application/json' } }).catch(() => {}); processing.value = false } },
        })
        checkout.open()
    } catch (error) {
        processing.value = false
        gatewayError.value = error.message || 'Secure checkout could not be opened. Please try again.'
    }
}

const buy = () => {
    if (processing.value) return
    if (!props.isAuthenticated) {
        loginRedirect()
        return
    }

    processing.value = true
    gatewayError.value = ''

    window.axios.post('/designs/' + props.design.slug + '/checkout', {}, { headers: { Accept: 'application/json' } })
        .then(({ data }) => openPayment(data))
        .catch((error) => {
            processing.value = false
            if (error.response?.status === 401) {
                loginRedirect()
                return
            }
            gatewayError.value = error.response?.data?.message || 'Checkout could not be started. Please try again.'
        })
}

const announceCart = (data, message) => window.dispatchEvent(new CustomEvent('stichhead-cart-updated', { detail: { cartCount: data?.cartCount, message } }))

const addToCart = () => {
    if (cartProcessing.value) return
    if (!props.isAuthenticated) {
        loginRedirect()
        return
    }

    cartProcessing.value = true
    cartMessage.value = ''
    window.axios.post('/cart/items/' + props.design.slug)
        .then(({ data }) => { const message = data.message || 'Design added to your cart.'; cartMessage.value = message; announceCart(data, message) })
        .catch((error) => { cartMessage.value = error.response?.data?.message || 'Could not add this design to your cart.' })
        .finally(() => { cartProcessing.value = false })
}

const toggleWishlist = () => {
    if (wishlistProcessing.value) return
    if (!props.isAuthenticated) {
        loginRedirect()
        return
    }

    wishlistProcessing.value = true
    window.axios.post('/wishlist/' + props.design.slug)
        .then(({ data }) => {
            isWishlisted.value = Boolean(data.isWishlisted)
            cartMessage.value = data.message || (isWishlisted.value ? 'Design saved to your wishlist.' : 'Design removed from your wishlist.')
            window.dispatchEvent(new CustomEvent('stichhead-wishlist-updated', { detail: { wishlistCount: data.wishlistCount, message: cartMessage.value } }))
        })
        .catch((error) => { cartMessage.value = error.response?.data?.message || 'Could not update your wishlist.' })
        .finally(() => { wishlistProcessing.value = false })
}
</script>

<template>
    <PublicLayout>
        <SeoHead :title="seoTitle" :description="seoDescription" :canonical="`/designs/${design.slug}`" :image="seoImage" type="product" :design="design" :schema="breadcrumbSchema" />
        <div v-if="paymentConfirming" class="payment-wait-overlay" role="alert" aria-live="polite"><div class="payment-wait-card"><LoaderCircle class="spin" :size="30" /><strong>Please wait</strong><span>Confirming your payment and preparing your download…</span></div></div>
        <main class="shell detail-page">
            <div class="detail-visual">
                <DesignGallery :design="design" />
            </div>
            <div class="detail-copy">
                <Link v-if="design.vendor?.vendor_profile?.slug" class="eyebrow vendor-byline" :href="'/vendors/' + design.vendor.vendor_profile.slug">BY {{ (design.vendor?.vendor_profile?.store_name || design.vendor?.name || '').toUpperCase() }} <ArrowUpRight :size="13" /></Link>
                <div v-else class="eyebrow">BY {{ (design.vendor?.name || '').toUpperCase() }}</div>
                <h1>{{ design.title }}</h1>
                <p>{{ design.description }}</p>
                <div class="detail-spec-grid"><span v-if="design.design_code"><b>Design code</b>{{ design.design_code }}</span><span v-if="design.category"><b>Design type</b>{{ design.category.name }}</span><span v-if="design.area"><b>Area</b>{{ design.area }}</span><span v-if="design.needle_count"><b>Needle / colour</b>{{ design.needle_count }}</span></div>
                <div v-if="design.details" class="detail-details"><b>Design details</b><p>{{ design.details }}</p></div>
                <div class="detail-price">&#8377;{{ design.price }} <del v-if="design.compare_at_price">&#8377;{{ design.compare_at_price }}</del></div>
                <div class="purchase-actions">
                    <button class="button buy-button" @click="buy" :disabled="processing"><LoaderCircle v-if="processing" class="spin" :size="17" /><ShoppingBag v-else :size="17" /> {{ processing ? 'Opening secure checkout...' : 'Buy & download instantly' }}</button>
                    <button class="button cart-button" @click="addToCart" :disabled="cartProcessing"><LoaderCircle v-if="cartProcessing" class="spin" :size="17" /><ShoppingCart v-else :size="17" /> Add to cart</button>
                    <button class="wishlist-button" :class="{ active: isWishlisted }" type="button" :aria-label="isWishlisted ? 'Remove from wishlist' : 'Add to wishlist'" @click="toggleWishlist" :disabled="wishlistProcessing"><Heart :size="19" :fill="isWishlisted ? 'currentColor' : 'none'" /></button>
                </div>
                <p v-if="cartMessage" class="shopping-message detail-message">{{ cartMessage }}</p>
                <p v-if="gatewayError" class="checkout-error">{{ gatewayError }}</p>
                <div class="detail-trust"><span><Download :size="16" /> Instant access</span><span><ShieldCheck :size="16" /> Secure checkout</span></div>
                <div class="format-list"><b>Included formats</b><span v-for="format in (design.supported_formats || design.files?.map(file => file.format) || [])" :key="format">{{ format }}</span></div>
            </div>
        </main>
    </PublicLayout>
</template>
