<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    password: '',
});

const submit = () => {
    form.post(route('password.confirm'), {
        onFinish: () => form.reset(),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Confirm Password" />

         <div class="row justify-content-center py-5">
            <div class="col-md-7 col-lg-5 col-xl-4 py-5">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="bg-primary text-white p-4 text-center">
                        <i class="bi bi-shield-check display-4 mb-2"></i>
                        <h4 class="fw-bold mb-0">Confirm Password</h4>
                        <p class="text-white-50 small mb-0 mt-1">Please confirm your identity to continue</p>
                    </div>

                    <div class="card-body p-5">
                        <div class="alert alert-warning border-0 small py-3 mb-4 d-flex">
                            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                            <div>This is a secure area of the application. Please confirm your password before continuing.</div>
                        </div>

                        <form @submit.prevent="submit">
                            <div class="mb-4">
                                <label for="password" class="form-label fw-bold small text-muted text-uppercase tracking-wider">Current Password</label>
                                <input id="password" type="password" class="form-control form-control-lg bg-light border-0" :class="{'is-invalid': form.errors.password}" v-model="form.password" required autocomplete="current-password" autofocus placeholder="••••••••">
                                <div class="invalid-feedback">{{ form.errors.password }}</div>
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary btn-lg fw-bold rounded-pill text-uppercase tracking-wider shadow-sm" :disabled="form.processing">
                                    <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                    Confirm <i class="bi bi-shield-lock ms-2" v-if="!form.processing"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>
