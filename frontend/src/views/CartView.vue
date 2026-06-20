<template>
  <section class="section" style="margin-top:3rem">
    <div class="container">
      <h1 class="title is-2">🛒 Shopping Cart</h1>

      <div v-if="cartItems.length === 0" class="has-text-centered py-6">
        <p class="is-size-4 mb-4">Your cart is empty</p>
        <router-link to="/products" class="button is-info is-medium">Browse Products</router-link>
      </div>

      <div v-else class="columns">
        <div class="column is-8">
          <table class="table is-fullwidth is-hoverable">
            <thead>
              <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="item in cartItems" :key="item.id">
                <td>
                  <strong>{{ item.name }}</strong>
                </td>
                <td>${{ item.price }}</td>
                <td>
                  <div class="field has-addons">
                    <div class="control">
                      <button class="button is-small" @click="updateQty(item.id, item.quantity - 1)">−</button>
                    </div>
                    <div class="control">
                      <input class="input is-small" type="number" :value="item.quantity" style="width:60px" readonly />
                    </div>
                    <div class="control">
                      <button class="button is-small" @click="updateQty(item.id, item.quantity + 1)">+</button>
                    </div>
                  </div>
                </td>
                <td><strong>${{ (item.price * item.quantity).toFixed(2) }}</strong></td>
                <td>
                  <button class="delete" @click="removeItem(item.id)"></button>
                </td>
              </tr>
            </tbody>
          </table>
          <button class="button is-light is-danger" @click="clearCart">Clear Cart</button>
        </div>

        <div class="column is-4">
          <div class="box">
            <h3 class="title is-4">Order Summary</h3>
            <div class="is-flex is-justify-content-space-between mb-2">
              <span>Subtotal</span><span>${{ subtotal.toFixed(2) }}</span>
            </div>
            <div class="is-flex is-justify-content-space-between mb-2">
              <span>Tax (10%)</span><span>${{ tax.toFixed(2) }}</span>
            </div>
            <hr />
            <div class="is-flex is-justify-content-space-between mb-4">
              <strong>Total</strong><strong class="is-size-4">${{ total.toFixed(2) }}</strong>
            </div>
            <router-link to="/checkout" class="button is-success is-fullwidth is-medium">
              Proceed to Checkout
            </router-link>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
import { computed } from 'vue';
import { useStore } from '../store';

export default {
  name: 'CartView',
  setup() {
    const store = useStore();
    const cartItems = computed(() => store.getters.cartItems);
    const subtotal = computed(() => store.getters.cartSubtotal);
    const tax = computed(() => store.getters.cartTax);
    const total = computed(() => store.getters.cartTotal);

    const updateQty = (id, qty) => store.dispatch('updateCartItem', { id, quantity: qty });
    const removeItem = (id) => store.dispatch('removeFromCart', id);
    const clearCart = () => store.dispatch('clearCart');

    return { cartItems, subtotal, tax, total, updateQty, removeItem, clearCart };
  },
};
</script>
