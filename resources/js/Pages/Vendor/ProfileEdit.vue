<script setup>
import DashboardSidebar from '../../Components/DashboardSidebar.vue';
import { computed } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Landmark, ShieldCheck, Upload } from 'lucide-vue-next';

const props = defineProps({ profile: Object, latestKyc: Object, isLocked: Boolean });
const kycRequired = !props.latestKyc || props.profile?.kyc_status === 'rejected';
const profileLocked = computed(() => props.isLocked || (props.profile?.kyc_status === 'approved' && !props.profile?.profile_unlocked));
const unlockRequested = computed(() => Boolean(props.profile?.unlock_requested_at));

const form = useForm({
    store_name: props.profile?.store_name || '',
    bio: props.profile?.bio || '',
    phone: props.profile?.phone || '',
    pan_number: props.profile?.pan_number || '',
    gst_number: props.profile?.gst_number || '',
    bank_account_name: props.profile?.bank_account_name || '',
    bank_account_number: props.profile?.bank_account_number || '',
    bank_ifsc: props.profile?.bank_ifsc || '',
    bank_name: props.profile?.bank_name || '',
    document_type: props.latestKyc?.document_type || 'pan',
    document_number: props.latestKyc?.document_number || props.profile?.pan_number || '',
    document_file: null,
});

const submit = () => form.post('/vendor/profile', { forceFormData: true });
const requestUnlock = () => router.post('/vendor/profile/unlock-request');
</script>

<template>
    <div class="dashboard-shell">
        <DashboardSidebar role="vendor" current="profile" />

        <main class="dashboard-main narrow">
            <div class="eyebrow">PAYOUT & VERIFICATION</div>
            <h1>Set up your <em>studio.</em></h1>
            <p class="muted">Add your legal, bank and KYC details. Admin approval is required before withdrawals.</p>

            <div v-if="profileLocked" class="approval-banner pending">
                <ShieldCheck :size="18" />
                <div>
                    <b>KYC-approved profile is locked</b>
                    <span v-if="unlockRequested">Your unlock request is with the admin team.</span>
                    <span v-else>Contact the admin team if you need to change these verified details.</span>
                </div>
                <button v-if="!unlockRequested" type="button" class="button" @click="requestUnlock">
                    Request unlock
                </button>
            </div>

            <div v-if="profile?.kyc_status === 'approved'" class="stat-card bank-details-card">
                <div class="dash-section-head">
                    <div><span>Approved payout bank details</span><small><ShieldCheck :size="13" /> Verified by admin</small></div>
                    <Landmark :size="20" />
                </div>
                <div class="form-grid">
                    <div><small>Account holder</small><b>{{ profile.bank_account_name }}</b></div>
                    <div><small>Bank name</small><b>{{ profile.bank_name }}</b></div>
                    <div><small>Account number</small><b>{{ profile.bank_account_number }}</b></div>
                    <div><small>IFSC code</small><b>{{ profile.bank_ifsc }}</b></div>
                </div>
            </div>

            <form class="upload-form" @submit.prevent="submit">
                <fieldset :disabled="profileLocked">
                    <h3>Studio details</h3>
                    <label>Store name<input v-model="form.store_name" /></label>
                    <label>Phone<input v-model="form.phone" /></label>
                    <label>Bio<textarea v-model="form.bio" rows="3"></textarea></label>

                    <h3 class="form-heading"><ShieldCheck :size="17" /> KYC details</h3>
                    <div class="form-grid">
                        <label>
                            PAN number
                            <input v-model="form.pan_number" autocomplete="off" />
                            <small v-if="form.errors.pan_number" class="form-error">{{ form.errors.pan_number }}</small>
                        </label>
                        <label>
                            GST number <span class="muted">(optional)</span>
                            <input v-model="form.gst_number" autocomplete="off" />
                            <small v-if="form.errors.gst_number" class="form-error">{{ form.errors.gst_number }}</small>
                        </label>
                    </div>

                    <div class="form-grid">
                        <label>
                            Document type
                            <select v-model="form.document_type">
                                <option value="pan">PAN card</option>
                                <option value="aadhaar">Aadhaar card</option>
                                <option value="gst">GST certificate</option>
                                <option value="bank_proof">Bank proof</option>
                            </select>
                        </label>
                        <label>
                            Document number
                            <input v-model="form.document_number" />
                            <small v-if="form.errors.document_number" class="form-error">{{ form.errors.document_number }}</small>
                        </label>
                    </div>

                    <label class="file-drop">
                        <Upload :size="18" /> Replace KYC document
                        <span v-if="kycRequired">(required)</span>
                        <span v-else>(optional)</span>
                        <input type="file" accept=".pdf,.jpg,.jpeg,.png" @change="form.document_file = $event.target.files[0] || null" />
                        <small v-if="form.errors.document_file" class="form-error">{{ form.errors.document_file }}</small>
                    </label>

                    <p v-if="latestKyc" class="muted form-note">
                        Existing {{ latestKyc.document_type.toUpperCase() }} document is on file. Upload a new file only if you need to replace it.
                    </p>

                    <h3 class="form-heading"><Landmark :size="17" /> Bank details</h3>
                    <label>Account holder name<input v-model="form.bank_account_name" /></label>
                    <div class="form-grid">
                        <label>Account number<input v-model="form.bank_account_number" /></label>
                        <label>IFSC code<input v-model="form.bank_ifsc" /></label>
                    </div>
                    <label>Bank name<input v-model="form.bank_name" /></label>

                    <button class="button" :disabled="form.processing">
                        Submit for verification <ShieldCheck :size="16" />
                    </button>
                </fieldset>

                <div v-if="Object.keys(form.errors).length" class="form-error">
                    <strong>Please correct the following:</strong>
                    <ul>
                        <li v-for="(error, field) in form.errors" :key="field">{{ error }}</li>
                    </ul>
                </div>
            </form>
        </main>
    </div>
</template>
