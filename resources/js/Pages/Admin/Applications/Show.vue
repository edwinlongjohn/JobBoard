<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    application: Object,
    isOwner: Boolean
});

const form = useForm({
    status: props.application.status,
    feedback: props.application.feedback || ''
});

const submitUpdate = () => {
    form.patch(route('admin.applications.updateStatus', props.application.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head :title="`Application Details - Post ID: ${application.job_id}`" />
    <AuthenticatedLayout>
        <template #header>
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <Link :href="route('admin.applications.index')" class="text-muted text-decoration-none small mb-1 d-block"><i class="bi bi-arrow-left me-1"></i> Back to All Applications</Link>
                    <h2 class="h4 fw-bold text-dark mb-0">Application for {{ application.job.title }}</h2>
                </div>
                <div class="text-end d-none d-md-block">
                    <div class="small fw-bold text-muted text-uppercase mb-1">Employer</div>
                    <div class="fw-medium"><i class="bi bi-building me-1"></i>{{ application.job.employer.name }}</div>
                </div>
            </div>
        </template>

        <div class="row g-4">
            <div class="col-lg-8">
                <!-- Application Content -->
                <div v-if="$page.props.flash?.success" class="alert alert-success border-0 rounded-4 shadow-sm mb-4">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ $page.props.flash.success }}
                </div>
                
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Applicant Information</h5>
                        <div class="d-flex align-items-center gap-3 mb-4 p-3 bg-light rounded-4">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm fs-4 fw-bold" style="width: 60px; height: 60px;">
                                {{ application.user.name.charAt(0).toUpperCase() }}
                            </div>
                            <div>
                                <h4 class="fw-bold text-dark mb-1">{{ application.user.name }}</h4>
                                <div class="text-muted"><i class="bi bi-envelope me-1"></i> {{ application.user.email }}</div>
                            </div>
                        </div>

                        <h6 class="fw-bold mb-3">Cover Letter</h6>
                        <div class="p-3 bg-light rounded-4 mb-4">
                            <p class="mb-0 text-muted" style="white-space: pre-wrap;" v-if="application.cover_letter">{{ application.cover_letter }}</p>
                            <p class="mb-0 text-muted fst-italic" v-else>No cover letter provided.</p>
                        </div>
                        
                        <h6 class="fw-bold mb-3">Resume</h6>
                        <div class="p-3 bg-light rounded-4 d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-file-earmark-pdf fs-3 text-danger"></i>
                                <div>
                                    <div class="fw-medium">Resume Document</div>
                                    <div class="small text-muted" v-if="application.resume_path">PDF/Doc uploaded</div>
                                    <div class="small text-muted" v-else>No resume provided</div>
                                </div>
                            </div>
                            <a v-if="application.resume_path" :href="'/storage/' + application.resume_path" target="_blank" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm"><i class="bi bi-download me-1"></i> Download / View</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Status & Feedback Side -->
                <div class="card border-0 shadow-sm rounded-4 position-sticky" style="top: 20px;">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <h5 class="fw-bold mb-0">Application Status</h5>
                            <span v-if="!isOwner" class="badge bg-secondary rounded-pill">View Only</span>
                        </div>
                        
                        <template v-if="isOwner">
                            <div class="alert alert-info border-0 rounded-3 mb-4 small py-2">
                                <i class="bi bi-info-circle me-1"></i> You posted this job, so you can update this application.
                            </div>
                            <form @submit.prevent="submitUpdate">
                                <div class="mb-3">
                                    <label class="form-label fw-medium text-muted">Current Status</label>
                                    <select class="form-select border-0 bg-light rounded-3 py-2" v-model="form.status" required>
                                        <option value="pending">Pending</option>
                                        <option value="reviewed">Reviewed</option>
                                        <option value="accepted">Accepted</option>
                                        <option value="rejected">Rejected</option>
                                    </select>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-medium text-muted">Feedback to Applicant</label>
                                    <textarea 
                                        class="form-control border-0 bg-light rounded-3 p-3" 
                                        rows="4" 
                                        placeholder="Feedback provided here will be visible to the applicant."
                                        v-model="form.feedback"
                                    ></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 shadow-sm d-flex align-items-center justify-content-center gap-2" :disabled="form.processing">
                                    <span v-if="form.processing" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    <i v-else class="bi bi-save"></i>
                                    Save Updates
                                </button>
                            </form>
                        </template>

                        <template v-else>
                            <div class="mb-4">
                                <div class="fw-medium text-muted mb-2">Current Status</div>
                                <span class="badge rounded-pill px-3 py-2 fs-6" :class="{
                                    'bg-warning text-dark': application.status === 'pending',
                                    'bg-info text-white': application.status === 'reviewed',
                                    'bg-success': application.status === 'accepted',
                                    'bg-danger': application.status === 'rejected'
                                }">
                                    {{ application.status.charAt(0).toUpperCase() + application.status.slice(1) }}
                                </span>
                            </div>

                            <div class="mb-3">
                                <div class="fw-medium text-muted mb-2">Employer Feedback</div>
                                <div class="p-3 bg-light rounded-4">
                                    <p class="mb-0 text-muted" style="white-space: pre-wrap;" v-if="application.feedback">{{ application.feedback }}</p>
                                    <p class="mb-0 text-muted fst-italic small" v-else>No feedback has been provided by the employer yet.</p>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

    </AuthenticatedLayout>
</template>
