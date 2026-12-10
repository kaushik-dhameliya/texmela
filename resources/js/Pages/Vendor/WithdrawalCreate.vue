<script setup>
import DashboardSidebar from '../../Components/DashboardSidebar.vue';
import { useForm } from '@inertiajs/vue3';
import { ArrowLeft, Landmark, ShieldCheck, Wallet } from 'lucide-vue-next';

const props = defineProps({ wallet: Object, profile: Object, approvedBankDetails: Object, minimumWithdrawalBalance: Number });
const form = useForm({ amount: '' });
const submit = () => form.post('/vendor/withdrawals');
</script>

<template>
    <div class="dashboard-shell">
        <DashboardSidebar role="vendor" current="payouts" />
        <main class="dashboard-main narrow">
            <div class="eyebrow">MANUAL PAYOUTS</div>
            <h1>Request a <em>withdrawal.</em></h1>
            <p class="muted">Admin will review and manually transfer the approved amount to your verified bank account.</p>

            <div v-if="approvedBankDetails" class="stat-card bank-details-card">
                <div class="dash-section-head">
                    <div>
                        <span>Verified payout account</span>
                        <small><ShieldCheck :size="13" /> KYC approved</small>
                    </div>
                    <Landmark :size="20" />
                </div>
                <div class="form-grid">
                    <div><small>Account holder</small><b>{{ approvedBankDetails.bank_account_name }}</b></div>
                    <div><small>Bank name</small><b>{{ approvedBankDetails.bank_name }}</b></div>
                    <div><small>Account number</small><b>{{ approvedBankDetails.bank_account_number }}</b></div>
                    <div><small>IFSC code</small><b>{{ approvedBankDetails.bank_ifsc }}</b></div>
                </div>
            </div>

            <div v-else class="approval-banner pending">
                <ShieldCheck :size="18" />
                <div>
                    <b>Approved bank details required</b>
                    <span>Complete KYC and wait for admin approval before requesting a payout.</span>
                </div>
            </div>

            <div class="upload-form">
                <div class="stat-card">
                    <span>Available balance</span>
                    <b>₹{{ Number(wallet?.balance || 0).toLocaleString() }}</b>
                    <small><Wallet :size="13" /> Withdrawal available after ₹{{ Number(minimumWithdrawalBalance || 0).toLocaleString() }} wallet balance</small>
                </div>
                <div v-if="Number(wallet?.balance || 0) < Number(minimumWithdrawalBalance || 0)" class="form-error">You can request a withdrawal after your wallet reaches ₹{{ Number(minimumWithdrawalBalance || 0).toLocaleString() }}.</div>
                <form @submit.prevent="submit">
                    <label>Amount (INR)<input v-model="form.amount" type="number" min="100" :max="wallet?.balance || 0" placeholder="1000" /></label>
                    <button class="button" :disabled="form.processing || !approvedBankDetails || Number(wallet?.balance || 0) < Number(minimumWithdrawalBalance || 0)">
                        Submit request <ArrowLeft :size="16" style="transform:rotate(180deg)" />
                    </button>
                    <div v-if="form.errors.amount" class="form-error">{{ form.errors.amount }}</div>
                    <div v-if="form.errors.message" class="form-error">{{ form.errors.message }}</div>
                </form>
            </div>
        </main>
    </div>
</template>
