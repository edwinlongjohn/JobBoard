<script setup>
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const passwordInput = ref(null);
const currentPasswordInput = ref(null);

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const updatePassword = () => {
    form.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
        onError: () => {
            if (form.errors.password) {
                form.reset('password', 'password_confirmation');
                passwordInput.value.focus();
            }
            if (form.errors.current_password) {
                form.reset('current_password');
                currentPasswordInput.value.focus();
            }
        },
    });
};
</script>

<template>
    <section>
        <header class="mb-4 text-start">
            <h4 class="fw-bold text-dark mb-1">Update Password</h4>
            <p class="text-muted small">Ensure your account is using a long, random password to stay secure.</p>
        </header>

        <form @submit.prevent="updatePassword">
            <div class="mb-4">
                <label for="current_password" class="form-label fw-bold small text-muted text-uppercase tracking-wider">Current Password</label>
                <input id="current_password" ref="currentPasswordInput" type="password" class="form-control form-control-lg bg-light border-0" :class="{'is-invalid': form.errors.current_password}" v-model="form.current_password" autocomplete="current-password" placeholder="••••••••">
                <div class="invalid-feedback">{{ form.errors.current_password }}</div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-bold small text-muted text-uppercase tracking-wider">New Password</label>
                <input id="password" ref="passwordInput" type="password" class="form-control form-control-lg bg-light border-0" :class="{'is-invalid': form.errors.password}" v-model="form.password" autocomplete="new-password" placeholder="••••••••">
                <div class="invalid-feedback">{{ form.errors.password }}</div>
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label fw-bold small text-muted text-uppercase tracking-wider">Confirm Password</label>
                <input id="password_confirmation" type="password" class="form-control form-control-lg bg-light border-0" :class="{'is-invalid': form.errors.password_confirmation}" v-model="form.password_confirmation" autocomplete="new-password" placeholder="••••••••">
                <div class="invalid-feedback">{{ form.errors.password_confirmation }}</div>
            </div>

            <div class="d-flex align-items-center gap-3 mt-5">
                <button type="submit" class="btn btn-dark px-4 fw-bold rounded-pill" :disabled="form.processing">
                    <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                    Update Password <i class="bi bi-shield-lock ms-2" v-if="!form.processing"></i>
                </button>

                <Transition
                    enter-active-class="fade"
                    enter-from-class="opacity-0"
                    leave-active-class="fade"
                    leave-to-class="opacity-0"
                >
                    <span v-if="form.recentlySuccessful" class="text-success small fw-bold">
                        <i class="bi bi-check-circle-fill me-1"></i> Secured.
                    </span>
                </Transition>
            </div>
        </form>
    </section>
</template>
