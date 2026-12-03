<script setup>
import { Link, router } from '@inertiajs/vue3'
import { ChevronDown, Filter, Search, Star, X } from 'lucide-vue-next'
import { computed, ref } from 'vue'
import PublicLayout from '../Components/PublicLayout.vue'
import SeoHead from '../Components/SeoHead.vue'
import DesignCardMedia from '../Components/DesignCardMedia.vue'

const props = defineProps({ designs: Object, categories: Array, areas: Array, formats: Array, filters: Object })
const search = ref(props.filters?.q || '')
const selectedCategory = ref(String(props.filters?.category || ''))
const selectedNeedle = ref(String(props.filters?.needle_count || ''))
const selectedArea = ref(props.filters?.area || '')
const selectedFormat = ref(props.filters?.format || '')
const filtersOpen = ref(false)
const openGroups = ref({ category: true, area: true, needle: false, format: false })

const hasFilters = computed(() => search.value || selectedCategory.value || selectedNeedle.value || selectedArea.value || selectedFormat.value)
const categoryOptions = computed(() => (props.categories || []).flatMap((category) => [{ ...category, label: category.name }, ...(category.children || []).map((child) => ({ ...child, label: `${category.name} / ${child.name}` }))]))
const selectedCategoryLabel = computed(() => categoryOptions.value.find((category) => category.slug === selectedCategory.value)?.label || '')
const catalogTitle = computed(() => selectedCategoryLabel.value ? `${selectedCategoryLabel.value} Embroidery Designs` : 'Embroidery & Textile Designs')
const catalogDescription = computed(() => {
    if (selectedCategoryLabel.value) {
        return `Browse ${selectedCategoryLabel.value} embroidery and textile designs with machine-ready files and instant downloads on TexMela.`
    }

    if (search.value) {
        return `Explore embroidery and textile design results for “${search.value}” on TexMela.`
    }

    return 'Shop stitch-ready digital embroidery and textile designs by independent creators on TexMela.'
})
const catalogCanonical = computed(() => selectedCategory.value && !search.value && !selectedNeedle.value && !selectedArea.value && !selectedFormat.value
    ? `/designs?category=${encodeURIComponent(selectedCategory.value)}`
    : '/designs')
const catalogNoindex = computed(() => Boolean(search.value || selectedNeedle.value || selectedArea.value || selectedFormat.value))
const apply = () => router.get('/designs', {
    q: search.value || undefined,
    category: selectedCategory.value || undefined,
    needle_count: selectedNeedle.value || undefined,
    area: selectedArea.value || undefined,
    format: selectedFormat.value || undefined,
}, { preserveState: true, replace: true })
const reset = () => {
    search.value = ''
    selectedCategory.value = ''
    selectedNeedle.value = ''
    selectedArea.value = ''
    selectedFormat.value = ''
    apply()
}
const choose = (key, value) => {
    if (key === 'category') selectedCategory.value = selectedCategory.value === String(value) ? '' : String(value)
    if (key === 'needle') selectedNeedle.value = selectedNeedle.value === String(value) ? '' : String(value)
    if (key === 'area') selectedArea.value = selectedArea.value === value ? '' : value
    if (key === 'format') selectedFormat.value = selectedFormat.value === value ? '' : value
    apply()
}
const selected = (key, value) => {
    if (key === 'category') return selectedCategory.value === String(value)
    if (key === 'needle') return selectedNeedle.value === String(value)
    if (key === 'area') return selectedArea.value === value
    return selectedFormat.value === value
}
</script>

