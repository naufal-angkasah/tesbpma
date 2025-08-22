<script setup lang="ts">
import { ref, computed, reactive, watch, onMounted } from 'vue';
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
const entryData = computed(() => store.getters['Blogs/Categories/BlogCategorySingleModule/entryData']);
const listsData = computed(() => store.getters['Blogs/Categories/BlogCategorySingleModule/listsData']);

function setEntryData(EntryData: any) {
    store.dispatch('Blogs/Categories/BlogCategorySingleModule/setEntryData', EntryData);
}

const form = reactive({ ...entryData.value });

function handleSubmit() {
    if (props.form_type === 'create')
        form.is_active = 1;

    setEntryData(form);
    props.submitAction();
}

watch(() => entryData.value, (newForm: any) => {
    Object.assign(form, newForm);

});
</script>

<template>
    <form @submit.prevent="handleSubmit" class="space-y-6 max-w-xl mx-auto">
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Name</label>
            <input
                id="name"
                v-model="form.name"
                type="text"
                required
                class="mt-1 px-4 py-2 block w-full rounded border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
            />
        </div>
        <div>
            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Description</label>
            <textarea
                id="description"
                v-model="form.description"
                rows="3"
                class="mt-1 px-4 py-2 block w-full rounded border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
            ></textarea>
        </div>
        <div class="flex items-center gap-2">
            <input id="is_active" type="checkbox" v-model="form.is_active" :true-value="1" :false-value="0" />
            <label for="is_active" class="text-sm text-gray-700 dark:text-gray-200">Active</label>
        </div>
        <!-- <div>
            <label for="file_upload" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Image</label>
            <input
                id="file_upload"
                type="file"
                accept="image/*"
                @change="e => form.file_upload = e.target.files[0]"
                class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
            />
        </div> -->
        <div class="flex justify-end">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                {{ props.form_type === 'create' ? 'Create' : 'Update' }}
            </button>
        </div>
    </form>
</template>