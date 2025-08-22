<script setup lang="ts">
import {computed, reactive, onMounted, ref, watch, inject} from 'vue';
import { useStore } from 'vuex';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import CategoryForm from './Form.vue';

const swal = inject('$swal');
const store = useStore();

const formType = ref('create');
const isProcessing = computed(() => store.getters['Blogs/Categories/BlogCategorySingleModule/isProcessing']);
const uploadProgressData = computed(() => store.getters['Blogs/Categories/BlogCategorySingleModule/uploadProgressData']);

function fetchCreateData() {
    store.dispatch('Blogs/Categories/BlogCategorySingleModule/fetchCreateData');
}

function storeData() {
    const hasStored = store.dispatch('Blogs/Categories/BlogCategorySingleModule/storeData');

    hasStored.then((response) => {
        // get data response after data save
        let result = response.data.data

        if(response.status === 200 || response.status === 201) {
            // show toast notification create success
            swal?.fire({
                title: 'Success',
                text: 'Category created successfully',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => {
                router.visit('/blogs/category');
            });
        }
        else
        {
            // show toast notification create failed
            swal?.fire({
                title: 'Failed',
                text: 'Failed to create category',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    })
        .catch((error) => {
            console.log(error);
        })

}
function resetStateData() {
    store.dispatch('Blogs/Categories/BlogCategorySingleModule/resetStateData');
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Create Category',
        href: '/blogs/categories/create',
    },
];

onMounted(() => {
    resetStateData();
    fetchCreateData();
});
</script>
<template>
    <Head title="Create Category" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-4">
    
            <div class="flex justify-between items-center mb-4">
                <button @click="router.visit('/blogs/category')" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 transition">
                    &larr; Back
                </button>
            </div>

            <CategoryForm
                :form_type="formType"
                :submitAction="storeData"
            />
        </div>
    </AppLayout>
    
</template>
