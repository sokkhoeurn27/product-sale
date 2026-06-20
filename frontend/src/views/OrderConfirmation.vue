<template>
  <section class="section" style="margin-top:3rem">
    <div class="container">
      <div class="order-success box">
        <div class="icon mb-4">OK</div>
        <h1 class="title is-2">Order Confirmed</h1>
        <p class="subtitle is-5">
          Thank you. Your order #{{ orderId }} has been placed successfully.
        </p>
        <div class="buttons is-centered mt-5">
          <router-link to="/products" class="button is-info">Continue Shopping</router-link>
          <router-link to="/admin/orders" class="button is-light">View Orders</router-link>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
import { computed } from 'vue';
import { useRoute } from 'vue-router';

export default {
  name: 'OrderConfirmation',
  setup() {
    const route = useRoute();
    const orderId = computed(() => route.params.id);

    return { orderId };
  },
};
</script>
