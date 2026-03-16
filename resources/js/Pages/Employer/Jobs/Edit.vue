<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    job: Object,
    categories: Array
});

const form = useForm({
    title: props.job.title || '',
    description: props.job.description || '',
    requirements: props.job.requirements || '',
    benefits: props.job.benefits || '',
    salary_range: props.job.salary_range || '',
    location: props.job.location || '',
    job_type: props.job.job_type || 'Full-time',
    deadline: props.job.deadline ? new Date(props.job.deadline).toISOString().split('T')[0] : '',
    category_id: props.job.category_id || '',
    is_active: props.job.is_active,
});

const submit = () => {
    form.put(route('employer.jobs.update', props.job.id));
};
</script>

<template>
    <Head title="Edit Job" />
    <AuthenticatedLayout>
        <template #header>
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <Link :href="route('employer.jobs.index')" class="text-muted text-decoration-none small mb-1 d-block"><i class="bi bi-arrow-left me-1"></i> Back to Jobs</Link>
                    <h2 class="h4 fw-bold text-dark mb-0">Edit Job: {{ job.title }}</h2>
                </div>
            </div>
        </template>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-5">
                        <form @submit.prevent="submit">
                            <h5 class="fw-bold mb-4">Basic Information</h5>
                            
                            <div class="mb-4">
                                <label class="form-label fw-medium text-dark">Job Title <span class="text-danger">*</span></label>
                                <input type="text" v-model="form.title" class="form-control form-control-lg bg-light border-0" :class="{'is-invalid': form.errors.title}" required>
                                <div class="invalid-feedback">{{ form.errors.title }}</div>
                            </div>

                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-medium text-dark">Category <span class="text-danger">*</span></label>
                                    <select v-model="form.category_id" class="form-select form-select-lg bg-light border-0" :class="{'is-invalid': form.errors.category_id}" required>
                                        <option value="" disabled>Select a category</option>
                                        <option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option>
                                    </select>
                                    <div class="invalid-feedback">{{ form.errors.category_id }}</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-medium text-dark">Job Type <span class="text-danger">*</span></label>
                                    <select v-model="form.job_type" class="form-select form-select-lg bg-light border-0" :class="{'is-invalid': form.errors.job_type}" required>
                                        <option value="Full-time">Full-time</option>
                                        <option value="Part-time">Part-time</option>
                                        <option value="Contract">Contract</option>
                                        <option value="Freelance">Freelance</option>
                                        <option value="Internship">Internship</option>
                                    </select>
                                    <div class="invalid-feedback">{{ form.errors.job_type }}</div>
                                </div>
                            </div>

                            <div class="row g-4 mb-5">
                                <div class="col-md-6">
                                    <label class="form-label fw-medium text-dark">Location <span class="text-danger">*</span></label>
                                    <input type="text" v-model="form.location" class="form-control form-control-lg bg-light border-0" :class="{'is-invalid': form.errors.location}" required>
                                    <div class="invalid-feedback">{{ form.errors.location }}</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-medium text-dark">Salary Range</label>
                                    <input type="text" v-model="form.salary_range" class="form-control form-control-lg bg-light border-0" :class="{'is-invalid': form.errors.salary_range}">
                                    <div class="invalid-feedback">{{ form.errors.salary_range }}</div>
                                </div>
                            </div>

                            <h5 class="fw-bold mb-4 border-top pt-4">Job Details</h5>

                            <div class="mb-4">
                                <label class="form-label fw-medium text-dark">Job Description <span class="text-danger">*</span></label>
                                <textarea v-model="form.description" class="form-control form-control-lg bg-light border-0" rows="6" :class="{'is-invalid': form.errors.description}" required></textarea>
                                <div class="invalid-feedback">{{ form.errors.description }}</div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-medium text-dark">Requirements <span class="text-danger">*</span></label>
                                <textarea v-model="form.requirements" class="form-control form-control-lg bg-light border-0" rows="5" :class="{'is-invalid': form.errors.requirements}" required></textarea>
                                <div class="invalid-feedback">{{ form.errors.requirements }}</div>
                            </div>

                            <div class="mb-5">
                                <label class="form-label fw-medium text-dark">Benefits & Perks</label>
                                <textarea v-model="form.benefits" class="form-control form-control-lg bg-light border-0" rows="4" :class="{'is-invalid': form.errors.benefits}"></textarea>
                                <div class="invalid-feedback">{{ form.errors.benefits }}</div>
                            </div>

                            <h5 class="fw-bold mb-4 border-top pt-4">Publication Settings</h5>

                            <div class="row g-4 mb-5">
                                <div class="col-md-6">
                                    <label class="form-label fw-medium text-dark">Application Deadline</label>
                                    <input type="date" v-model="form.deadline" class="form-control form-control-lg bg-light border-0" :class="{'is-invalid': form.errors.deadline}">
                                    <div class="invalid-feedback">{{ form.errors.deadline }}</div>
                                </div>
                                <div class="col-md-6 d-flex align-items-center pt-4">
                                    <div class="form-check form-switch fs-5 w-100">
                                        <input class="form-check-input" type="checkbox" role="switch" id="isActiveEdit" v-model="form.is_active" :value="true">
                                        <label class="form-check-label ms-2 mt-1 fs-6" for="isActiveEdit">Status Active</label>
                                    </div>
                                    <div class="invalid-feedback d-block" v-if="form.errors.is_active">{{ form.errors.is_active }}</div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-3 pt-4 border-top">
                                <Link :href="route('employer.jobs.index')" class="btn btn-light btn-lg fw-bold rounded-pill px-4">Cancel</Link>
                                <button type="submit" class="btn btn-primary btn-lg fw-bold rounded-pill px-5 shadow-sm" :disabled="form.processing">
                                    <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                    Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
