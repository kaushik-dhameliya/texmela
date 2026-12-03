<script setup>
import { Link, router } from '@inertiajs/vue3'
import { ArrowRight, LoaderCircle, ShoppingCart, Trash2 } from 'lucide-vue-next'
import { ref } from 'vue'
import PublicLayout from '../Components/PublicLayout.vue'
import SeoHead from '../Components/SeoHead.vue'

const props = defineProps({ items: Array })
const entries = ref([...(props.items || [])])
const processing = ref(false)
const paymentConfirming = ref(false)
const gatewayError = ref('')
let razorpayPromise = null
let activeOrderId = null
let paymentCompleted = false

const imageUrl = (design) => design.cover_image?.startsWith('http') ? design.cover_image : design.cover_image ? '/storage/' + design.cover_image : ''
const total = () => (props.items || []).reduce((sum, item) => sum + Number(item.design?.price || 0), 0)

const remove = (slug) => window.axios.delete('/cart/items/' + slug).then(({ data }) => { window.dispatchEvent(new CustomEvent('stichhead-cart-updated', { detail: { cartCount: data.cartCount, message: 'Design removed from your cart.' } })); entries.value = entries.value.filter((item) => item.design?.slug !== slug) })
const loadRazorpay = () => {
    if (window.Razorpay) return Promise.resolve(window.Razorpay)
    if (razorpayPromise) return razorpayPromise
    razorpayPromise = new Promise((resolve, reject) => {
        const script = document.createElement('script')
        script.src = 'https://checkout.razorpay.com/v1/checkout.js'
        script.async = true
        script.onload = () => window.Razorpay ? resolve(window.Razorpay) : reject(new Error('Razorpay failed to initialize.'))
        script.onerror = () => reject(new Error('Razorpay checkout could not load.'))
        document.head.appendChild(script)
    })
    return razorpayPromise
}
const checkout = async () => {
    if (processing.value) return
    processing.value = true
    paymentCompleted = false
    gatewayError.value = ''
    try {
        const { data } = await window.axios.post('/cart/checkout', {}, { headers: { Accept: 'application/json' } })
        activeOrderId = data.order.id
        if (data.demoMode || !data.razorpayKey || !data.razorpayOrderId) throw new Error('Razorpay is not configured. Please add the Razorpay key and secret in Admin > Platform Settings.')
        const Razorpay = await loadRazorpay()
        new Razorpay({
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
        }).open()
    } catch (error) {
        processing.value = false
        if (error.response?.status === 401 || error.response?.data?.message === 'Unauthenticated.') {
            const returnUrl = window.location.pathname + window.location.search
            window.location.assign('/login?redirect=' + encodeURIComponent(returnUrl))
            return
        }
        gatewayError.value = error.response?.data?.message || error.message || 'Checkout could not be started.'
    }
}
</script>

<template>
    <PublicLayout>
        <SeoHead title="Shopping cart" noindex />
        <div v-if="paymentConfirming" class="payment-wait-overlay" role="alert" aria-live="polite"><div class="payment-wait-card"><LoaderCircle class="spin" :size="30" /><strong>Please wait</strong><span>Confirming your payment and preparing your download…</span></div></div>
        <main class="shopping-page shell">
            <div class="shopping-heading"><div><div class="eyebrow">YOUR SAVED CART</div><h1>Ready to <em>create?</em></h1><p class="muted">Review your digital designs and continue to secure checkout.</p></div><Link href="/designs" class="text-link">Continue shopping <ArrowRight :size="15" /></Link></div>
            <div v-if="entries.length" class="cart-layout">
                <section class="shopping-list">
                    <article v-for="item in entries" :key="item.id" class="shopping-item">
                        <img :src="imageUrl(item.design)" :alt="item.design?.title" />
                        <div class="shopping-item-copy"><span class="product-tag">{{ item.design?.category?.name || 'Design' }}</span><Link :href="'/designs/' + item.design?.slug" class="shopping-item-title">{{ item.design?.title }}</Link><p>by {{ item.design?.vendor?.vendor_profile?.store_name || item.design?.vendor?.name }}</p><button type="button" class="remove-link" @click="remove(item.design?.slug)"><Trash2 :size="14" /> Remove</button></div>
                        <strong>&#8377;{{ item.design?.price }}</strong>
                    </article>
                </section>
                <aside class="shopping-summary"><span>Order summary</span><h2>{{ entries.length }} design{{ entries.length > 1 ? 's' : '' }}</h2><div><span>Subtotal</span><b>&#8377;{{ total().toFixed(2) }}</b></div><div><span>Instant download</span><b>Included</b></div><hr /><div class="summary-total"><span>Total</span><strong>&#8377;{{ total().toFixed(2) }}</strong></div><button class="button full" :disabled="processing" @click="checkout"><LoaderCircle v-if="processing" class="spin" :size="16" /><ShoppingCart v-else :size="16" /> {{ processing ? 'Opening checkout...' : 'Checkout securely' }}</button><p v-if="gatewayError" class="checkout-error">{{ gatewayError }}</p></aside>
            </div>
            <div v-else class="shopping-empty"><ShoppingCart :size="38" /><h2>Your cart is waiting.</h2><p class="muted">Add a beautiful design and it will appear here.</p><Link href="/designs" class="button">Explore designs <ArrowRight :size="15" /></Link></div>
        </main>
    </PublicLayout>
</template>
