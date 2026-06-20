<template>
  <section class="section" style="margin-top:3rem">
    <div class="container">
      <h1 class="title is-2">📋 Orders Management</h1>

      <div class="tabs mb-4">
        <ul>
          <li :class="{ 'is-active': filter === '' }"><a @click="filter = ''">All</a></li>
          <li :class="{ 'is-active': filter === 'pending' }"><a @click="filter = 'pending'">Pending</a></li>
          <li :class="{ 'is-active': filter === 'processing' }"><a @click="filter = 'processing'">Processing</a></li>
          <li :class="{ 'is-active': filter === 'shipped' }"><a @click="filter = 'shipped'">Shipped</a></li>
          <li :class="{ 'is-active': filter === 'delivered' }"><a @click="filter = 'delivered'">Delivered</a></li>
        </ul>
      </div>

      <table class="table is-fullwidth is-hoverable is-striped">
        <thead>
          <tr>
            <th>Order #</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="order in filteredOrders" :key="order.id">
            <td><strong>{{ order.order_number }}</strong></td>
            <td>{{ order.customer_name }}<br /><small class="has-text-grey">{{ order.customer_email }}</small></td>
            <td>${{ order.total }}</td>
            <td><span :class="['tag', statusClass(order.status)]">{{ order.status }}</span></td>
            <td>{{ new Date(order.created_at).toLocaleDateString() }}</td>
            <td>
              <div class="select is-small">
                <select @change="updateStatus(order, $event.target.value)">
                  <option v-for="s in statuses" :key="s" :value="s" :selected="s === order.status">{{ s }}</option>
                </select>
              </div>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Order Detail Modal -->
      <div :class="['modal', { 'is-active': showDetail }]">
        <div class="modal-background" @click="showDetail = false"></div>
        <div class="modal-card" v-if="selectedOrder">
          <header class="modal-card-head">
            <p class="modal-card-title">Order {{ selectedOrder.order_number }}</p>
            <button class="delete" @click="showDetail = false"></button>
          </header>
          <section class="modal-card-body">
            <p><strong>Customer:</strong> {{ selectedOrder.customer_name }}</p>
            <p><strong>Email:</strong> {{ selectedOrder.customer_email }}</p>
            <p><strong>Address:</strong> {{ selectedOrder.shipping_address }}</p>
            <hr />
            <table class="table is-fullwidth">
              <thead><tr><th>Item</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
              <tbody>
                <tr v-for="item in selectedOrder.items" :key="item.id">
                  <td>{{ item.product_name }}</td>
                  <td>{{ item.quantity }}</td>
                  <td>${{ item.price }}</td>
                  <td>${{ item.total }}</td>
                </tr>
              </tbody>
            </table>
          </section>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';

export default {
  name: 'AdminOrders',
  setup() {
    const orders = ref([]);
    const filter = ref('');
    const showDetail = ref(false);
    const selectedOrder = ref(null);
    const statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];

    const filteredOrders = computed(() => {
      if (!filter.value) return orders.value;
      return orders.value.filter(o => o.status === filter.value);
    });

    const statusClass = (status) => {
      const map = { pending: 'is-warning', processing: 'is-info', shipped: 'is-primary', delivered: 'is-success', cancelled: 'is-danger' };
      return map[status] || 'is-light';
    };

    const fetchOrders = async () => {
      const { data } = await axios.get('/admin/orders');
      orders.value = data.data || data;
    };

    const updateStatus = async (order, status) => {
      await axios.put(`/admin/orders/${order.id}/status`, { status });
      order.status = status;
    };

    onMounted(fetchOrders);

    return { orders, filter, filteredOrders, showDetail, selectedOrder, statuses, statusClass, updateStatus };
  },
};
</script>