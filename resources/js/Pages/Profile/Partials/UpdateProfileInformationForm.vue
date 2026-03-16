<script setup>
import { Link, useForm, usePage } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const user = usePage().props.auth.user;

const form = useForm({
    name: user.name,
    email: user.email,
});
</script>

<template>
    <section>
        <header class="mb-4 text-start">
            <h4 class="fw-bold text-dark mb-1">Profile Information</h4>
            <p class="text-muted small">Update your account's profile information and email address.</p>
        </header>

        <form @submit.prevent="form.patch(route('profile.update'))">
            <div class="mb-4">
                <label for="name" class="form-label fw-bold small text-muted text-uppercase tracking-wider">Full Name</label>
                <input id="name" type="text" class="form-control form-control-lg bg-light border-0" :class="{'is-invalid': form.errors.name}" v-model="form.name" required autofocus autocomplete="name">
                <div class="invalid-feedback">{{ form.errors.name }}</div>
            </div>

            <div class="mb-4">
                <label for="email" class="form-label fw-bold small text-muted text-uppercase tracking-wider">Email Address</label>
                <input id="email" type="email" class="form-control form-control-lg bg-light border-0" :class="{'is-invalid': form.errors.email}" v-model="form.email" required autocomplete="username">
                <div class="invalid-feedback">{{ form.errors.email }}</div>
            </div>

            <div v-if="mustVerifyEmail && user.email_verified_at === null" class="alert alert-warning border-0 small py-3 mb-4">
                <div class="d-flex w-100 justify-content-between align-items-center">
                    <div>
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Your email address is unverified.
                    </div>
                    <Link
                        :href="route('verification.send')"
                        method="post"
                        as="button"
                        class="btn btn-sm btn-warning fw-bold"
                    >
                        Resend Verification Email
                    </Link>
                </div>

                <div v-show="status === 'verification-link-sent'" class="mt-3 text-success fw-bold">
                    <i class="bi bi-check-circle-fill me-1"></i> A new verification link has been sent to your email address.
                </div>
            </div>

            <div class="d-flex align-items-center gap-3 mt-5">
                <button type="submit" class="btn btn-primary px-4 fw-bold rounded-pill" :disabled="form.processing">
                    <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                    Save Changes
                </button>

                <Transition
                    enter-active-class="fade"
                    enter-from-class="opacity-0"
                    leave-active-class="fade"
                    leave-to-class="opacity-0"
                >
                    <span v-if="form.recentlySuccessful" class="text-success small fw-bold">
                        <i class="bi bi-check-circle-fill me-1"></i> Saved successfully.
                    </span>
                </Transition>
            </div>
        </form>
    </section>
</template>
