<script setup>
import { Link, useForm, usePage } from '@inertiajs/vue3'
import { ArrowLeft, Mail, Send } from 'lucide-vue-next'
import PublicLayout from '../../Components/PublicLayout.vue'
import SeoHead from '../../Components/SeoHead.vue'

const page = usePage()
const form = useForm({ email: '' })
const submit = () => form.post('/forgot-password', { preserveScroll: true })
</script>

<template>
    <PublicLayout>
        <SeoHead title="Forgot password" noindex />
        <div class="auth-page"><div class="auth-card">
            <Link href="/" class="brand auth-brand"><img :src="'/image/logo.png'" alt="TexMela" class="stichhead-logo-image auth-brand-logo" /></Link>
            <div class="eyebrow"><Mail :size="15" /> ACCOUNT RECOVERY</div>
            <h1>Reset your password.</h1>
            <p class="muted">Enter your account email and we will send a secure password reset link.</p>
            <div v-if="page.props.flash?.success" class="auth-success-summary">{{ page.props.flash.success }}</div>
            <div v-if="Object.keys(form.errors).length" class="auth-error-summary">Please check the highlighted fields and try again.</div>
            <form @submit.prevent="submit" novalidate>
                <label :class="{ 'has-field-error': form.errors.email }">Account email<input v-model="form.email" type="email" autocomplete="email" :aria-invalid="!!form.errors.email" /><span v-if="form.errors.email" class="auth-field-error">{{ form.errors.email }}</span></label>
                <button class="button full" :disabled="form.processing"><Send :size="16" /> {{ form.processing ? 'Sending link...' : 'Send reset link' }}</button>
            </form>
            <p class="auth-foot"><Link href="/login"><ArrowLeft :size="14" /> Back to sign in</Link></p>
        </div></div>
    </PublicLayout>
</template>
