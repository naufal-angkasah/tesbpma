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
        title: 'News',
        href: '/blogs/news',
    },
];

const columns = [
    { key: 'id', label: 'ID' },
    { key: 'title', label: 'Title' },
    { key: 'content', label: 'Content' },
    { key: 'category_id', label: 'Category' },
    { key: 'status', label: 'Status' },
    { key: 'published_at', label: 'Published' },
    { key: 'created_by', label: 'Created By' },
    { key: 'updated_by', label: 'Updated By' },
];

const swal = inject('$swal');
const store = useStore();
const rows = ref<Array<any>>([]);
const loading = ref(true);

async function fetchNews() {
    loading.value = true;
    await store.dispatch('Blogs/News/BlogNewsModule/fetchListDataNews');
    rows.value = store.getters['Blogs/News/BlogNewsModule/newsData'];
    loading.value = false;
}

onMounted(() => {
    fetchNews();
});

function goToCreate() {
    router.visit('/blogs/news/create');
}

function goToEdit(id: number) {
    router.visit(`/blogs/news/${id}/edit`);
}

async function deleteNews(id: number) {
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
            await store.dispatch('Blogs/News/BlogNewsModule/deleteBlogNews', id);
            await fetchNews();
            swal?.fire({
                title: 'Deleted!',
                text: 'News has been deleted.',
                icon: 'success',
                timer: 1500,
                showConfirmButton: false
            });
        } catch (e) {
            swal?.fire({
                title: 'Failed',
                text: 'Failed to delete news.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    }
}
</script>

<template>
    <Head title="News" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-4">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-bold">News List</h2>
                <button @click="goToCreate" class="flex items-center px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                    <component :is="Plus" class="mr-2"/> Create News
                </button>
            </div>
            <Table :columns="[...columns, { key: 'actions', label: 'Actions', width: '10%' }]" :rows="rows" :loading="loading">
                <template #title="{ row }">
                    <span class="font-semibold text-blue-600">{{ row.title }}</span>
                </template>
                <template #actions="{ row }">
                    <div class="flex gap-2">
                        <button @click="goToEdit(row.id)" class="px-2 py-1 bg-green-400 text-white rounded hover:bg-yellow-500 transition flex items-center gap-1">
                            <component :is="FilePenLine" />
                        </button>
                        <button @click="deleteNews(row.id)" class="px-2 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition flex items-center gap-1">
                            <component :is="Trash" />
                        </button>
                    </div>
                </template>
            </Table>
        </div>
    </AppLayout>
</template>
