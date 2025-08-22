import { Module, VuexModule, Mutation, Action } from 'vuex-module-decorators';
import axios, { AxiosError } from "axios";

const route = 'api/blogs/categories';

interface Category {
    id: number;
    name: string;
    description?: string;
}

interface Meta {
    from: number;
    to: number;
    total: number;
    links?: any[];
}

interface CategoriesQuery {
    [key: string]: any; // Ideally, replace any with a more specific type
}

interface AxiosErrorResponse {
    message: string;
    errors?: Record<string, string[]>;
}

@Module({ namespaced: true })
export default class BlogCategoriesModule extends VuexModule {
    categories_data: Category[] = [];
    meta: Meta = { from: 0, to: 0, total: 0, links: []};
    total: number = 0;
    query: CategoriesQuery = {};
    loading: boolean = false;

    get categoriesData(): Category[] {
        return this.categories_data;
    }

    get categoriesMeta(): Meta {
        return this.meta;
    }

    get categoriesTotal(): number {
        return this.total;
    }

    get categoriesLoading(): boolean {
        return this.loading;
    }

    @Mutation
    setData(data: Category[]): void {
        this.categories_data = data;
    }

    @Mutation
    setMeta(meta: Meta): void {
        this.meta = meta;
    }

    @Mutation
    setTotal(total: number): void {
        this.total = total;
    }

    @Mutation
    setQuery(query: CategoriesQuery): void {
        this.query = query;
    }

    @Mutation
    setLoading(loading: boolean): void {
        this.loading = loading;
    }

    @Mutation
    removeBlogCategory(id: number) {
        this.categories_data = this.categories_data.filter(categories_data => categories_data.id !== id);
    }

    @Mutation
    resetState(): void {
        this.categories_data = [];
        this.meta = { from: 0, to: 0, total: 0, links: [] };
        this.total = 0;
        this.query = {};
        this.loading = false;
    }

    @Action
    async fetchListDataCategories(): Promise<void> {
        this.context.commit('setLoading', true);
        try {
            const response = await axios.get(route, { params: this.query });
            this.context.commit('setData', response.data.data);
            this.context.commit('setMeta', {
                from: response.data.meta.from,
                to: response.data.meta.to,
                links: response.data.meta.links,
                total: response.data.meta.total,
            });
            this.context.commit('setTotal', response.data.meta.total);
        } catch (error) {
            const axiosError = error as AxiosError<AxiosErrorResponse>;
            const message = axiosError.response?.data.message || axiosError.message;
            const errors = axiosError.response?.data.errors || {};
            throw new Error(message);
        } finally {
            this.context.commit('setLoading', false);
        }
    }

    @Action
    setQueryCategories(value: CategoriesQuery): void {
        this.context.commit('setQuery', value);
    }

    @Action
    async deleteBlogCategory(id: number): Promise<string> {
        try {
            const response = await axios.delete(`${route}/${id}`);
            this.context.commit('removeBlogCategory', id);
            return response.data.message;
        } catch (error) {
            const axiosError = error as AxiosError<AxiosErrorResponse>;
            if (axiosError.response && axiosError.response.data) {
                throw new Error(axiosError.response.data.message);
            } else {
                throw new Error('Terjadi kesalahan saat menghapus kategori');
            }
        }
    }

    @Action
    async updateCategoryStatus({ id, is_active }: { id: number, is_active: number }): Promise<string> {
        try {
            const response = await axios.patch(`${route}/${id}/status`, { is_active });

            // Update the local state
            const index = this.categories_data.findIndex(category => category.id === id);
            if (index !== -1) {
                this.context.commit('updateNewCategoryStatus', { index, is_active });
            }

            return response.data.message;
        } catch (error) {
            const axiosError = error as AxiosError<AxiosErrorResponse>;
            if (axiosError.response && axiosError.response.data) {
                throw new Error(axiosError.response.data.message);
            } else {
                throw new Error('Terjadi kesalahan saat mengubah status kategori');
            }
        }
    }

    @Mutation
    updateNewCategoryStatus({ index, is_active }: { index: number, is_active: number }) {
        if (this.categories_data[index]) {
            this.categories_data[index].is_active = is_active;
        }
    }

    @Action
    resetStateCategories(): void {
        this.context.commit('resetState');
    }
}
