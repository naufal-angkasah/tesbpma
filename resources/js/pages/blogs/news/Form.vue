<script setup lang="ts">
import { ref, computed, reactive, watch } from 'vue';
import { useStore } from "vuex";

const props = defineProps({
    form_type: {
        type: String,
        required: true
    },
    submitAction: {
        type: Function,
        required: true
    }
});

const store = useStore();

// Data untuk form news
const entryData = computed(() => store.getters['Blogs/News/BlogNewsSingleModule/entryData']);
const listsData = computed(() => store.getters['Blogs/Categories/BlogCategoryModule/categoriesData']); 
// asumsi categories sudah disediakan untuk dropdown kategori

function setEntryData(EntryData: any) {
    store.dispatch('Blogs/News/BlogNewsSingleModule/setEntryData', EntryData);
}

const form = reactive({ ...entryData.value });

function handleSubmit() {
    if (props.form_type === 'create')
        form.status = 'draft'; // default

    setEntryData(form);
    props.submitAction();
}

watch(() => entryData.value, (newForm: any) => {
    Object.assign(form, newForm);
});
</script>

<template>
    <form @submit.prevent="handleSubmit" class="space-y-6 max-w-xl mx-auto">
        <!-- Title -->
        <div>
            <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Title</label>
            <input
                id="title"
                v-model="form.title"
                type="text"
                required
                class="mt-1 px-4 py-2 block w-full rounded border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
            />
        </div>

        <!-- Content -->
        <div>
            <label for="content" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Content</label>
            <textarea
                id="content"
                v-model="form.content"
                rows="5"
                required
                class="mt-1 px-4 py-2 block w-full rounded border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
            ></textarea>
        </div>

        <!-- Category -->
        <div>
            <label for="category_id" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Category</label>
            <select
                id="category_id"
                v-model="form.category_id"
                required
                class="mt-1 px-4 py-2 block w-full rounded border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
            >
                <option value="" disabled>Select Category</option>
                <option v-for="cat in listsData" :key="cat.id" :value="cat.id">
                    {{ cat.name }}
                </option>
            </select>
        </div>

        <!-- Status -->
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Status</label>
            <select
                id="status"
                v-model="form.status"
                class="mt-1 px-4 py-2 block w-full rounded border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
            >
                <option value="draft">Draft</option>
                <option value="published">Published</option>
                <option value="archived">Archived</option>
                <option value="pending_review">Pending Review</option>
            </select>
        </div>

        <!-- Published At -->
        <div>
            <label for="published_at" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Published At</label>
            <input
                id="published_at"
                v-model="form.published_at"
                type="datetime-local"
                class="mt-1 px-4 py-2 block w-full rounded border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
            />
        </div>

        <!-- Action -->
        <div class="flex justify-end">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                {{ props.form_type === 'create' ? 'Create' : 'Update' }}
            </button>
        </div>
    </form>
</template>
