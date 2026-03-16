<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    reviews: Object
});

const form = useForm({});

const approveReview = (id) => {
    form.patch(route('admin.reviews.approve', id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Manage Reviews" />
    <AuthenticatedLayout>
        
        <template #header>
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <Link :href="route('admin.dashboard')" class="text-muted text-decoration-none small mb-1 d-block"><i class="bi bi-arrow-left me-1"></i> Back to Dashboard</Link>
                    <h2 class="h4 fw-bold text-dark mb-0">Platform Reviews</h2>
                </div>
            </div>
        </template>

        <div class="row">
            <div class="col-lg-12">
                
                <div v-if="$page.props.flash?.success" class="alert alert-success border-0 rounded-4 shadow-sm mb-4">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ $page.props.flash.success }}
                </div>

                <div v-if="reviews.data.length === 0" class="card border-0 shadow-sm rounded-4 text-center p-5">
                    <div class="card-body py-5">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="bi bi-star text-muted fs-1"></i>
                        </div>
                        <h4 class="fw-bold">No reviews found</h4>
                        <p class="text-muted">There are currenty no submitted reviews on the platform.</p>
                    </div>
                </div>

                <div v-else class="card border-0 shadow-sm rounded-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th scope="col" class="border-0 ps-4 py-3 text-muted fw-bold">Company</th>
                                    <th scope="col" class="border-0 py-3 text-muted fw-bold">Reviewer</th>
                                    <th scope="col" class="border-0 py-3 text-muted fw-bold">Rating</th>
                                    <th scope="col" class="border-0 py-3 text-muted fw-bold">Comment</th>
                                    <th scope="col" class="border-0 py-3 text-muted fw-bold">Date</th>
                                    <th scope="col" class="border-0 pe-4 py-3 text-muted fw-bold text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="review in reviews.data" :key="review.id">
                                    <td class="ps-4 py-3">
                                        <div class="fw-bold text-dark"><i class="bi bi-building me-1 text-muted"></i> {{ review.company.name }}</div>
                                    </td>
                                    <td class="py-3">
                                        <div class="text-dark fw-medium">{{ review.reviewer.name }}</div>
                                        <div class="small text-muted">{{ review.reviewer.email }}</div>
                                    </td>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center text-warning">
                                            <i v-for="n in 5" :key="n" class="bi" :class="n <= review.rating ? 'bi-star-fill' : 'bi-star'"></i>
                                            <span class="ms-2 text-dark fw-bold">{{ review.rating }}/5</span>
                                        </div>
                                    </td>
                                    <td class="py-3" style="max-width: 300px;">
                                        <p class="mb-0 text-truncate text-muted small" :title="review.comment">
                                            {{ review.comment }}
                                        </p>
                                    </td>
                                    <td class="py-3 text-muted small">
                                        {{ new Date(review.created_at).toLocaleDateString() }}
                                    </td>
                                    <td class="pe-4 py-3 border-start-0 text-end">
                                        <button v-if="!review.is_approved" @click="approveReview(review.id)" class="btn btn-success btn-sm rounded-pill px-3 shadow-sm fw-bold">
                                            <i class="bi bi-check-lg me-1"></i> Approve
                                        </button>
                                        <span v-else class="badge bg-light text-success border border-success px-3 py-2 rounded-pill"><i class="bi bi-check-circle-fill me-1"></i> Approved</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="card-footer bg-white border-0 p-4" v-if="reviews.links.length > 3">
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-sm justify-content-end mb-0">
                                <li class="page-item" v-for="(link, index) in reviews.links" :key="index" :class="{ 'active': link.active, 'disabled': !link.url }">
                                    <Link class="page-link shadow-none rounded mx-1" :href="link.url" v-html="link.label"></Link>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>

            </div>
        </div>

    </AuthenticatedLayout>
</template>
