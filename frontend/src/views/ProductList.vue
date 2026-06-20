<template>
  <div>
    <!-- Hero -->
    <section class="hero-banner has-text-centered">
      <h1 class="title has-text-white" style="font-size:2.5rem">Discover Amazing Products</h1>
      <p class="has-text-white is-size-5">Find the best deals on premium items</p>
      <div class="mt-5">
        <div class="field has-addons has-addons-centered">
          <div class="control" style="width:400px;max-width:90vw">
            <input
              v-model="search"
              class="input is-medium"
              type="text"
              placeholder="Search products..."
              @input="debouncedSearch"
            />
          </div>
          <div class="control">
            <button class="button is-warning is-medium" @click="fetchProducts">🔍</button>
          </div>
        </div>
      </div>
    </section>

    <!-- Filters -->
    <section class="section pt-4 pb-2">
      <div class="container">
        <div class="is-flex is-justify-content-space-between is-flex-wrap-wrap is-align-items-center">
          <div class="is-flex is-flex-wrap-wrap gap-2 mb-2">
            <span
              :class="['tag is-medium is-clickable', !selectedCategory ? 'is-info' : 'is-light']"
              @click="selectCategory(null)"
            >All</span>
            <span
              v-for="cat in categories"
              :key="cat.id"
              :class="['tag is-medium is-clickable', selectedCategory === cat.id ? 'is-info' : 'is-light']"
              @click="selectCategory(cat.id)"
            >{{ cat.name }}</span>
          </div>
          <div class="select is-small">
            <select v-model="sortBy" @change="fetchProducts">
              <option value="created_at">Newest</option>
              <option value="price">Price: Low to High</option>
              <option value="name">Name A-Z</option>
            </select>
          </div>
        </div>
      </div>
    </section>

    <!-- Products Grid -->
    <section class="section pt-2">
      <div class="container">
        <div v-if="loading" class="has-text-centered py-6">
          <button class="button is-loading is-large is-white"></button>
          <p>Loading products...</p>
        </div>

        <div v-else-if="products.length === 0" class="has-text-centered py-6">
          <p class="is-size-4">No products found.</p>
        </div>

        <div v-else class="columns is-multiline">
          <div v-for="product in products" :key="product.id" class="column is-3-desktop is-4-tablet is-12-mobile">
            <ProductCard :product="product" />
          </div>
        </div>

        <!-- Pagination -->
        <nav v-if="lastPage > 1" class="pagination is-centered mt-5" role="navigation">
          <button
            class="pagination-previous"
            :disabled="page <= 1"
            @click="page--; fetchProducts()"
          >Previous</button>
          <button
            class="pagination-next"
            :disabled="page >= lastPage"
            @click="page++; fetchProducts()"
          >Next page</button>
          <ul class="pagination-list">
            <li v-for="p in lastPage" :key="p">
              <a
                :class="['pagination-link', { 'is-current': p === page }]"
                @click="page = p; fetchProducts()"
              >{{ p }}</a>
            </li>
          </ul>
        </nav>
      </div>
    </section>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue';
import api from '../services/api';
import ProductCard from '../components/ProductCard.vue';

export default {
  name: 'ProductList',
  components: { ProductCard },
  setup() {
    const products = ref([]);
    const categories = ref([]);
    const loading = ref(true);
    const search = ref('');
    const selectedCategory = ref(null);
    const sortBy = ref('created_at');
    const page = ref(1);
    const lastPage = ref(1);

    let debounceTimer = null;
    const debouncedSearch = () => {
      clearTimeout(debounceTimer);
      debounceTimer = setTimeout(() => { page.value = 1; fetchProducts(); }, 400);
    };

    const fetchProducts = async () => {
      loading.value = true;
      try {
        const params = {
          page: page.value,
          sort_by: sortBy.value,
          sort_dir: sortBy.value === 'price' ? 'asc' : 'desc',
        };
        if (search.value) params.search = search.value;
        if (selectedCategory.value) params.category_id = selectedCategory.value;

        const { data } = await api.get('/products', { params });
        products.value = data.data;
        lastPage.value = data.last_page;
      } catch (e) {
        console.error(e);
      } finally {
        loading.value = false;
      }
    };

    const fetchCategories = async () => {
      const { data } = await api.get('/categories');
      categories.value = data;
    };

    const selectCategory = (id) => {
      selectedCategory.value = id;
      page.value = 1;
      fetchProducts();
    };

    onMounted(() => {
      fetchProducts();
      fetchCategories();
    });

    return { products, categories, loading, search, selectedCategory, sortBy, page, lastPage, fetchProducts, debouncedSearch, selectCategory };
  },
};
</script>

<style scoped>
.gap-2 { gap: 0.5rem; }
</style>
