<template>
  <section class="section" style="margin-top:3rem">
    <div class="container">
      <h1 class="title is-2">💳 Checkout</h1>

      <div v-if="cartItems.length === 0" class="has-text-centered py-6">
        <p class="is-size-4 mb-4">Your cart is empty</p>
        <router-link to="/products" class="button is-info">Browse Products</router-link>
      </div>

      <div v-else class="columns">
        <div class="column is-7">
          <div class="checkout-form">
            <h3 class="title is-4">Shipping Information</h3>

            <div class="field">
              <label class="label">Full Name *</label>
              <div class="control">
                <input class="input" v-model="form.customer_name" :class="{'is-danger': errors.customer_name}" placeholder="John Doe" />
              </div>
              <p v-if="errors.customer_name" class="help is-danger">{{ errors.customer_name[0] }}</p>
            </div>

            <div class="field">
              <label class="label">Email *</label>
              <div class="control">
                <input class="input" type="email" v-model="form.customer_email" :class="{'is-danger': errors.customer_email}" placeholder="john@example.com" />
              </div>
              <p v-if="errors.customer_email" class="help is-danger">{{ errors.customer_email[0] }}</p>
            </div>

            <div class="field">
              <label class="label">Phone</label>
              <div class="control">
                <input class="input" v-model="form.customer_phone" placeholder="+1 234 567 890" />
              </div>
            </div>

            <div class="field">
              <label class="label">Shipping Address *</label>
              <div class="control">
                <textarea class="textarea" v-model="form.shipping_address" :class="{'is-danger': errors.shipping_address}" placeholder="123 Main St, City, Country"></textarea>
              </div>
              <p v-if="errors.shipping_address" class="help is-danger">{{ errors.shipping_address[0] }}</p>
            </div>

            <p v-if="errors.items || errors.cart" class="notification is-danger is-light">
              {{ errors.items || errors.cart }}
            </p>

            <button
              class="button is-success is-large is-fullwidth"
              :class="{ 'is-loading': submitting }"
              @click="placeOrder"
            >
              Place Order - ${{ total.toFixed(2) }}
            </button>
          </div>
        </div>

        <div class="column is-5">
          <div class="box">
            <h3 class="title is-4">Order Summary</h3>
            <div v-for="item in cartItems" :key="item.id" class="is-flex is-justify-content-space-between mb-2">
              <span>{{ item.name }} × {{ item.quantity }}</span>
              <span>${{ (item.price * item.quantity).toFixed(2) }}</span>
            </div>
            <hr />
            <div class="is-flex is-justify-content-space-between mb-2">
              <span>Subtotal</span><span>${{ subtotal.toFixed(2) }}</span>
            </div>
            <div class="is-flex is-justify-content-space-between mb-2">
              <span>Tax (10%)</span><span>${{ tax.toFixed(2) }}</span>
            </div>
            <hr />
            <div class="is-flex is-justify-content-space-between">
              <strong>Total</strong><strong class="is-size-4">${{ total.toFixed(2) }}</strong>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
import { ref, computed, reactive, onMounted } from 'vue';
import { useStore } from '../store';
import { useRouter } from 'vue-router';
import api from '../services/api';

export default {
  name: 'CheckoutView',
  setup() {
    const store = useStore();
    const router = useRouter();
    const submitting = ref(false);
    const errors = ref({});

    const cartItems = computed(() => store.getters.cartItems);
    const subtotal = computed(() => store.getters.cartSubtotal);
    const tax = computed(() => store.getters.cartTax);
    const total = computed(() => store.getters.cartTotal);

    const form = reactive({
      customer_name: '',
      customer_email: '',
      customer_phone: '',
      shipping_address: '',
    });

    onMounted(async () => {
      await store.dispatch('fetchCart');

      if (store.state.user) {
        form.customer_name = store.state.user.name || '';
        form.customer_email = store.state.user.email || '';
      }
    });

    const placeOrder = async () => {
      errors.value = {};
      submitting.value = true;

      try {
        const { data } = await api.post('/checkout', form);
        store.dispatch('clearCart');
        router.push({ name: 'order-confirmation', params: { id: data.order.id } });
      } catch (e) {
        if (e.response?.status === 422) {
          errors.value = e.response.data.errors || {};
        } else if (e.response?.data?.message) {
          errors.value = { items: e.response.data.message };
        } else {
          errors.value = { items: 'Something went wrong. Please try again.' };
        }
      } finally {
        submitting.value = false;
      }
    };

    return { form, cartItems, subtotal, tax, total, submitting, errors, placeOrder };
  },
};
</script>
