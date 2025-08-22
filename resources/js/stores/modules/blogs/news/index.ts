import { Module, VuexModule, Mutation, Action } from 'vuex-module-decorators';
import axios, {AxiosError} from "axios";

const route = 'api/blogs/news';

interface News {
    id: number;
    name: string;
    description?: string;
}

@Module({ namespaced: true })
export default class NewsModule extends VuexModule { }