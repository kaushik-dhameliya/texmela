<script setup>
import { Link, useForm } from '@inertiajs/vue3'
import PublicLayout from '../../Components/PublicLayout.vue'
import SeoHead from '../../Components/SeoHead.vue'

const props = defineProps({ selectedRole: String })

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    role: props.selectedRole || 'buyer',
})

const submit = () => form.post('/register', { preserveScroll: true })
</script>

<template>
    <PublicLayout>
        <SeoHead title="Create your account" noindex />
        <div class="auth-page">
            <div class="auth-card">
                <Link href="/" class="brand auth-brand"><img :src="'/image/logo.png'" alt="TexMela" class="stichhead-logo-image auth-brand-logo" /></Link>
                <div class="eyebrow">JOIN THE COMMUNITY</div>
                <h1>Start creating.</h1>
                <p class="muted">Buy beautiful files or grow your design studio.</p>

                <div v-if="Object.keys(form.errors).length" class="auth-error-summary">Please check the highlighted fields and try again.</div>

                <form @submit.prevent="submit" novalidate>
                    <label :class="{ 'has-field-error': form.errors.name }">
                        Your name
                        <input v-model="form.name" autocomplete="name" :aria-invalid="!!form.errors.name" />
                        <span v-if="form.errors.name" class="auth-field-error">{{ form.errors.name }}</span>
                    </label>

                    <label :class="{ 'has-field-error': form.errors.email }">
                        Email
                        <input v-model="form.email" type="email" autocomplete="email" :aria-invalid="!!form.errors.email" />
                        <span v-if="form.errors.email" class="auth-field-error">{{ form.errors.email }}</span>
                    </label>

                    <label :class="{ 'has-field-error': form.errors.password }">
                        Password
                        <input v-model="form.password" type="password" autocomplete="new-password" :aria-invalid="!!form.errors.password" />
                        <span v-if="form.errors.password" class="auth-field-error">{{ form.errors.password }}</span>
                    </label>

                    <label :class="{ 'has-field-error': form.errors.password_confirmation }">
                        Confirm password
                        <input v-model="form.password_confirmation" type="password" autocomplete="new-password" :aria-invalid="!!form.errors.password_confirmation" />
                        <span v-if="form.errors.password_confirmation" class="auth-field-error">{{ form.errors.password_confirmation }}</span>
                    </label>

                    <div class="role-options">
                        <button type="button" :class="{ active: form.role === 'buyer' }" @click="form.role = 'buyer'">I want to buy</button>
                        <button type="button" :class="{ active: form.role === 'vendor' }" @click="form.role = 'vendor'">I want to sell</button>
                    </div>
                    <span v-if="form.errors.role" class="auth-field-error auth-role-error">{{ form.errors.role }}</span>

                    <button class="button full" :disabled="form.processing">{{ form.processing ? 'Creating account...' : 'Create account' }}</button>
                </form>

                <p class="auth-foot">Already a member? <Link href="/login">Sign in</Link></p>
            </div>
        </div>
    </PublicLayout>
</template>
