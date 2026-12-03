<script setup>
import { computed, ref } from 'vue'
import { ChevronLeft, ChevronRight } from 'lucide-vue-next'

const props = defineProps({ design: Object })
const activeIndex = ref(0)
const mediaUrl = (path) => path?.startsWith('http') ? path : path ? `/storage/${path}` : ''
const images = computed(() => [...new Set([
    props.design?.cover_image,
    ...(props.design?.gallery_images || []),
].filter(Boolean))])
const activeImage = computed(() => images.value[activeIndex.value] || '')
const previous = () => { activeIndex.value = (activeIndex.value - 1 + images.value.length) % images.value.length }
const next = () => { activeIndex.value = (activeIndex.value + 1) % images.value.length }
</script>

<template>
    <div class="design-gallery-viewer">
        <div class="design-gallery-main">
            <img :src="mediaUrl(activeImage)" :alt="design.title" />
            <template v-if="images.length > 1">
                <button class="design-gallery-arrow left" type="button" aria-label="Previous preview" @click="previous"><ChevronLeft :size="20" /></button>
                <button class="design-gallery-arrow right" type="button" aria-label="Next preview" @click="next"><ChevronRight :size="20" /></button>
                <span class="design-gallery-count">{{ activeIndex + 1 }} / {{ images.length }}</span>
            </template>
        </div>
        <div v-if="images.length > 1" class="design-gallery-thumbs" aria-label="Design previews">
            <button v-for="(image, index) in images" :key="image" type="button" :class="{ active: activeIndex === index }" :aria-label="`Show preview ${index + 1}`" @click="activeIndex = index">
                <img :src="mediaUrl(image)" :alt="`${design.title} preview ${index + 1}`" />
            </button>
        </div>
    </div>
</template>