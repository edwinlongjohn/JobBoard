<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    application: Object,
});

const form = useForm({
    cover_letter: props.application.cover_letter ?? '',
    resume: null,
});

const submit = () => {
    form.post(route('applications.update', props.application.id), {
        method: 'patch',
        forceFormData: true,
    });
};
</script>

<template>
    <Head :title="`Edit Application – ${application.job.title}`" />
    <AuthenticatedLayout>

        <template #header>
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <Link :href="route('applications.show', application.id)" class="text-muted text-decoration-none small mb-1 d-block">
                        <i class="bi bi-arrow-left me-1"></i> Back to Application Details
                    </Link>
                    <h2 class="h4 fw-bold text-dark mb-0">Edit Application</h2>
                </div>
            </div>
        </template>

        <div class="row justify-content-center">
            <div class="col-lg-8">

                <!-- Job Overview Banner -->
                <div class="card border-0 shadow-sm rounded-4 mb-4 bg-primary text-white">
                    <div class="card-body p-4 d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-white bg-opacity-25 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px;">
                            <i class="bi bi-briefcase fs-4 text-white"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">{{ application.job.title }}</h5>
                            <div class="opacity-75 small"><i class="bi bi-building me-1"></i>{{ application.job.employer.name }} &bull; <i class="bi bi-geo-alt me-1"></i>{{ application.job.location }}</div>
                        </div>
                    </div>
                </div>

                <!-- Edit Form -->
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">

                        <div v-if="$page.props.flash?.success" class="alert alert-success rounded-3 d-flex align-items-center gap-2 mb-4">
                            <i class="bi bi-check-circle-fill"></i>
                            {{ $page.props.flash.success }}
                        </div>

                        <form @submit.prevent="submit" enctype="multipart/form-data">

                            <!-- Cover Letter -->
                            <div class="mb-4">
                                <label for="cover_letter" class="form-label fw-semibold">Cover Letter</label>
                                <textarea
                                    id="cover_letter"
                                    v-model="form.cover_letter"
                                    class="form-control rounded-3"
                                    :class="{ 'is-invalid': form.errors.cover_letter }"
                                    rows="10"
                                    placeholder="Write your cover letter here..."
                                ></textarea>
                                <div class="invalid-feedback">{{ form.errors.cover_letter }}</div>
                            </div>

                            <!-- Resume Upload -->
                            <div class="mb-4">
                                <label for="resume" class="form-label fw-semibold">Replace Resume / CV <span class="text-muted fw-normal small">(optional)</span></label>

                                <div v-if="application.resume_path" class="p-3 bg-light rounded-3 d-flex align-items-center gap-3 mb-3">
                                    <i class="bi bi-file-earmark-pdf fs-3 text-danger"></i>
                                    <div class="flex-grow-1">
                                        <div class="fw-medium text-dark small">Current Resume Attached</div>
                                        <div class="text-muted small">Upload a new file below to replace it</div>
                                    </div>
                                    <a :href="'/storage/' + application.resume_path" target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                                        <i class="bi bi-eye me-1"></i> View
                                    </a>
                                </div>

                                <input
                                    id="resume"
                                    type="file"
                                    class="form-control rounded-3"
                                    :class="{ 'is-invalid': form.errors.resume }"
                                    accept=".pdf,.doc,.docx"
                                    @change="form.resume = $event.target.files[0]"
                                />
                                <div class="form-text text-muted">Accepted formats: PDF, DOC, DOCX. Max size: 2MB.</div>
                                <div class="invalid-feedback">{{ form.errors.resume }}</div>
                            </div>

                            <!-- Actions -->
                            <div class="d-flex gap-2 justify-content-end pt-2 border-top">
                                <Link :href="route('applications.show', application.id)" class="btn btn-outline-secondary rounded-pill px-4">
                                    Cancel
                                </Link>
                                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold" :disabled="form.processing">
                                    <span v-if="form.processing" class="spinner-border spinner-border-sm me-2" role="status"></span>
                                    <i v-else class="bi bi-check-lg me-2"></i>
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
