<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import { Mail, ShieldCheck } from 'lucide-vue-next';
import { computed } from 'vue';
import PublicLayout from '../Components/PublicLayout.vue'
import SeoHead from '../Components/SeoHead.vue';

const props = defineProps({ page: Object });
const infoSchema = computed(() => ({
    '@type': 'WebPage',
    name: props.page?.title,
    description: props.page?.intro,
    url: `/${props.page?.slug || ''}`,
}));

const contactForm = useForm({
    name: '',
    phone: '',
    email: '',
    message: '',
});

const submitContact = () => {
    contactForm.post('/contact', {
        preserveScroll: true,
        onSuccess: () => contactForm.reset(),
    });
};
</script>

<template>
    <PublicLayout>
        <SeoHead :title="page.title" :description="page.intro" :canonical="`/${page.slug}`" :schema="infoSchema" />

        <main class="shell info-page">
            <div class="eyebrow">
                <ShieldCheck :size="15" /> {{ page.eyebrow }}
            </div>
            <h1>{{ page.title }}</h1>
            <p class="info-intro">{{ page.intro }}</p>
            <section v-if="page.title === 'Talk to our team.'" class="contact-form-card">
                <div class="contact-form-heading">
                    <div>
                        <span class="info-form-eyebrow">SEND A MESSAGE</span>
                        <h2>How can we help?</h2>
                        <p>Share a few details and our support team will get back to you.</p>
                    </div>
                    <Mail :size="22" />
                </div>
                <form class="contact-form" @submit.prevent="submitContact" novalidate>
                    <div class="contact-form-grid">
                        <label class="contact-field">
                            <span>Name <b>*</b></span>
                            <input v-model="contactForm.name" type="text" name="name" autocomplete="name"
                                placeholder="Your name" required />
                            <small v-if="contactForm.errors.name" class="contact-field-error">{{ contactForm.errors.name
                                }}</small>
                        </label>
                        <label class="contact-field">
                            <span>Contact number <b>*</b></span>
                            <input v-model="contactForm.phone" type="tel" name="phone" autocomplete="tel"
                                placeholder="Your phone number" required />
                            <small v-if="contactForm.errors.phone" class="contact-field-error">{{
                                contactForm.errors.phone }}</small>
                        </label>
                        <label class="contact-field contact-field-wide">
                            <span>Email <em>(optional)</em></span>
                            <input v-model="contactForm.email" type="email" name="email" autocomplete="email"
                                placeholder="you@example.com" />
                            <small v-if="contactForm.errors.email" class="contact-field-error">{{
                                contactForm.errors.email }}</small>
                        </label>
                        <label class="contact-field contact-field-wide">
                            <span>Message <em>(optional)</em></span>
                            <textarea v-model="contactForm.message" name="message" rows="5"
                                placeholder="Tell us how we can help..."></textarea>
                            <small v-if="contactForm.errors.message" class="contact-field-error">{{
                                contactForm.errors.message }}</small>
                        </label>
                    </div>
                    <div class="contact-form-footer">
                        <p v-if="contactForm.recentlySuccessful" class="contact-form-success" role="status">Thanks for
                            reaching out. We will get back to you soon.</p>
                        <button class="button" type="submit" :disabled="contactForm.processing">
                            {{ contactForm.processing ? 'Sending...' : 'Send message' }}
                            <Mail :size="16" />
                        </button>
                    </div>
                </form>
            </section>
            <section class="info-sections">
                <article v-for="section in page.sections" :key="section.title" class="info-card">
                    <h2>{{ section.title }}</h2>
                    <template v-if="section.title !== 'Email'">
                        <p v-for="paragraph in section.paragraphs" :key="paragraph">{{ paragraph }}</p>
                        <p v-if="section.body">{{ section.body }}</p>
                        <ul v-if="section.items" class="info-list">
                            <li v-for="item in section.items" :key="item">{{ item }}</li>
                        </ul>
                        <p v-if="section.after">{{ section.after }}</p>
                    </template>
                    <a v-else href="mailto:support@texmela.com" class="contact-email">
                        <Mail :size="16" /> {{ section.body }}
                    </a>
                </article>
            </section>
            <Link href="/contact" class="button" v-if="page.title !== 'Talk to our team.'">Have a question? Contact us
                <Mail :size="16" />
            </Link>
        </main>
    </PublicLayout>
</template>
