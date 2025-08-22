import { Module, ActionContext } from "vuex";

interface BlogNewsEntry {
  id?: number;
  title: string;
  content: string;
  category_id: number | null;
  status: string;
  published_at: string | null;
  created_by?: number;
  updated_by?: number;
  file_upload?: File | null;
}

interface BlogNewsState {
  entryData: BlogNewsEntry;
  listsData: BlogNewsEntry[];
}

const stateDefault: BlogNewsState = {
  entryData: {
    id: undefined,
    title: "",
    content: "",
    category_id: null,
    status: "draft",
    published_at: null,
    created_by: undefined,
    updated_by: undefined,
    file_upload: null,
  },
  listsData: []
};

const BlogNewsSingleModule: Module<BlogNewsState, any> = {
  namespaced: true,

  state: () => stateDefault,

  getters: {
    entryData: (state: BlogNewsState) => state.entryData,
    listsData: (state: BlogNewsState) => state.listsData,
  },

  mutations: {
    SET_ENTRY_DATA(state: BlogNewsState, payload: Partial<BlogNewsEntry>) {
      state.entryData = { ...state.entryData, ...payload };
    },
    RESET_ENTRY_DATA(state: BlogNewsState) {
      state.entryData = { ...stateDefault.entryData };
    },
    SET_LISTS_DATA(state: BlogNewsState, payload: BlogNewsEntry[]) {
      state.listsData = payload;
    },
  },

  actions: {
    setEntryData({ commit }: ActionContext<BlogNewsState, any>, entryData: Partial<BlogNewsEntry>) {
      commit("SET_ENTRY_DATA", entryData);
    },
    resetEntryData({ commit }: ActionContext<BlogNewsState, any>) {
      commit("RESET_ENTRY_DATA");
    },
    setListsData({ commit }: ActionContext<BlogNewsState, any>, listsData: BlogNewsEntry[]) {
      commit("SET_LISTS_DATA", listsData);
    },
  },
};

export default BlogNewsSingleModule;
