<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    application: Object
});
</script>

<template>
    <Head :title="`Application Status - ${application.job.title}`" />
    <AuthenticatedLayout>
        
        <template #header>
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <Link :href="route('applications.seeker')" class="text-muted text-decoration-none small mb-1 d-block"><i class="bi bi-arrow-left me-1"></i> Back to My Applications</Link>
                    <h2 class="h4 fw-bold text-dark mb-0">Application Details</h2>
                </div>
            </div>
        </template>

        <div class="row g-4">
            <div class="col-lg-8">
                <!-- Job Overview -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-md-center flex-column flex-md-row justify-content-between mb-4 gap-3">
                            <div>
                                <h4 class="fw-bold mb-1">{{ application.job.title }}</h4>
                                <div class="text-muted"><i class="bi bi-building me-1"></i> {{ application.job.employer.name }} &bull; <i class="bi bi-geo-alt me-1"></i> {{ application.job.location }}</div>
                            </div>
                            <Link :href="route('jobs.show', application.job_id)" class="btn btn-outline-primary rounded-pill px-3 shadow-sm flex-shrink-0"><i class="bi bi-box-arrow-up-right me-1"></i> View Job Post</Link>
                            <Link
                                v-if="application.status === 'pending'"
                                :href="route('applications.edit', application.id)"
                                class="btn btn-warning rounded-pill px-3 shadow-sm flex-shrink-0 fw-semibold"
                            >
                                <i class="bi bi-pencil me-1"></i> Edit Application
                            </Link>
                        </div>
                        
                        <hr class="text-muted">

                        <h6 class="fw-bold mb-3 mt-4">Your Application Content</h6>
                        
                        <div class="p-3 bg-light rounded-4 mb-4">
                            <h6 class="small fw-bold text-uppercase text-muted mb-2">Cover Letter</h6>
                            <p class="mb-0 text-dark" style="white-space: pre-wrap;" v-if="application.cover_letter">{{ application.cover_letter }}</p>
                            <p class="mb-0 text-muted fst-italic" v-else>No cover letter provided.</p>
                        </div>
                        
                        <div class="p-3 bg-light rounded-4 d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-file-earmark-pdf fs-3 text-danger"></i>
                                <div>
                                    <div class="fw-medium text-dark">Resume / CV Document</div>
                                    <div class="small text-muted" v-if="application.resume_path">Attached to this application</div>
                                    <div class="small text-muted" v-else>No resume attached</div>
                                </div>
                            </div>
                            <a v-if="application.resume_path" :href="'/storage/' + application.resume_path" target="_blank" class="btn btn-light btn-sm rounded-pill px-3 fw-medium text-dark shadow-sm border"><i class="bi bi-download me-1"></i> View File</a>
                        </div>
                        
                        <div class="mt-4 pt-3 text-muted small border-top">
                            Applied on: {{ new Date(application.created_at).toLocaleDateString() }} at {{ new Date(application.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Status & Feedback Panel -->
                <div class="card border-0 shadow-sm rounded-4 position-sticky" style="top: 20px;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Application Status</h5>
                        
                        <div class="d-flex align-items-center gap-3 mb-4 p-3 bg-light rounded-4 border">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm" style="width: 50px; height: 50px;" :class="{
                                'bg-warning text-dark': application.status === 'pending',
                                'bg-info text-white': application.status === 'reviewed',
                                'bg-success text-white': application.status === 'accepted',
                                'bg-danger text-white': application.status === 'rejected'
                            }">
                                <i class="bi fs-4" :class="{
                                    'bi-hourglass-split': application.status === 'pending',
                                    'bi-eye': application.status === 'reviewed',
                                    'bi-check-lg': application.status === 'accepted',
                                    'bi-x-lg': application.status === 'rejected'
                                }"></i>
                            </div>
                            <div>
                                <div class="text-uppercase fw-bold small text-muted mb-1">Current Status</div>
                                <h5 class="fw-bold mb-0 text-dark">{{ application.status.charAt(0).toUpperCase() + application.status.slice(1) }}</h5>
                            </div>
                        </div>

                        <div class="mb-2">
                            <h6 class="fw-bold mb-3 d-flex align-items-center"><i class="bi bi-chat-left-text me-2 text-primary"></i> Message from Employer</h6>
                            
                            <div v-if="application.feedback" class="p-3 bg-light rounded-4 position-relative">
                                <!-- Tail of the chat bubble -->
                                <div class="position-absolute" style="top: -8px; left: 20px; border-left: 10px solid transparent; border-right: 10px solid transparent; border-bottom: 10px solid #f8f9fa;"></div>
                                
                                <p class="mb-0 text-dark" style="white-space: pre-wrap;">{{ application.feedback }}</p>
                            </div>
                            
                            <div v-else class="text-center p-4 bg-light rounded-4 border-dashed">
                                <i class="bi bi-mic-mute text-muted fs-2 mb-2 d-block"></i>
                                <p class="mb-0 text-muted small">No feedback or messages have been provided by the employer yet.</p>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>

    </AuthenticatedLayout>
</template>

<style scoped>
.border-dashed {
    border: 1px dashed #dee2e6;
}
</style>
