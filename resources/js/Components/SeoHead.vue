<script setup>
import { Head } from '@inertiajs/vue3'
import { computed, onBeforeUnmount, onMounted, watch } from 'vue'

const SITE_NAME = 'TexMela'
const SITE_TITLE = 'TexMela | Digital Embroidery & Textile Design Marketplace'
const DEFAULT_DESCRIPTION = 'Buy and sell digital embroidery designs for kurtis, sarees, lehengas, jacquard and ethnic wear. Discover machine-ready textile designs on TexMela'

const props = defineProps({
    title: String,
    description: String,
    canonical: String,
    image: String,
    type: { type: String, default: 'website' },
    noindex: Boolean,
    design: Object,
    schema: Object,
})

const origin = typeof window !== 'undefined' ? window.location.origin : ''
const absoluteUrl = (value) => {
    if (!value) return ''
    try { return new URL(value, origin || 'http://localhost').toString() } catch { return value }
}
const cleanText = (value) => String(value || '').replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim()
const truncate = (value, length = 160) => {
    const text = cleanText(value)
    return text.length > length ? `${text.slice(0, length - 3).trim()}...` : text
}
const assetUrl = (value) => {
    if (!value) return ''
    if (/^https?:\/\//i.test(value)) return value
    if (value.startsWith('/')) return absoluteUrl(value)
    if (value.startsWith('storage/')) return absoluteUrl(`/${value}`)
    return absoluteUrl(`/storage/${value}`)
}
const pageTitle = computed(() => {
    const title = cleanText(props.title)
    return title ? (title.toLowerCase().includes(SITE_NAME.toLowerCase()) ? title : `${title} | ${SITE_NAME}`) : SITE_TITLE
})
const pageDescription = computed(() => truncate(props.description || DEFAULT_DESCRIPTION))
const canonicalUrl = computed(() => absoluteUrl(props.canonical || (typeof window !== 'undefined' ? `${window.location.pathname}` : '/')))
const productImages = computed(() => [props.design?.cover_image, ...(props.design?.gallery_images || [])].map(assetUrl).filter(Boolean).filter((value, index, images) => images.indexOf(value) === index))
const imageUrl = computed(() => assetUrl(props.image || props.design?.cover_image || '/image/logo.png'))
const jsonLd = computed(() => {
    const graph = [
        { '@type': 'Organization', name: SITE_NAME, url: origin || undefined },
        { '@type': 'WebSite', name: SITE_NAME, url: origin || undefined, potentialAction: { '@type': 'SearchAction', target: `${origin}/designs?q={search_term_string}`, 'query-input': 'required name=search_term_string' } },
        { '@type': 'WebPage', name: pageTitle.value, description: pageDescription.value, url: canonicalUrl.value, isPartOf: { '@type': 'WebSite', name: SITE_NAME, url: origin || undefined } },
    ]
    if (props.design) {
        graph.push({
            '@type': 'Product',
            '@id': `${canonicalUrl.value}#product`,
            name: props.design.title,
            description: truncate(props.design.description || pageDescription.value),
            image: productImages.value.length ? productImages.value : [imageUrl.value],
            url: canonicalUrl.value,
            sku: props.design.design_code || undefined,
            category: props.design.category?.name || 'Digital embroidery design',
            brand: { '@type': 'Brand', name: SITE_NAME },
            offers: { '@type': 'Offer', priceCurrency: 'INR', price: String(props.design.price), availability: 'https://schema.org/InStock', url: canonicalUrl.value, seller: props.design.vendor?.vendor_profile?.store_name ? { '@type': 'Organization', name: props.design.vendor.vendor_profile.store_name } : undefined },
        })
    }
    if (props.schema) graph.push(props.schema)
    return JSON.stringify({ '@context': 'https://schema.org', '@graph': graph }).replace(/</g, '\\u003c')
})

const schemaScriptSelector = 'script[data-stichhead-jsonld]'
let stopSchemaWatch

const syncSchemaScript = () => {
    if (typeof document === 'undefined') {
        return
    }

    let script = document.head.querySelector(schemaScriptSelector)

    if (!script) {
        script = document.createElement('script')
        script.type = 'application/ld+json'
        script.dataset.stichheadJsonld = 'true'
        document.head.appendChild(script)
    }

    script.textContent = jsonLd.value
}

onMounted(() => {
    syncSchemaScript()
    stopSchemaWatch = watch(jsonLd, syncSchemaScript)
})

onBeforeUnmount(() => {
    stopSchemaWatch?.()
    document.head.querySelector(schemaScriptSelector)?.remove()
})
</script>

<template>

    <Head>
        <title>{{ pageTitle }}</title>
        <meta name="description" :content="pageDescription" />
        <meta name="author" :content="SITE_NAME" />
        <meta name="robots" :content="noindex ? 'noindex, nofollow' : 'index, follow'" />
        <link rel="canonical" :href="canonicalUrl" />
        <meta property="og:site_name" :content="SITE_NAME" />
        <meta property="og:locale" content="en_IN" />
        <meta property="og:type" :content="type" />
        <meta property="og:title" :content="pageTitle" />
        <meta property="og:description" :content="pageDescription" />
        <meta v-if="imageUrl" property="og:image" :content="imageUrl" />
        <meta property="og:url" :content="canonicalUrl" />
        <meta v-if="imageUrl" property="og:image:alt" :content="pageTitle" />
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" :content="pageTitle" />
        <meta name="twitter:description" :content="pageDescription" />
        <meta v-if="imageUrl" name="twitter:image" :content="imageUrl" />
        <meta v-if="imageUrl" name="twitter:image:alt" :content="pageTitle" />
    </Head>
</template>
