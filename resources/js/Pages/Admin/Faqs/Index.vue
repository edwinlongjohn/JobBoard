<script setup>
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Modal } from 'bootstrap';

const props = defineProps({
    faqs: Array
});

// Modal references and states
const faqModal = ref(null);
const isEditing = ref(false);

const form = useForm({
    id: null,
    question: '',
    answer: '',
    category: 'General',
    order_index: 0,
    is_active: true,
});

const openCreateModal = () => {
    isEditing.value = false;
    form.reset();
    form.clearErrors();
    const modal = new Modal(document.getElementById('faqModal'));
    modal.show();
};

const openEditModal = (faq) => {
    isEditing.value = true;
    form.clearErrors();
    form.id = faq.id;
    form.question = faq.question;
    form.answer = faq.answer;
    form.category = faq.category;
    form.order_index = faq.order_index;
    form.is_active = faq.is_active;
    
    const modal = new Modal(document.getElementById('faqModal'));
    modal.show();
};

const closeModal = () => {
    const modalEl = document.getElementById('faqModal');
    const modal = Modal.getInstance(modalEl);
    if (modal) {
        modal.hide();
    }
};

const submitFaq = () => {
    if (isEditing.value) {
        form.put(route('admin.faqs.update', form.id), {
            onSuccess: () => closeModal(),
        });
    } else {
        form.post(route('admin.faqs.store'), {
            onSuccess: () => closeModal(),
        });
    }
};

const deleteFaq = (id) => {
    if (confirm('Are you sure you want to delete this FAQ? This action cannot be undone.')) {
        form.delete(route('admin.faqs.destroy', id), {
            preserveScroll: true
        });
    }
};

const toggleFaqStatus = (faq) => {
    const toggleForm = useForm({
        ...faq,
        is_active: !faq.is_active
    });
    toggleForm.put(route('admin.faqs.update', faq.id), {
        preserveScroll: true
    });
};
</script>

<template>
    <Head title="Admin - FAQs" />
    <AuthenticatedLayout>
        <template #header>
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="h4 fw-bold text-dark mb-0">Manage FAQs</h2>
                <button @click="openCreateModal" class="btn btn-primary rounded-pill px-4 shadow-sm">
                    <i class="bi bi-plus-lg me-1"></i> Add FAQ
                </button>
            </div>
        </template>

        <div class="row">
            <div class="col-lg-12">
                
                <div v-if="$page.props.flash?.success" class="alert alert-success border-0 rounded-4 shadow-sm mb-4">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ $page.props.flash.success }}
                </div>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th scope="col" class="border-0 ps-4 py-3 text-muted fw-bold" style="width: 50px;">Order</th>
                                        <th scope="col" class="border-0 py-3 text-muted fw-bold">Question & Category</th>
                                        <th scope="col" class="border-0 py-3 text-muted fw-bold">Answer Preview</th>
                                        <th scope="col" class="border-0 py-3 text-muted fw-bold">Status</th>
                                        <th scope="col" class="border-0 pe-4 py-3 text-muted fw-bold text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="faq in faqs" :key="faq.id">
                                        <td class="ps-4 py-3 text-center">
                                            <span class="badge bg-secondary rounded-pill px-2">{{ faq.order_index }}</span>
                                        </td>
                                        <td class="py-3">
                                            <div class="fw-bold text-dark mb-1">{{ faq.question }}</div>
                                            <span class="badge bg-light text-dark border">{{ faq.category }}</span>
                                        </td>
                                        <td class="py-3" style="max-width: 300px;">
                                            <p class="mb-0 text-truncate text-muted small" :title="faq.answer">{{ faq.answer }}</p>
                                        </td>
                                        <td class="py-3">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" role="switch" :id="'statusSwitch' + faq.id" :checked="faq.is_active" @change="toggleFaqStatus(faq)">
                                                <label class="form-check-label small" :for="'statusSwitch' + faq.id" :class="faq.is_active ? 'text-success fw-medium' : 'text-danger'">
                                                    {{ faq.is_active ? 'Active' : 'Inactive' }}
                                                </label>
                                            </div>
                                        </td>
                                        <td class="pe-4 py-3 text-end">
                                            <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                                                <button @click="openEditModal(faq)" class="btn btn-light btn-sm text-primary border-end px-3">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                                <button @click="deleteFaq(faq.id)" class="btn btn-light btn-sm text-danger px-3">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr v-if="faqs.length === 0">
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <div class="display-6 mb-3"><i class="bi bi-question-circle"></i></div>
                                            No FAQs found. Add some to help your users!
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- FAQ Modal -->
        <div class="modal fade" id="faqModal" tabindex="-1" aria-labelledby="faqModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
                    <div class="modal-header bg-light border-0">
                        <h5 class="modal-title fw-bold" id="faqModalLabel">{{ isEditing ? 'Edit FAQ' : 'Add New FAQ' }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form @submit.prevent="submitFaq">
                        <div class="modal-body p-4">
                            
                            <div class="mb-3">
                                <label class="form-label fw-medium">Question</label>
                                <input type="text" class="form-control rounded-3" :class="{'is-invalid': form.errors.question}" v-model="form.question" required placeholder="e.g. How do I apply for a job?">
                                <div class="invalid-feedback" v-if="form.errors.question">{{ form.errors.question }}</div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-medium">Answer</label>
                                <textarea class="form-control rounded-3" :class="{'is-invalid': form.errors.answer}" v-model="form.answer" rows="4" required placeholder="Provide a detailed helpful answer..."></textarea>
                                <div class="invalid-feedback" v-if="form.errors.answer">{{ form.errors.answer }}</div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-medium">Category</label>
                                    <input type="text" class="form-control rounded-3" :class="{'is-invalid': form.errors.category}" v-model="form.category" required placeholder="e.g. For Employers, General">
                                    <div class="invalid-feedback" v-if="form.errors.category">{{ form.errors.category }}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-medium">Order Index</label>
                                    <input type="number" class="form-control rounded-3" :class="{'is-invalid': form.errors.order_index}" v-model="form.order_index" required min="0">
                                    <div class="form-text small">Lower numbers appear first.</div>
                                </div>
                            </div>

                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" role="switch" id="activeStatus" v-model="form.is_active">
                                <label class="form-check-label" for="activeStatus">Publish immediately</label>
                            </div>

                        </div>
                        <div class="modal-footer bg-light border-0">
                            <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary rounded-pill px-4" :disabled="form.processing">
                                <span v-if="form.processing" class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                                {{ isEditing ? 'Save Changes' : 'Create FAQ' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </AuthenticatedLayout>
</template>
