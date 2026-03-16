<script setup>
import { ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const user = page.props.auth.user;
const role = user.role;
</script>

<template>
    <div class="min-vh-100 bg-light">
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
            <div class="container-fluid px-4 py-2">
                <Link class="navbar-brand fw-bold text-primary fs-4" href="/"><i class="bi bi-briefcase-fill me-2"></i>JobBoard</Link>
                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAuth">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarAuth">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 fw-medium align-items-lg-center">
                        
                        <!-- Seeker Links -->
                        <template v-if="role === 'seeker'">
                            <li class="nav-item">
                                <Link class="nav-link px-3" :class="{ 'active': $page.url === '/my-applications' }" :href="route('applications.seeker')">My Applications</Link>
                            </li>
                            <li class="nav-item">
                                <Link class="nav-link px-3" :href="route('jobs.index')">Find Jobs</Link>
                            </li>
                        </template>

                        <!-- Employer Links -->
                        <template v-if="role === 'employer' && user.is_approved">
                            <li class="nav-item">
                                <Link class="nav-link px-3" :class="{ 'active': $page.url === '/employer/jobs' }" :href="route('employer.jobs.index')">My Jobs</Link>
                            </li>
                            <li class="nav-item">
                                <Link class="nav-link px-3" :class="{ 'active': $page.url.startsWith('/admin/categories') }" :href="route('admin.categories.index')">Categories</Link>
                            </li>
                            <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                                <Link class="btn btn-primary btn-sm px-3 rounded-pill fw-bold" :href="route('employer.jobs.create')"><i class="bi bi-plus-lg me-1"></i> Post Job</Link>
                            </li>
                          
                        </template>

                        <!-- Admin Links -->
                        <template v-if="role === 'admin'">
                            <li class="nav-item">
                                <Link class="nav-link px-3" :class="{ 'active': $page.url === '/admin' }" :href="route('admin.dashboard')">Overview</Link>
                            </li>
                            <li class="nav-item">
                                <Link class="nav-link px-3" :class="{ 'active': $page.url.startsWith('/employer/jobs') }" :href="route('employer.jobs.index')">My Jobs</Link>
                            </li>
                            <li class="nav-item">
                                <Link class="nav-link px-3" :class="{ 'active': $page.url.startsWith('/admin/jobs') }" :href="route('admin.jobs.index')">All Jobs</Link>
                            </li>
                            
                            <li class="nav-item">
                                <Link class="nav-link px-3" :class="{ 'active': $page.url.startsWith('/admin/categories') }" :href="route('admin.categories.index')">Categories</Link>
                            </li>
                             <li class="nav-item">
                                <Link class="nav-link px-3" :class="{ 'active': $page.url.startsWith('/admin/applications') }" :href="route('admin.applications.index')">Applications</Link>
                            </li>
                             <li class="nav-item">
                                <Link class="nav-link px-3" :class="{ 'active': $page.url.startsWith('/admin/reviews') }" :href="route('admin.reviews.index')">Reviews</Link>
                            </li>
                            <li class="nav-item">
                                <Link class="nav-link px-3" :class="{ 'active': $page.url.startsWith('/admin/contacts') }" :href="route('admin.contacts.index')">Messages</Link>
                            </li>
                            <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                                <Link class="btn btn-primary btn-sm px-3 rounded-pill fw-bold" :href="route('employer.jobs.create')"><i class="bi bi-plus-lg me-1"></i> Post Job</Link>
                            </li>
                        </template>
                    </ul>
                    
                    <div class="d-flex align-items-center mt-3 mt-lg-0">
                        <div class="dropdown">
                            <button class="btn btn-dark dropdown-toggle border-0 fw-medium d-flex align-items-center" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                    {{ user.name.charAt(0).toUpperCase() }}
                                </div>
                                {{ user.name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3 rounded-3">
                                <li class="px-3 py-2 bg-light border-bottom mb-2">
                                    <p class="mb-0 fw-bold">{{ user.name }}</p>
                                    <p class="mb-0 small text-muted text-capitalize">{{ user.role }} Account</p>
                                </li>
                                <li><Link class="dropdown-item py-2" :href="route('profile.edit')"><i class="bi bi-person me-2 text-muted"></i> Profile Settings</Link></li>

                                <li><hr class="dropdown-divider my-2"></li>
                                <li><Link class="dropdown-item py-2" :href="route('admin.users.index')"><i class="bi bi-people-fill me-2 text-muted"></i> Users</Link></li>
                                <li><hr class="dropdown-divider my-2"></li>
                                <li><Link class="dropdown-item py-2" :href="route('admin.faqs.index')"><i class="bi bi-question-circle-fill me-2 text-muted"></i> Faqs</Link></li>
                                <li><hr class="dropdown-divider my-2"></li>
                                <li>
                                    <Link class="dropdown-item text-danger py-2" :href="route('logout')" method="post" as="button">
                                        <i class="bi bi-box-arrow-right me-2"></i> Log Out
                                    </Link>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Heading -->
        <header class="bg-white shadow-sm" v-if="$slots.header">
            <div class="container-fluid px-4 py-3">
                <slot name="header" />
            </div>
        </header>

        <!-- Page Content -->
        <main class="py-4">
            <div class="container-fluid px-4">
                
                <!-- Pending Employer Banner -->
                <div v-if="role === 'employer' && !user.is_approved" class="alert alert-warning border-0 rounded-4 shadow-sm mb-4 d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill fs-4 me-3 text-warning"></i>
                    <div>
                        <h6 class="alert-heading fw-bold mb-1">Account Pending Approval</h6>
                        <p class="mb-0 text-muted">Your employer account is currently pending approval by an administrator. You have limited access (Job Seeker view) until you are approved.</p>
                    </div>
                </div>

                <slot />
            </div>
        </main>
    </div>
</template>
