<script setup>
import DashboardSidebar from '../../Components/DashboardSidebar.vue';
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, ArrowUpRight, FilePenLine, Plus, Sparkles } from 'lucide-vue-next';
defineProps({ user: Object, designs: Object });
</script>
<template>
  <div class="dashboard-shell">
    <DashboardSidebar role="vendor" current="designs" />
    <main class="dashboard-main">
      <div class="dash-top">
        <div><div class="eyebrow">YOUR COLLECTION</div><h1>Manage your <em>designs.</em></h1><p class="muted">Track review status and update every submission from one place.</p></div>
        <Link href="/vendor/designs/create" class="button"><Plus :size="16" /> Upload design</Link>
      </div>
      <section class="dash-section">
        <div class="dash-section-head"><div><h2>All submissions</h2><p>{{ designs?.total || 0 }} design(s) in your collection.</p></div></div>
        <div class="design-table">
          <Link v-for="design in (designs?.data || [])" :key="design.id" :href="'/vendor/designs/'+design.slug+'/edit'" class="design-row">
            <div class="design-thumb"><img :src="design.cover_image?.startsWith('http') ? design.cover_image : '/storage/'+design.cover_image" :alt="design.title" /></div><div v-if="design.gallery_images?.length" class="design-row-gallery"><img v-for="image in design.gallery_images.slice(0, 3)" :key="image" :src="image.startsWith('http') ? image : '/storage/'+image" :alt="design.title + ' preview'" /></div>
            <div class="design-row-main"><b>{{ design.title }}</b><small>{{ design.category?.name || 'Uncategorized' }} · {{ new Date(design.created_at).toLocaleDateString() }}</small></div>
            <span class="status-pill" :class="design.status">{{ design.status.replaceAll('_',' ') }}</span><strong>₹{{ design.price }}</strong><ArrowUpRight :size="16" />
          </Link>
          <div v-if="!(designs?.data || []).length" class="empty-state">Your first design is waiting to be uploaded.<br /><Link href="/vendor/designs/create" class="text-link">Upload a design <ArrowUpRight :size="14" /></Link></div>
        </div>
        <nav v-if="designs?.links?.length > 3" class="pagination" aria-label="Design pagination"><Link v-for="link in designs.links" :key="link.label" :href="link.url || '#'" :class="['pagination-link', { active: link.active, disabled: !link.url }]" v-html="link.label" preserve-scroll /></nav>
      </section>
    </main>
  </div>
</template>
