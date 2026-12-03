<script setup>
import { Link, useForm, usePage } from '@inertiajs/vue3'
import PublicLayout from '../../Components/PublicLayout.vue'
import SeoHead from '../../Components/SeoHead.vue'

const page = usePage()
const form = useForm({ email: '', password: '', remember: false })
const submit = () => form.post('/login', { preserveScroll: true })
</script>

<template>
    <PublicLayout>
        <SeoHead title="Sign in" noindex />
        <div class="auth-page">
            <div class="auth-card">
                <Link href="/" class="brand auth-brand"><img :src="'/image/logo.png'" alt="TexMela" class="stichhead-logo-image auth-brand-logo" /></Link>
                <div class="eyebrow">WELCOME BACK</div>
                <h1>Sign in to your studio.</h1>
                <p class="muted">Access your designs, orders and earnings.</p>
                <div v-if="page.props.flash?.success" class="auth-success-summary">{{ page.props.flash.success }}</div>
                <div v-if="Object.keys(form.errors).length" class="auth-error-summary">Please check the highlighted fields and try again.</div>
                <form @submit.prevent="submit" novalidate>
                    <label :class="{ 'has-field-error': form.errors.email }">Email<input v-model="form.email" type="email" autocomplete="email" :aria-invalid="!!form.errors.email" /><span v-if="form.errors.email" class="auth-field-error">{{ form.errors.email }}</span></label>
                    <label :class="{ 'has-field-error': form.errors.password }">Password<input v-model="form.password" type="password" autocomplete="current-password" :aria-invalid="!!form.errors.password" /><span v-if="form.errors.password" class="auth-field-error">{{ form.errors.password }}</span><Link href="/forgot-password" class="forgot-password-link">Forgot password?</Link></label>
                    <button class="button full" :disabled="form.processing">{{ form.processing ? 'Signing in...' : 'Sign in' }}</button>
                </form>
                <p class="auth-foot">New here? <Link href="/register">Create an account</Link></p>
            </div>
        </div>
    </PublicLayout>
</template>
