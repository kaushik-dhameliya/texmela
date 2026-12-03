<script setup>
import DashboardSidebar from '../../Components/DashboardSidebar.vue';
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, ArrowUpRight, CreditCard, Download, Package, Sparkles } from 'lucide-vue-next';
defineProps({ user: Object, orders: Object });
const imageUrl = (design) => design?.cover_image?.startsWith('http') ? design.cover_image : design?.cover_image ? '/storage/' + design.cover_image : ''
const filesFor = (item) => {
    const files = item.design?.file_history || [];
    const ids = item.download_file_ids;
    return Array.isArray(ids) && ids.length ? files.filter((file) => ids.map(Number).includes(Number(file.id))) : files;
};
</script>

<template>
  <div class="dashboard-shell">
    <DashboardSidebar role="buyer" current="purchases" />
    <main class="dashboard-main">
      <div class="dash-top">
        <div>
          <div class="eyebrow">YOUR LIBRARY</div>
          <h1>Purchase <em>history.</em></h1>
          <p class="muted">Every order, payment and private download in one place.</p>
        </div>
        <Link href="/designs" class="button"><Sparkles :size="16" /> Explore designs</Link>
      </div>

      <section class="dash-section">
        <div class="dash-section-head">
          <div><h2>All purchases</h2><p>{{ orders?.total || 0 }} order(s) in your account.</p></div>
        </div>
        <div class="design-table purchase-history-table">
          <article v-for="order in (orders?.data || [])" :key="order.id" class="design-row buyer-order-row purchase-history-row">
            <div class="design-thumb buyer-order-product-thumb"><img v-if="order.items?.[0]?.design?.cover_image" :src="imageUrl(order.items[0].design)" :alt="order.items[0].design.title" /><Package v-else :size="18" /></div>
            <div class="design-row-main">
              <b>{{ order.items?.[0]?.design?.title || order.order_number }}</b>
              <small v-if="order.items?.length > 1" class="order-number-label">{{ order.order_number }}</small>
              <small>{{ new Date(order.created_at).toLocaleDateString() }} · {{ order.items?.length || 0 }} design(s)</small>
              <small class="payment-meta"><CreditCard :size="12" /> {{ order.payments?.[0]?.status || order.status }}<span v-if="order.payments?.[0]?.gateway_payment_id"> · {{ order.payments[0].gateway_payment_id }}</span></small>
              <div v-if="order.status === 'paid'" class="download-list">
                <template v-for="item in order.items" :key="item.id">
                  <a v-for="file in filesFor(item)" :key="file.id" :href="'/downloads/'+file.id" class="download-link"><Download :size="13" /> {{ file.original_name }}</a>
                </template>
              </div>
            </div>
            <div class="purchase-total"><strong>₹{{ order.total }}</strong><span class="status-pill" :class="order.status">{{ order.status }}</span></div>
          </article>
          <div v-if="!(orders?.data || []).length" class="empty-state">No purchases yet.<br /><Link href="/designs" class="text-link">Browse the marketplace <ArrowUpRight :size="14" /></Link></div>
        </div>
        <nav v-if="orders?.links?.length > 3" class="pagination" aria-label="Purchase history pagination">
          <Link v-for="link in orders.links" :key="link.label" :href="link.url || '#'" :class="['pagination-link', { active: link.active, disabled: !link.url }]" v-html="link.label" preserve-scroll />
        </nav>
      </section>
    </main>
  </div>
</template>
