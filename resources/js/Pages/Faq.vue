<script setup>
import { Head } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { ref, computed } from 'vue';

const props = defineProps({
    faqs: {
        type: Object,
        required: true
    }
});

const searchQuery = ref('');

// Filter FAQs based on search query
const filteredFaqs = computed(() => {
    if (!searchQuery.value) return props.faqs;
    
    const query = searchQuery.value.toLowerCase();
    const filtered = {};
    
    Object.keys(props.faqs).forEach(category => {
        const matchingFaqs = props.faqs[category].filter(faq => 
            faq.question.toLowerCase().includes(query) || 
            faq.answer.toLowerCase().includes(query)
        );
        
        if (matchingFaqs.length > 0) {
            filtered[category] = matchingFaqs;
        }
    });
    
    return filtered;
});
</script>

<template>
    <Head title="Frequently Asked Questions" />
    <GuestLayout>
        <!-- Header -->
        <section class="bg-primary text-white py-5">
            <div class="container py-4 text-center">
                <h1 class="display-4 fw-bold mb-4">How can we help you?</h1>
                <div class="mx-auto" style="max-width: 600px;">
                    <div class="input-group input-group-lg shadow-sm">
                        <span class="input-group-text bg-white border-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" v-model="searchQuery" class="form-control border-0 px-3" placeholder="Search for answers..." style="box-shadow: none;">
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQs Section -->
        <section class="py-5 my-5">
            <div class="container" style="max-width: 900px;">
                <div v-if="Object.keys(filteredFaqs).length === 0" class="text-center py-5">
                    <i class="bi bi-search fs-1 text-muted mb-3 d-block"></i>
                    <h3 class="text-muted">No results found for "{{ searchQuery }}"</h3>
                    <p class="text-muted">Try using different keywords or browse the categories below.</p>
                    <button @click="searchQuery = ''" class="btn btn-outline-primary mt-3">Clear Search</button>
                </div>

                <div v-for="(categoryFaqs, categoryName) in filteredFaqs" :key="categoryName" class="mb-5">
                    <h3 class="fw-bold mb-4 d-flex align-items-center">
                        <span class="bg-light text-primary rounded-circle p-2 me-3 d-inline-flex">
                            <i v-if="categoryName === 'Job Seekers'" class="bi bi-person"></i>
                            <i v-else-if="categoryName === 'Employers'" class="bi bi-building"></i>
                            <i v-else class="bi bi-info-circle"></i>
                        </span>
                        {{ categoryName }}
                    </h3>
                    
                    <div class="accordion accordion-flush bg-white rounded-4 shadow-sm border" :id="`accordion-${categoryName.replace(/\s+/g, '-')}`">
                        <div v-for="(faq, index) in categoryFaqs" :key="faq.id" class="accordion-item border-0 border-bottom">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-bold px-4 py-3 bg-white" type="button" data-bs-toggle="collapse" :data-bs-target="`#collapse-${faq.id}`">
                                    {{ faq.question }}
                                </button>
                            </h2>
                            <div :id="`collapse-${faq.id}`" class="accordion-collapse collapse" :data-bs-parent="`#accordion-${categoryName.replace(/\s+/g, '-')}`">
                                <div class="accordion-body px-4 pb-4 pt-2 text-muted lh-lg">
                                    {{ faq.answer }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Still need help -->
                <div class="text-center mt-5 pt-5 border-top">
                    <h4 class="fw-bold mb-3">Still have questions?</h4>
                    <p class="text-muted mb-4">If you cannot find answer to your question in our FAQ, you can always contact us.</p>
                    <a href="/contact" class="btn btn-primary px-4 py-2 rounded-pill">Contact Support</a>
                </div>
            </div>
        </section>

    </GuestLayout>
</template>

<style scoped>
.accordion-button:not(.collapsed) {
    color: #4F46E5;
    background-color: #fff;
    box-shadow: none;
}
.accordion-button:focus {
    border-color: rgba(79,70,229, 0.2);
    box-shadow: 0 0 0 0.25rem rgba(79,70,229, 0.1);
}
</style>
