<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    contacts: Object
});
</script>

<template>
    <Head title="Contact Messages" />
    <AuthenticatedLayout>
        
        <template #header>
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <Link :href="route('admin.dashboard')" class="text-muted text-decoration-none small mb-1 d-block"><i class="bi bi-arrow-left me-1"></i> Back to Dashboard</Link>
                    <h2 class="h4 fw-bold text-dark mb-0">Inbound Support Messages</h2>
                </div>
            </div>
        </template>

        <div class="row">
            <div class="col-lg-12">

                <div v-if="contacts.data.length === 0" class="card border-0 shadow-sm rounded-4 text-center p-5">
                    <div class="card-body py-5">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="bi bi-envelope-open text-muted fs-1"></i>
                        </div>
                        <h4 class="fw-bold">Inbox is empty</h4>
                        <p class="text-muted">You have no new messages from users or guests.</p>
                    </div>
                </div>

                <div v-else class="card border-0 shadow-sm rounded-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th scope="col" class="border-0 ps-4 py-3 text-muted fw-bold">Sender</th>
                                    <th scope="col" class="border-0 py-3 text-muted fw-bold">Subject</th>
                                    <th scope="col" class="border-0 py-3 text-muted fw-bold">Message</th>
                                    <th scope="col" class="border-0 py-3 text-muted fw-bold">Date Received</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="contact in contacts.data" :key="contact.id">
                                    <td class="ps-4 py-3">
                                        <div class="fw-bold text-dark">{{ contact.name }}</div>
                                        <a :href="'mailto:' + contact.email" class="small text-primary text-decoration-none"><i class="bi bi-envelope me-1"></i>{{ contact.email }}</a>
                                    </td>
                                    <td class="py-3 text-dark fw-medium">
                                        {{ contact.subject }}
                                    </td>
                                    <td class="py-3" style="max-width: 400px;">
                                        <p class="mb-0 text-muted small" style="white-space: pre-line;">
                                            {{ contact.message }}
                                        </p>
                                    </td>
                                    <td class="py-3 text-muted small">
                                        <div>{{ new Date(contact.created_at).toLocaleDateString() }}</div>
                                        <div>{{ new Date(contact.created_at).toLocaleTimeString() }}</div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="card-footer bg-white border-0 p-4" v-if="contacts.links.length > 3">
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-sm justify-content-end mb-0">
                                <li class="page-item" v-for="(link, index) in contacts.links" :key="index" :class="{ 'active': link.active, 'disabled': !link.url }">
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
