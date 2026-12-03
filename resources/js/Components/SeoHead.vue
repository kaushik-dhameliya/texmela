<script setup>
import { Head } from '@inertiajs/vue3'
import { computed, onBeforeUnmount, onMounted, watch } from 'vue'

const SITE_NAME = 'TexMela'
const SITE_TITLE = 'TexMela | Digital Embroidery & Textile Design Marketplace'
const DEFAULT_DESCRIPTION = 'TexMela is a digital embroidery and textile design marketplace for stitch-ready files, independent creators and instant downloads.'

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
const pageTitle = computed(() => props.title ? `${props.title} | ${SITE_NAME}` : SITE_TITLE)
const pageDescription = computed(() => props.description || DEFAULT_DESCRIPTION)
const canonicalUrl = computed(() => absoluteUrl(props.canonical || (typeof window !== 'undefined' ? `${window.location.pathname}` : '/')))
const imageUrl = computed(() => absoluteUrl(props.image || props.design?.cover_image || ''))
const jsonLd = computed(() => {
    const graph = [
        { '@type': 'Organization', name: SITE_NAME, url: origin || undefined },
        { '@type': 'WebSite', name: SITE_NAME, url: origin || undefined, potentialAction: { '@type': 'SearchAction', target: `${origin}/designs?q={search_term_string}`, 'query-input': 'required name=search_term_string' } },
    ]
    if (props.design) {
        graph.push({
            '@type': 'Product',
            name: props.design.title,
            description: props.design.description || pageDescription.value,
            image: imageUrl.value ? [imageUrl.value] : undefined,
            category: props.design.category?.name || 'Digital embroidery design',
            brand: { '@type': 'Brand', name: SITE_NAME },
            offers: { '@type': 'Offer', priceCurrency: 'INR', price: String(props.design.price), availability: 'https://schema.org/InStock', url: canonicalUrl.value },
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
        <meta name="robots" :content="noindex ? 'noindex, nofollow' : 'index, follow'" />
        <link rel="canonical" :href="canonicalUrl" />
        <meta property="og:site_name" :content="SITE_NAME" />
        <meta property="og:type" :content="type" />
        <meta property="og:title" :content="pageTitle" />
        <meta property="og:description" :content="pageDescription" />
        <meta v-if="imageUrl" property="og:image" :content="imageUrl" />
        <meta property="og:url" :content="canonicalUrl" />
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" :content="pageTitle" />
        <meta name="twitter:description" :content="pageDescription" />
        <meta v-if="imageUrl" name="twitter:image" :content="imageUrl" />
    </Head>
</template>