<template>
    <PublicLayout>
        <SeoHead :title="catalogTitle" :description="catalogDescription" :canonical="catalogCanonical" :noindex="catalogNoindex" />
        <main class="shell catalog-page">
            <div class="eyebrow">THE MARKETPLACE</div>
            <h1>Find files worth <em>making.</em></h1>
            <p class="muted">Curated embroidery files from independent artists, ready for your machine.</p>

            <button class="catalog-filter-toggle" type="button" @click="filtersOpen = !filtersOpen">
                <Filter :size="16" /> {{ filtersOpen ? 'Hide filters' : 'Show filters' }}
            </button>

            <div class="catalog-layout">
                <aside class="catalog-sidebar" :class="{ 'is-open': filtersOpen }">
                    <div class="catalog-sidebar-head">
                        <div><span class="eyebrow">REFINE RESULTS</span><h2>Filter designs</h2></div>
                        <button v-if="hasFilters" type="button" class="clear-filter" @click="reset"><X :size="13" /> Clear</button>
                    </div>
                    <form class="search-box catalog-search" @submit.prevent="apply">
                        <Search :size="17" /><input v-model="search" placeholder="Search designs" aria-label="Search designs" /><button type="submit" aria-label="Search designs" title="Search designs"><Search :size="16" /></button>
                    </form>

                    <div class="filter-option-group">
                        <button class="filter-group-heading" type="button" @click="openGroups.category = !openGroups.category"><span>Categories</span><ChevronDown :class="{ 'rotate-180': openGroups.category }" :size="17" /></button>
                        <div v-if="openGroups.category" class="filter-option-list"><button type="button" class="filter-option" :class="{ selected: !selectedCategory }" @click="choose('category', '')"><span class="option-radio"></span><span>All categories</span></button>
                            <button v-for="category in categoryOptions" :key="category.slug" type="button" class="filter-option" :class="{ selected: selected('category', category.slug) }" @click="choose('category', category.slug)"><span class="option-radio"></span><span>{{ category.label }}</span></button>
                            <p v-if="!categories?.length" class="filter-empty">No design types available.</p>
                        </div>
                    </div>

                    <div class="filter-option-group">
                        <button class="filter-group-heading" type="button" @click="openGroups.area = !openGroups.area"><span>Area</span><ChevronDown :class="{ 'rotate-180': openGroups.area }" :size="17" /></button>
                        <div v-if="openGroups.area" class="filter-option-list">
                            <button v-for="area in areas" :key="area" type="button" class="filter-option" :class="{ selected: selected('area', area) }" @click="choose('area', area)"><span class="option-radio"></span><span>{{ area }}</span></button>
                        </div>
                    </div>

                    <div class="filter-option-group">
                        <button class="filter-group-heading" type="button" @click="openGroups.needle = !openGroups.needle"><span>Needles / Colours</span><ChevronDown :class="{ 'rotate-180': openGroups.needle }" :size="17" /></button>
                        <div v-if="openGroups.needle" class="filter-option-list compact">
                            <button v-for="count in 12" :key="count" type="button" class="filter-option" :class="{ selected: selected('needle', count) }" @click="choose('needle', count)"><span class="option-radio"></span><span>{{ count }} {{ count === 1 ? 'needle / colour' : 'needles / colours' }}</span></button>
                        </div>
                    </div>

                    <div class="filter-option-group">
                        <button class="filter-group-heading" type="button" @click="openGroups.format = !openGroups.format"><span>Design Formats</span><ChevronDown :class="{ 'rotate-180': openGroups.format }" :size="17" /></button>
                        <div v-if="openGroups.format" class="filter-option-list compact">
                            <button v-for="format in formats" :key="format" type="button" class="filter-option" :class="{ selected: selected('format', format) }" @click="choose('format', format)"><span class="option-radio"></span><span>{{ format }}</span></button>
                        </div>
                    </div>

                    <div v-if="hasFilters" class="active-filter-row"><span>Filters applied</span><button type="button" class="clear-filter" @click="reset"><X :size="13" /> Clear all</button></div>
                </aside>

                <section class="catalog-results">
                    <div class="catalog-results-head"><p v-if="hasFilters" class="result-note">Showing results for your selected filters.</p><span v-else class="result-note">{{ designs.total || designs.data?.length || 0 }} designs available</span></div>
                    <div class="product-grid"><article v-for="design in designs.data" :key="design.id" class="product-card"><Link :href="'/designs/' + design.slug"><DesignCardMedia :design="design" :tag="design.category?.name || 'Design'" /></Link><div class="product-meta"><div><h3>{{ design.title }}</h3><p>by {{ design.vendor?.vendor_profile?.store_name || design.vendor?.name }}</p></div><strong>&#8377;{{ design.price }}</strong></div><div class="rating"><Star :size="14" fill="currentColor" /> 4.9 <span>�</span> Instant download</div></article></div>
                    <div v-if="!designs.data?.length" class="empty-state">No designs match your filters yet.<br /><button class="text-link" @click="reset">Browse all designs</button></div>
                    <nav v-if="designs.links?.length > 3" class="pagination"><Link v-for="link in designs.links" :key="link.label" :href="link.url || '#'" :class="{ active: link.active, disabled: !link.url }" v-html="link.label" /></nav>
                </section>
            </div>
        </main>
    </PublicLayout>
</template>
