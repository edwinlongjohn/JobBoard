<script setup>
import { computed } from 'vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    status: {
        type: String,
    },
});

const form = useForm({});

const submit = () => {
    form.post(route('verification.send'));
};

const verificationLinkSent = computed(
    () => props.status === 'verification-link-sent',
);
</script>

<template>
    <GuestLayout>
        <Head title="Email Verification" />

        <div class="row justify-content-center py-5">
            <div class="col-md-7 col-lg-5 col-xl-4 py-5">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="bg-primary text-white p-4 text-center">
                        <i class="bi bi-envelope-check display-4 mb-2"></i>
                        <h4 class="fw-bold mb-0">Verify Your Email</h4>
                        <p class="text-white-50 small mb-0 mt-1">Almost done! We just need to verify your address.</p>
                    </div>

                    <div class="card-body p-5">
                        <div class="alert alert-info border-0 small py-3 mb-4 d-flex">
                            <i class="bi bi-info-circle-fill me-2 fs-4"></i>
                            <div>Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn't receive the email, we will gladly send you another.</div>
                        </div>

                        <div v-if="verificationLinkSent" class="alert alert-success border-0 small py-3 mb-4 d-flex">
                            <i class="bi bi-check-circle-fill me-2 fs-4"></i>
                            <div>A new verification link has been sent to the email address you provided during registration.</div>
                        </div>

                        <form @submit.prevent="submit">
                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary btn-lg fw-bold rounded-pill text-uppercase tracking-wider shadow-sm" :disabled="form.processing">
                                    <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                    Resend Verification Email <i class="bi bi-send ms-2" v-if="!form.processing"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer bg-light border-0 text-center py-4">
                        <p class="text-muted small mb-0">Wrong account? <Link :href="route('logout')" method="post" as="button" class="btn btn-link p-0 fw-bold text-decoration-none ms-1 hover-primary align-baseline">Log out</Link></p>
                    </div>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>
