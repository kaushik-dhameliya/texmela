<script setup>
import { Link, useForm, usePage } from '@inertiajs/vue3'
import { ArrowLeft, KeyRound, ShieldCheck } from 'lucide-vue-next'
import DashboardSidebar from '../../Components/DashboardSidebar.vue'

const props = defineProps({ role: { type: String, default: 'buyer' } })
const page = usePage()
const form = useForm({ current_password: '', password: '', password_confirmation: '' })
const submit = () => form.post('/account/password', { preserveScroll: true, onSuccess: () => form.reset() })
</script>

<template>
    <div class="dashboard-shell">
        <DashboardSidebar :role="props.role" current="security" />
        <main class="dashboard-main narrow">
            <div class="eyebrow"><ShieldCheck :size="15" /> ACCOUNT SECURITY</div>
            <h1>Protect your <em>account.</em></h1>
            <p class="muted">Update the password used for your TexMela buyer or vendor account.</p>
            <form class="upload-form password-card" @submit.prevent="submit" novalidate>
                <div v-if="page.props.flash?.success" class="auth-success-summary">{{ page.props.flash.success }}</div>
                <div v-if="Object.keys(form.errors).length" class="auth-error-summary">Please check the highlighted fields and try again.</div>
                <label :class="{ 'has-field-error': form.errors.current_password }">Current password<input v-model="form.current_password" type="password" autocomplete="current-password" :aria-invalid="!!form.errors.current_password" /><span v-if="form.errors.current_password" class="auth-field-error">{{ form.errors.current_password }}</span></label>
                <label :class="{ 'has-field-error': form.errors.password }">New password<input v-model="form.password" type="password" autocomplete="new-password" :aria-invalid="!!form.errors.password" /><span v-if="form.errors.password" class="auth-field-error">{{ form.errors.password }}</span></label>
                <label :class="{ 'has-field-error': form.errors.password_confirmation }">Confirm new password<input v-model="form.password_confirmation" type="password" autocomplete="new-password" :aria-invalid="!!form.errors.password_confirmation" /><span v-if="form.errors.password_confirmation" class="auth-field-error">{{ form.errors.password_confirmation }}</span></label>
                <div class="password-actions"><Link href="/dashboard" class="text-link"><ArrowLeft :size="15" /> Back to dashboard</Link><button class="button" :disabled="form.processing"><KeyRound :size="16" /> {{ form.processing ? 'Updating...' : 'Update password' }}</button></div>
            </form>
        </main>
    </div>
</template>
