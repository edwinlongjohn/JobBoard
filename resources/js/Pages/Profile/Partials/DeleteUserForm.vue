<script setup>
import { useForm } from '@inertiajs/vue3';
import { nextTick, ref } from 'vue';

const passwordInput = ref(null);

const form = useForm({
    password: '',
});

const confirmUserDeletion = () => {
    // Show Modal logically handled by Bootstrap data-bs-toggle
    nextTick(() => passwordInput.value?.focus());
};

const deleteUser = () => {
    form.delete(route('profile.destroy'), {
        preserveScroll: true,
        onSuccess: () => {
            // Document modal backdrop removal if necessary
            document.querySelector('.modal-backdrop')?.remove();
            document.body.classList.remove('modal-open');
        },
        onError: () => passwordInput.value.focus(),
        onFinish: () => form.reset(),
    });
};

const closeModal = () => {
    form.clearErrors();
    form.reset();
};
</script>

<template>
    <section class="space-y-6">
        <header class="mb-4 text-start">
            <h4 class="fw-bold text-danger mb-1">Delete Account</h4>
            <div class="alert alert-danger border-0 small py-3 mt-3 d-flex mb-0">
                <i class="bi bi-exclamation-octagon-fill me-3 fs-3"></i>
                <div>Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.</div>
            </div>
        </header>

        <button class="btn btn-outline-danger btn-lg fw-bold rounded-pill text-uppercase tracking-wider px-4 mt-3" data-bs-toggle="modal" data-bs-target="#confirmDeletionModal" @click="confirmUserDeletion">
            <i class="bi bi-trash3 me-2"></i> Delete Account
        </button>

        <!-- Bootstrap Modal -->
        <div class="modal fade" id="confirmDeletionModal" tabindex="-1" aria-labelledby="confirmDeletionModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4">
                    <div class="modal-header bg-danger text-white border-0 py-3 rounded-top-4">
                        <h5 class="modal-title fw-bold" id="confirmDeletionModalLabel">
                            <i class="bi bi-shield-exclamation me-2"></i>Confirm Deletion
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" @click="closeModal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <p class="text-muted small mb-4">
                            Are you sure you want to delete your account? Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.
                        </p>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-bold small text-muted text-uppercase tracking-wider">Password</label>
                            <input
                                id="password"
                                ref="passwordInput"
                                v-model="form.password"
                                type="password"
                                class="form-control form-control-lg bg-light border-0"
                                :class="{ 'is-invalid': form.errors.password }"
                                placeholder="Enter your password to confirm"
                                @keyup.enter="deleteUser"
                            />
                            <div class="invalid-feedback">{{ form.errors.password }}</div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 bg-light p-3 rounded-bottom-4">
                        <button type="button" class="btn btn-secondary fw-bold rounded-pill px-4" data-bs-dismiss="modal" @click="closeModal">Cancel</button>
                        <button type="button" class="btn btn-danger fw-bold rounded-pill px-4" :class="{ 'opacity-50': form.processing }" :disabled="form.processing" @click="deleteUser">
                            <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                            Permanently Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
