import { createStore } from "vuex";
import { config } from "vuex-module-decorators";

/**
 * Blog module
 */
import BlogCategoryModule from "@/stores/modules/blogs/category";
import BlogCategorySingleModule from "@/stores/modules/blogs/category/single";

/**
 * News module
 */
import BlogNewsModule from "@/stores/modules/blogs/news";
import BlogNewsSingleModule from "@/stores/modules/blogs/news/single";


config.rawError = true;

const store = createStore({
    modules: {
        Blogs: {
            namespaced: true,
            modules: {
                Categories: {
                    namespaced: true,
                    modules: {
                        BlogCategoryModule,
                        BlogCategorySingleModule,
                    }
                },
                News: {
                    namespaced: true,
                    modules: {
                        BlogNewsModule,
                        BlogNewsSingleModule,
                    }
                },
            }
        },
        
    },
});

export default store;