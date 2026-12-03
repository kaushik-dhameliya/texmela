<script setup>
import { computed, ref } from 'vue'
import { ChevronLeft, ChevronRight } from 'lucide-vue-next'

const props = defineProps({ design: Object, tag: String })
const activeIndex = ref(0)
const mediaUrl = (path) => path?.startsWith('http') ? path : path ? `/storage/${path}` : ''
const images = computed(() => [...new Set([props.design?.cover_image, ...(props.design?.gallery_images || [])].filter(Boolean))])
const activeImage = computed(() => images.value[activeIndex.value] || '')
const previous = (event) => { event.preventDefault(); event.stopPropagation(); activeIndex.value = (activeIndex.value - 1 + images.value.length) % images.value.length }
const next = (event) => { event.preventDefault(); event.stopPropagation(); activeIndex.value = (activeIndex.value + 1) % images.value.length }
</script>

<template>
    <div class="product-image design-card-media">
        <img :src="mediaUrl(activeImage)" :alt="design.title" />
        <span v-if="tag" class="product-tag">{{ tag }}</span>
        <template v-if="images.length > 1">
            <button class="design-card-arrow left" type="button" aria-label="Previous image" @click="previous"><ChevronLeft :size="16" /></button>
            <button class="design-card-arrow right" type="button" aria-label="Next image" @click="next"><ChevronRight :size="16" /></button>
            <span class="design-card-dots"><i v-for="(_, index) in images" :key="index" :class="{ active: activeIndex === index }"></i></span>
        </template>
    </div>
</template>