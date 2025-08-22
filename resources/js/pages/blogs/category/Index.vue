<script setup lang="ts">
import { ref, onMounted, inject } from 'vue';
import { useStore } from 'vuex';
import { type BreadcrumbItem } from '@/types';
import { FilePenLine, Trash, Plus } from 'lucide-vue-next';
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import Table from '@/components/Table.vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Category',
        href: '/blogs/category',
    },
];

const columns = [
    { key: 'id', label: 'ID' },
    { key: 'name', label: 'Name' },
    { key: 'description', label: 'Description' },
];

const swal = inject('$swal');
const store = useStore();
const rows = ref<Array<{ id: number; name: string; description: string }>>([]);
const loading = ref(true);

async function fetchCategories() {
    loading.value = true;
    await store.dispatch('Blogs/Categories/BlogCategoryModule/fetchListDataCategories');
    rows.value = store.getters['Blogs/Categories/BlogCategoryModule/categoriesData'];
    loading.value = false;
}

onMounted(() => {
    fetchCategories();
});

function goToCreate() {
    router.visit('/blogs/category/create');
}

function goToEdit(id: number) {
    router.visit(`/blogs/category/${id}/edit`);
}

async function deleteCategory(id: number) {
    const result = await swal?.fire({
        title: 'Are you sure?',
        text: 'This action cannot be undone!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    });
    if (result.isConfirmed) {
        try {
            await store.dispatch('Blogs/Categories/BlogCategoryModule/deleteBlogCategory', id);
            await fetchCategories();
            Swal.fire({
                title: 'Deleted!',
                text: 'Category has been deleted.',
                icon: 'success',
                timer: 1500,
                showConfirmButton: false
            });
        } catch (e) {
            Swal.fire({
                title: 'Failed',
                text: 'Failed to delete category.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    }
}
</script>

<template>
    <Head title="Category" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-4">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-bold">Category List</h2>
                <button @click="goToCreate" class="flex items-center px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition"><component :is="Plus" class="mr-2"/> Create Category</button>
            </div>
            <Table :columns="[...columns, { key: 'actions', label: 'Actions', width: '10%' }]" :rows="rows" :loading="loading">
                <template #name="{ row }">
                    <span class="font-semibold text-blue-600">{{ row.name }}</span>
                </template>
                <template #actions="{ row }">
                    <div class="flex gap-2">
                        <button @click="goToEdit(row.id)" class="px-2 py-1 bg-yellow-400 text-white rounded hover:bg-yellow-500 transition flex items-center gap-1">
                            <component :is="FilePenLine" />
                        </button>
                        <button @click="deleteCategory(row.id)" class="px-2 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition flex items-center gap-1">
                            <component :is="Trash" />
                        </button>
                    </div>
                </template>
            </Table>
        </div>
    </AppLayout>
</template>
