<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { ref } from 'vue';

const props = defineProps({
    categories: Array
});

const form = useForm({
    name: ''
});

const editForm = useForm({
    name: ''
});

const editingCategory = ref(null);

const addCategory = () => {
    form.post(route('admin.categories.store'), {
        preserveScroll: true,
        onSuccess: () => form.reset()
    });
};

const startEdit = (category) => {
    editingCategory.value = category.id;
    editForm.name = category.name;
};

const cancelEdit = () => {
    editingCategory.value = null;
    editForm.reset();
};

const updateCategory = (id) => {
    editForm.put(route('admin.categories.update', id), {
        preserveScroll: true,
        onSuccess: () => cancelEdit()
    });
};

const deleteCategory = (id) => {
    if (confirm('Are you sure you want to delete this category?')) {
        useForm({}).delete(route('admin.categories.destroy', id), {
            preserveScroll: true
        });
    }
};
</script>

<template>
    <Head title="Manage Categories" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="h4 fw-bold text-dark mb-0">Manage Categories</h2>
        </template>

        <div class="row">
            <!-- Add Category Form -->
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Add New Category</h5>
                        <form @submit.prevent="addCategory">
                            <div class="mb-3">
                                <label class="form-label fw-medium text-dark">Category Name <span class="text-danger">*</span></label>
                                <input type="text" v-model="form.name" class="form-control form-control-lg bg-light border-0" :class="{'is-invalid': form.errors.name}" placeholder="e.g. Technology" required>
                                <div class="invalid-feedback">{{ form.errors.name }}</div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 btn-lg fw-bold rounded-pill shadow-sm" :disabled="form.processing">
                                <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                Add Category
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Categories List -->
            <div class="col-md-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">Existing Categories</h5>
                    </div>
                    <div class="card-body p-0">
                        <div v-if="categories.length === 0" class="text-center py-5">
                            <div class="text-muted mb-3">
                                <i class="bi bi-tags fs-1"></i>
                            </div>
                            <h5 class="text-dark fw-bold">No categories found</h5>
                            <p class="text-muted">Start by adding a new category using the form.</p>
                        </div>
                        <div class="table-responsive" v-else>
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="px-4 py-3 fw-semibold text-secondary">Name</th>
                                        <th class="px-4 py-3 fw-semibold text-secondary text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="category in categories" :key="category.id">
                                        <td class="px-4 py-3">
                                            <div v-if="editingCategory === category.id" class="d-flex align-items-center gap-2">
                                                <input type="text" v-model="editForm.name" class="form-control form-control-sm" :class="{'is-invalid': editForm.errors.name}" required @keyup.enter="updateCategory(category.id)">
                                                <button class="btn btn-sm btn-success rounded-pill px-3" @click="updateCategory(category.id)" :disabled="editForm.processing">Save</button>
                                                <button class="btn btn-sm btn-light rounded-pill px-3" @click="cancelEdit">Cancel</button>
                                                <div v-if="editForm.errors.name" class="invalid-feedback d-block">{{ editForm.errors.name }}</div>
                                            </div>
                                            <div v-else class="fw-medium text-dark">
                                                {{ category.name }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-end">
                                            <div class="d-flex gap-2 justify-content-end" v-if="editingCategory !== category.id">
                                                <button @click="startEdit(category)" class="btn btn-sm btn-light text-primary rounded-circle" style="width: 32px; height: 32px; padding: 0;" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <button @click="deleteCategory(category.id)" class="btn btn-sm btn-light text-danger rounded-circle" style="width: 32px; height: 32px; padding: 0;" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
