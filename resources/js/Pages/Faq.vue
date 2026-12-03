<script setup>
import { Link } from '@inertiajs/vue3';
import { ChevronDown, CircleHelp, Mail } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import PublicLayout from '../Components/PublicLayout.vue';
import SeoHead from '../Components/SeoHead.vue';

const props = defineProps({
    faqs: {
        type: Array,
        default: () => [],
    },
});

const openFaq = ref(0);
const faqSchema = computed(() => ({
    '@type': 'FAQPage',
    mainEntity: props.faqs.map((faq) => ({
        '@type': 'Question',
        name: faq.question,
        acceptedAnswer: { '@type': 'Answer', text: faq.answer },
    })),
}));

const toggleFaq = (index) => {
    openFaq.value = openFaq.value === index ? null : index;
};
</script>

<template>
    <PublicLayout>
        <SeoHead title="Frequently Asked Questions" description="Find answers about TexMela digital embroidery designs, downloads, payments, selling and vendor support." canonical="/faq" :schema="faqSchema" />

        <main class="shell faq-page">
            <div class="eyebrow"><CircleHelp :size="15" /> TEXMELA SUPPORT</div>
            <h1>Frequently asked <em>questions.</em></h1>
            <p class="faq-intro">Everything you need to know about buying, selling and using digital embroidery designs on TexMela.</p>

            <section v-if="faqs.length" class="faq-list" aria-label="Frequently asked questions">
                <article v-for="(faq, index) in faqs" :key="faq.id" class="faq-item" :class="{ 'faq-item-open': openFaq === index }">
                    <button class="faq-question" type="button" :aria-expanded="openFaq === index" @click="toggleFaq(index)">
                        <span>{{ faq.question }}</span>
                        <ChevronDown :size="19" />
                    </button>
                    <div v-if="openFaq === index" class="faq-answer">
                        <p>{{ faq.answer }}</p>
                    </div>
                </article>
            </section>

            <section v-else class="faq-empty">
                <CircleHelp :size="26" />
                <h2>Questions are on the way.</h2>
                <p>Our team is preparing helpful answers for the marketplace.</p>
            </section>

            <section class="faq-contact-card">
                <div>
                    <span class="info-form-eyebrow">STILL NEED HELP?</span>
                    <h2>Talk to our support team.</h2>
                    <p>Send us your question and we will help you find the right answer.</p>
                </div>
                <Link href="/contact" class="button">Contact us <Mail :size="16" /></Link>
            </section>
        </main>
    </PublicLayout>
</template>
