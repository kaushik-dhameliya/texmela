<script setup>
import { Link, useForm } from '@inertiajs/vue3'
import { ArrowLeft, KeyRound } from 'lucide-vue-next'
import PublicLayout from '../../Components/PublicLayout.vue'
import SeoHead from '../../Components/SeoHead.vue'

const props = defineProps({ token: String, email: String })
const form = useForm({ token: props.token || '', email: props.email || '', password: '', password_confirmation: '' })
const submit = () => form.post('/reset-password', { preserveScroll: true })
</script>

<template>
    <PublicLayout>
        <SeoHead title="Reset password" noindex />
        <div class="auth-page"><div class="auth-card">
            <Link href="/" class="brand auth-brand"><img :src="'/image/logo.png'" alt="TexMela" class="stichhead-logo-image auth-brand-logo" /></Link>
            <div class="eyebrow"><KeyRound :size="15" /> SECURE RESET</div>
            <h1>Choose a new password.</h1>
            <p class="muted">Use at least eight characters and keep your new password private.</p>
            <div v-if="Object.keys(form.errors).length" class="auth-error-summary">Please check the highlighted fields and try again.</div>
            <form @submit.prevent="submit" novalidate>
                <label :class="{ 'has-field-error': form.errors.email }">Email<input v-model="form.email" type="email" autocomplete="email" :aria-invalid="!!form.errors.email" /><span v-if="form.errors.email" class="auth-field-error">{{ form.errors.email }}</span></label>
                <label :class="{ 'has-field-error': form.errors.password }">New password<input v-model="form.password" type="password" autocomplete="new-password" :aria-invalid="!!form.errors.password" /><span v-if="form.errors.password" class="auth-field-error">{{ form.errors.password }}</span></label>
                <label :class="{ 'has-field-error': form.errors.password_confirmation }">Confirm new password<input v-model="form.password_confirmation" type="password" autocomplete="new-password" :aria-invalid="!!form.errors.password_confirmation" /><span v-if="form.errors.password_confirmation" class="auth-field-error">{{ form.errors.password_confirmation }}</span></label>
                <button class="button full" :disabled="form.processing">{{ form.processing ? 'Resetting password...' : 'Reset password' }}</button>
            </form>
            <p class="auth-foot"><Link href="/login"><ArrowLeft :size="14" /> Back to sign in</Link></p>
        </div></div>
    </PublicLayout>
</template>
