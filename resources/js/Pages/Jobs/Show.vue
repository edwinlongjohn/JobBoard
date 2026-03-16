<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { ref } from 'vue';

const props = defineProps({
    job: Object,
    applied:Object,
});

const form = useForm({
    cover_letter: '',
    resume: null,
});

const applicationModalInstance = ref(null);

const apply = () => {
    form.post(route('applications.store', props.job.id), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            // Automatically close modal via bootstrap data-bs-dismiss
        }
    });
};
</script>

<template>
    <Head :title="job.title" />
    <GuestLayout>
        
        <!-- Job Header Banner -->
        <section class="bg-primary text-white pt-5 pb-5">
            <div class="container pt-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-4">
                    <div class="d-flex align-items-center gap-4">
                        <div class="bg-white rounded-4 p-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 90px; height: 90px;">
                            <i class="bi bi-building text-primary fs-1"></i>
                        </div>
                        <div>
                            <h1 class="display-6 fw-bold mb-2">{{ job.title }}</h1>
                            <div class="d-flex flex-wrap gap-3 text-white-50 fs-5 mb-0">
                                <span><i class="bi bi-building me-1"></i> {{ job.employer.name }}</span>
                                <span><i class="bi bi-geo-alt me-1"></i> {{ job.location }}</span>
                                <span><i class="bi bi-clock me-1"></i> Posted {{ new Date(job.created_at).toLocaleDateString() }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-2" v-if="$page.props.auth.user && applied">
                        <button class="btn btn-outline-light btn-lg px-4 rounded-pill border-2"><i class="bi bi-bookmark"></i> Applied</button>
                    </div>
                    <div class="d-flex gap-2" v-else-if="$page.props.auth.user && $page.props.auth.user.id !== job.employer_id && $page.props.auth.user.role !== 'admin'">
                        <button class="btn btn-outline-light btn-lg px-4 rounded-pill border-2"><i class="bi bi-bookmark"></i> Save</button>
                        <button class="btn btn-light text-primary fw-bold btn-lg px-5 rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#applyModal">Apply Now</button>
                    </div>
                    <div class="d-flex gap-2" v-else-if="!$page.props.auth.user">
                        <Link :href="route('login')" class="btn btn-light text-primary fw-bold btn-lg px-5 rounded-pill shadow-sm">Log in to Apply</Link>
                    </div>
                    <div v-else>
                        <span v-if="$page.props.auth.user.id === job.employer_id" class="badge bg-light text-primary fs-6 py-2 px-3 rounded-pill">Employer View</span>
                        <span v-else class="badge bg-light text-primary fs-6 py-2 px-3 rounded-pill">Admin View</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Content -->
        <section class="py-5 bg-light min-vh-100">
            <div class="container">
                <div class="row g-5">
                    
                    <div class="col-lg-8">
                        <div v-if="$page.props.flash?.success" class="alert alert-success border-0 rounded-3 mb-4 d-flex align-items-center shadow-sm">
                            <i class="bi bi-check-circle-fill me-3 fs-4"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Application Submitted!</h6>
                                <p class="mb-0">{{ $page.props.flash.success }}</p>
                            </div>
                        </div>
                        <div v-if="$page.props.flash?.error" class="alert alert-danger border-0 rounded-3 mb-4 shadow-sm">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $page.props.flash.error }}
                        </div>

                        <!-- Job Description -->
                        <div class="card border-0 shadow-sm rounded-4 mb-4">
                            <div class="card-body p-5">
                                <h4 class="fw-bold mb-4 border-bottom pb-3">Job Description</h4>
                                <div class="text-muted lh-lg fs-5" style="white-space: pre-line;">{{ job.description }}</div>
                                
                                <h4 class="fw-bold mt-5 mb-4 border-bottom pb-3">Requirements</h4>
                                <div class="text-muted lh-lg fs-5" style="white-space: pre-line;">{{ job.requirements }}</div>

                                <h4 v-if="job.benefits" class="fw-bold mt-5 mb-4 border-bottom pb-3">Benefits</h4>
                                <div v-if="job.benefits" class="text-muted lh-lg fs-5" style="white-space: pre-line;">{{ job.benefits }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar Info -->
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm rounded-4 mb-4 sticky-top" style="top: 100px; z-index: 10;">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-4">Job Overview</h5>
                                
                                <div class="d-flex align-items-start mb-4">
                                    <div class="bg-primary bg-opacity-10 rounded text-primary p-2 me-3 fs-4"><i class="bi bi-calendar-check"></i></div>
                                    <div>
                                        <h6 class="text-muted mb-1 small fw-bold text-uppercase tracking-wider">Date Posted</h6>
                                        <p class="mb-0 fw-medium text-dark">{{ new Date(job.created_at).toLocaleDateString() }}</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-start mb-4">
                                    <div class="bg-primary bg-opacity-10 rounded text-primary p-2 me-3 fs-4"><i class="bi bi-geo-alt"></i></div>
                                    <div>
                                        <h6 class="text-muted mb-1 small fw-bold text-uppercase tracking-wider">Location</h6>
                                        <p class="mb-0 fw-medium text-dark">{{ job.location }}</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-start mb-4">
                                    <div class="bg-primary bg-opacity-10 rounded text-primary p-2 me-3 fs-4"><i class="bi bi-briefcase"></i></div>
                                    <div>
                                        <h6 class="text-muted mb-1 small fw-bold text-uppercase tracking-wider">Job Type</h6>
                                        <p class="mb-0 fw-medium text-dark">{{ job.job_type }}</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-start mb-4">
                                    <div class="bg-primary bg-opacity-10 rounded text-primary p-2 me-3 fs-4"><i class="bi bi-folder"></i></div>
                                    <div>
                                        <h6 class="text-muted mb-1 small fw-bold text-uppercase tracking-wider">Category</h6>
                                        <p class="mb-0 fw-medium text-dark">{{ job.category?.name }}</p>
                                    </div>
                                </div>
                                <div v-if="job.salary_range" class="d-flex align-items-start mb-4">
                                    <div class="bg-primary bg-opacity-10 rounded text-primary p-2 me-3 fs-4"><i class="bi bi-cash"></i></div>
                                    <div>
                                        <h6 class="text-muted mb-1 small fw-bold text-uppercase tracking-wider">Salary</h6>
                                        <p class="mb-0 fw-medium text-dark">{{ job.salary_range }}</p>
                                    </div>
                                </div>
                                <div v-if="job.deadline" class="d-flex align-items-start mb-4">
                                    <div class="bg-danger bg-opacity-10 rounded text-danger p-2 me-3 fs-4"><i class="bi bi-hourglass-split"></i></div>
                                    <div>
                                        <h6 class="text-muted mb-1 small fw-bold text-uppercase tracking-wider">Deadline</h6>
                                        <p class="mb-0 fw-medium text-danger">{{ new Date(job.deadline).toLocaleDateString() }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Apply Modal -->
        <Teleport to="body">
            <div class="modal fade" id="applyModal" tabindex="-1" aria-labelledby="applyModalLabel" aria-hidden="true" v-if="$page.props.auth.user">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 rounded-4 shadow">
                    <form @submit.prevent="apply" enctype="multipart/form-data">
                        <div class="modal-header border-bottom-0 pt-4 px-4 pb-0">
                            <h4 class="modal-title fw-bold" id="applyModalLabel">Submit Application</h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="d-flex align-items-center bg-light p-3 rounded-3 mb-4">
                                <i class="bi bi-briefcase text-primary fs-3 me-3"></i>
                                <div>
                                    <h5 class="fw-bold mb-0">Applying for {{ job.title }}</h5>
                                    <p class="text-muted mb-0 small">{{ job.employer.name }}</p>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Cover Letter</label>
                                <textarea v-model="form.cover_letter" class="form-control bg-light border-0 py-3" rows="6" placeholder="Introduce yourself and explain why you're a great fit for this role..."></textarea>
                                <div v-if="form.errors.cover_letter" class="text-danger small mt-1">{{ form.errors.cover_letter }}</div>
                            </div>

                            <div class="mb-4 pt-3 border-top">
                                <label class="form-label fw-bold d-flex justify-content-between align-items-center">
                                    Upload Resume (Optional)
                                    <span v-if="$page.props.auth.user.resume_path" class="badge bg-success text-white">Resume Found in Profile</span>
                                </label>
                                <div class="p-4 border border-dashed rounded-3 text-center bg-light" style="border-style: dashed; border-color: #ddd;">
                                    <i class="bi bi-cloud-arrow-up fs-1 text-primary mb-2 d-block"></i>
                                    <p class="text-muted mb-2">Drag & drop your resume here, or <label for="resume-upload" class="text-primary text-decoration-underline text-cursor" style="cursor: pointer;">browse</label></p>
                                    <p class="text-muted small mb-0">PDF, DOC, DOCX up to 2MB. Leave empty to use profile resume.</p>
                                    <input type="file" id="resume-upload" @input="form.resume = $event.target.files[0]" class="d-none" accept=".pdf,.doc,.docx">
                                    <div v-if="form.resume" class="mt-3 text-dark fw-bold bg-white p-2 rounded shadow-sm d-inline-block">
                                        <i class="bi bi-file-earmark-text me-2 text-primary"></i> {{ form.resume.name }}
                                    </div>
                                </div>
                                <div v-if="form.errors.resume" class="text-danger small mt-1">{{ form.errors.resume }}</div>
                            </div>
                        </div>
                        <div class="modal-footer border-top-0 px-4 pb-4 pt-0 justify-content-between">
                            <button type="button" class="btn btn-light fw-bold px-4 rounded-pill" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary btn-lg fw-bold px-5 rounded-pill shadow-sm" :disabled="form.processing">
                                <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                Submit Application <i class="bi bi-rocket-takeoff ms-2" v-if="!form.processing"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            </div>
        </Teleport>

    </GuestLayout>
</template>
