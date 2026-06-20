<template>
  <section class="section" style="margin-top:3rem">
    <div class="container">
      <h1 class="title is-2">Order History</h1>

      <div v-if="orders.length === 0" class="has-text-centered py-6">
        <p class="is-size-4 mb-4">No orders yet.</p>
        <router-link to="/products" class="button is-info">Start Shopping</router-link>
      </div>

      <div v-else class="box" v-for="order in orders" :key="order.id">
        <div class="is-flex is-justify-content-space-between is-align-items-center">
          <div>
            <h2 class="title is-5 mb-1">{{ order.order_number }}</h2>
            <p class="has-text-grey">{{ new Date(order.created_at).toLocaleDateString() }}</p>
          </div>
          <div class="has-text-right">
            <span class="tag is-info mb-2">{{ order.status }}</span>
            <p class="has-text-weight-bold">${{ order.total }}</p>
          </div>
        </div>

        <hr />

        <div v-for="item in order.items" :key="item.id" class="is-flex is-justify-content-space-between mb-2">
          <span>{{ item.product_name }} x {{ item.quantity }}</span>
          <span>${{ item.total }}</span>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
import { onMounted, ref } from 'vue';
import api from '../services/api';

export default {
  name: 'OrdersView',
  setup() {
    const orders = ref([]);

    onMounted(async () => {
      const { data } = await api.get('/orders');
      orders.value = data.data || data;
    });

    return { orders };
  },
};
</script>
