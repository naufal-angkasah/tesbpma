<template>
  <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
      <thead class="bg-gray-50 dark:bg-gray-800">
        <tr>
          <th
            v-for="col in columns"
            :key="col.key"
            class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider"
            :style="col.width ? { width: col.width } : {}"
          >
            {{ col.label }}
          </th>
        </tr>
      </thead>
      <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-800">
        <template v-if="loading">
          <tr v-for="i in skeletonRows" :key="i">
            <td
              v-for="col in columns"
              :key="col.key"
              class="px-4 py-2 "
              :style="col.width ? { width: col.width } : {}"
            >
              <Skeleton class="h-4 w-full rounded" />
            </td>
          </tr>
        </template>
        <template v-else>
          <tr v-for="row in rows" :key="row.id">
            <td
              v-for="col in columns"
              :key="col.key"
              class="px-4 py-2 whitespace-nowrap text-sm text-gray-700 dark:text-gray-200"
              :style="col.width ? { width: col.width } : {}"
            >
              <slot :name="col.key" :row="row">
                {{ row[col.key] }}
              </slot>
            </td>
          </tr>
        </template>
      </tbody>
    </table>
    <div v-if="!rows.length && !loading" class="p-4 text-center text-gray-400 dark:text-gray-500 text-sm">No data available.</div>
  </div>
</template>

defineProps<{
<script setup lang="ts">
import { defineProps, computed } from 'vue';
import { Skeleton } from '@/components/ui/skeleton';

type TableColumn = {
  key: string;
  label: string;
  width?: string;
};

const props = defineProps<{
  columns: TableColumn[],
  rows: Array<Record<string, any>>,
  loading?: boolean,
  skeletonRows?: number,
}>();

const skeletonRows = computed(() => props.skeletonRows ?? 5);
</script>
