<template>
  <section class="section" style="margin-top:3rem">
    <div class="container">
      <h1 class="title is-2">Wishlist</h1>

      <div v-if="loading" class="has-text-centered py-6">
        <button class="button is-loading is-large is-white"></button>
      </div>

      <div v-else-if="items.length === 0" class="has-text-centered py-6">
        <p class="is-size-4 mb-4">Your wishlist is empty.</p>
        <router-link to="/products" class="button is-info">Browse Products</router-link>
      </div>

      <div v-else class="columns is-multiline">
        <div v-for="item in items" :key="item.id" class="column is-4">
          <div class="box">
            <h2 class="title is-5">{{ item.product.name }}</h2>
            <p class="has-text-grey mb-3">{{ item.product.category?.name || 'Uncategorized' }}</p>
            <p class="price-tag mb-4">${{ item.product.price }}</p>
            <div class="buttons">
              <router-link :to="`/products/${item.product.id}`" class="button is-info is-small">View</router-link>
              <button class="button is-danger is-light is-small" @click="remove(item.id)">Remove</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
import { onMounted, ref } from 'vue';
import api from '../services/api';

export default {
  name: 'WishlistView',
  setup() {
    const items = ref([]);
    const loading = ref(true);

    const fetchItems = async () => {
      loading.value = true;
      const { data } = await api.get('/wishlist');
      items.value = data;
      loading.value = false;
    };

    const remove = async (id) => {
      await api.delete(`/wishlist/${id}`);
      await fetchItems();
    };

    onMounted(fetchItems);

    return { items, loading, remove };
  },
};
</script>
