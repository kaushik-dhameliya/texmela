<script setup>
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, Sparkles, Store } from 'lucide-vue-next';
import { computed } from 'vue';
import PublicLayout from '../../Components/PublicLayout.vue';
import SeoHead from '../../Components/SeoHead.vue'
import DesignCardMedia from '../../Components/DesignCardMedia.vue';
const props = defineProps({ profile: Object, designs: Object });
const mediaUrl = (path) => path?.startsWith('http') ? path : path ? `/storage/${path}` : '';
const vendorDescription = computed(() => props.profile?.bio || `Explore ${props.profile?.store_name || 'creator'} digital embroidery designs and instant downloads on TexMela.`);
const vendorImage = computed(() => mediaUrl(props.profile?.avatar_path));
const vendorSchema = computed(() => ({
    '@type': 'ProfilePage',
    name: `${props.profile?.store_name || 'Creator'} Designs`,
    description: vendorDescription.value,
    url: `/vendors/${props.profile?.slug || ''}`,
    mainEntity: { '@type': 'Organization', name: props.profile?.store_name, description: vendorDescription.value },
}));
</script>
<template><PublicLayout>
        <SeoHead :title="`${profile.store_name} Designs`" :description="vendorDescription" :canonical="`/vendors/${profile.slug}`" :image="vendorImage" :schema="vendorSchema" /><main class="shell vendor-store-page"><section class="vendor-hero"><div class="vendor-avatar"><Store :size="28" /></div><div><div class="eyebrow">TEXMELA CREATOR</div><h1>{{ profile.store_name }}</h1><p>{{ profile.bio || 'Independent embroidery designer on TexMela.' }}</p><small v-if="profile.user">By {{ profile.user.name }}</small></div></section><div class="section-head vendor-store-head"><div><div class="eyebrow"><Sparkles :size="14" /> APPROVED COLLECTION</div><h2>Designs by <em>{{ profile.store_name }}</em></h2></div><span class="vendor-count">{{ designs?.data?.length || 0 }} designs</span></div><div class="product-grid"><article v-for="design in designs?.data" :key="design.id" class="product-card"><Link :href="'/designs/'+design.slug"><DesignCardMedia :design="design" :tag="design.category?.name || 'Embroidery'" /></Link><div class="product-meta"><div><h3>{{ design.title }}</h3><p>Instant digital download</p></div><strong>₹{{ design.price }}</strong></div></article></div><div v-if="!designs?.data?.length" class="empty-state">This creator is preparing their first collection.</div><div v-if="designs?.links?.length" class="pagination"><a v-for="link in designs.links" :key="link.label" :href="link.url || '#'" :class="{active:link.active,disabled:!link.url}" v-html="link.label"></a></div></main></PublicLayout></template>
