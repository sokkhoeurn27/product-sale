<template>
  <section class="dashboard-container">
    
    <!-- 1. Header (Matches Image: Dashboard + Welcome) -->
    <div class="level header-level mb-5">
      <div class="level-left">
        <div>
          <h2 class="title is-4 has-text-dark">Dashboard</h2>
          <p class="subtitle is-6 has-text-grey">Welcome back, Admin 👋</p>
        </div>
      </div>
      <div class="level-right">
        <button 
          class="button is-white is-shadow-sm has-text-grey" 
          @click="fetchDashboardData"
          :class="{ 'is-loading': isLoading }"
        >
          <span class="icon"><i class="fas fa-sync-alt"></i></span>
        </button>
      </div>
    </div>

    <!-- 2. Four Statistics Cards (Matches Image) -->
    <div class="columns is-variable is-3 mb-6">
      
      <!-- Total Products -->
      <div class="column is-3">
        <div class="stat-card-simple">
          <div class="stat-header">
            <span class="icon-box bg-blue"><i class="fas fa-box-open has-text-white"></i></span>
            <span class="trend is-success">+12.5%</span>
          </div>
          <div class="stat-body mt-3">
            <p class="label">Total Products</p>
            <h3 class="title is-4">{{ stats.products }}</h3>
            <small class="has-text-grey">vs last month</small>
          </div>
        </div>
      </div>

      <!-- Total Orders -->
      <div class="column is-3">
        <div class="stat-card-simple">
          <div class="stat-header">
            <span class="icon-box bg-purple"><i class="fas fa-shopping-bag has-text-white"></i></span>
            <span class="trend is-success">+8.2%</span>
          </div>
          <div class="stat-body mt-3">
            <p class="label">Total Orders</p>
            <h3 class="title is-4">{{ stats.orders }}</h3>
            <small class="has-text-grey">vs last month</small>
          </div>
        </div>
      </div>

      <!-- Total Revenue -->
      <div class="column is-3">
        <div class="stat-card-simple">
          <div class="stat-header">
            <span class="icon-box bg-green"><i class="fas fa-wallet has-text-white"></i></span>
            <span class="trend is-success">+18.4%</span>
          </div>
          <div class="stat-body mt-3">
            <p class="label">Total Revenue</p>
            <h3 class="title is-4">{{ formatCurrency(stats.revenue) }}</h3>
            <small class="has-text-grey">YTD Revenue</small>
          </div>
        </div>
      </div>

      <!-- Active Customers (New) -->
      <div class="column is-3">
        <div class="stat-card-simple">
          <div class="stat-header">
            <span class="icon-box bg-orange"><i class="fas fa-users has-text-white"></i></span>
            <span class="trend is-danger">-2.1%</span>
          </div>
          <div class="stat-body mt-3">
            <p class="label">Active Customers</p>
            <h3 class="title is-4">{{ stats.customers }}</h3>
            <small class="has-text-grey">Currently active</small>
          </div>
        </div>
      </div>

    </div>

    <!-- 3. Charts Section (Matches Image: Revenue & Orders) -->
    <div class="columns is-variable is-6 mb-6">
      
      <!-- Revenue Overview (Line Chart Mockup) -->
      <div class="column is-8">
        <div class="content-card">
          <div class="card-header is-flex is-justify-content-space-between">
            <div>
              <h4 class="title is-5">Revenue Overview</h4>
              <p class="is-size-7 has-text-grey">Jan - Aug 2026</p>
            </div>
            <div class="has-text-right">
              <span class="tag is-success is-light">YTD +18.4%</span>
            </div>
          </div>
          
          <!-- CSS Only Line Chart Mockup -->
          <div class="chart-container mt-5">
            <div class="chart-mock-line">
              <!-- Simulated Line using SVG -->
              <svg viewBox="0 0 100 40" class="w-100" preserveAspectRatio="none">
                <defs>
                  <linearGradient id="gradientLine" x1="0" x2="0" y1="0" y2="1">
                    <stop offset="0%" stop-color="#48c78e" stop-opacity="0.5"/>
                    <stop offset="100%" stop-color="#48c78e" stop-opacity="0"/>
                  </linearGradient>
                </defs>
                <path d="M0,35 Q10,30 20,25 T40,15 T60,20 T80,10 T100,5" fill="none" stroke="#48c78e" stroke-width="1" />
                <path d="M0,35 Q10,30 20,25 T40,15 T60,20 T80,10 T100,5 V40 H0 Z" fill="url(#gradientLine)" stroke="none" />
              </svg>
            </div>
            <div class="chart-labels is-flex is-justify-content-space-between mt-2">
              <span class="is-size-7 has-text-grey">Jan</span>
              <span class="is-size-7 has-text-grey">Feb</span>
              <span class="is-size-7 has-text-grey">Mar</span>
              <span class="is-size-7 has-text-grey">Apr</span>
              <span class="is-size-7 has-text-grey">May</span>
              <span class="is-size-7 has-text-grey">Jun</span>
              <span class="is-size-7 has-text-grey">Jul</span>
              <span class="is-size-7 has-text-grey">Aug</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Orders by Month (Bar Chart Mockup) -->
      <div class="column is-4">
        <div class="content-card h-100">
          <div class="card-header mb-5">
            <h4 class="title is-5">Orders by Month</h4>
          </div>
          <div class="chart-container">
            <div class="chart-mock-bar is-flex is-align-items-flex-end is-justify-content-space-between">
              <!-- Bars with random heights to simulate data -->
              <div class="bar-group text-center">
                <div class="bar bg-light" style="height: 40%;"></div>
                <span class="is-size-7 has-text-grey mt-2">May</span>
              </div>
              <div class="bar-group text-center">
                <div class="bar bg-primary" style="height: 65%;"></div>
                <span class="is-size-7 has-text-grey mt-2">Jun</span>
              </div>
              <div class="bar-group text-center">
                <div class="bar bg-primary" style="height: 85%;"></div>
                <span class="is-size-7 has-text-grey mt-2">Jul</span>
              </div>
              <div class="bar-group text-center">
                <div class="bar bg-light" style="height: 50%;"></div>
                <span class="is-size-7 has-text-grey mt-2">Aug</span>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- 4. Bottom Section: Quick Actions & Recent Orders -->
    <div class="columns">
      
      <!-- Left: Quick Actions (Clean Buttons) -->
      <div class="column is-3">
        <div class="content-card h-100">
          <h3 class="title is-5 mb-4">Quick Actions</h3>
          <div class="buttons is-fullwidth is-flex-direction-column">
            <router-link to="/admin/products/create" class="button is-primary is-light is-justify-content-flex-start">
              <span class="icon"><i class="fas fa-plus"></i></span>
              <span>Add Product</span>
            </router-link>
            <router-link to="/admin/orders" class="button is-info is-light is-justify-content-flex-start">
              <span class="icon"><i class="fas fa-list"></i></span>
              <span>View Orders</span>
            </router-link>
            <router-link to="/admin/customers" class="button is-warning is-light is-justify-content-flex-start">
              <span class="icon"><i class="fas fa-users"></i></span>
              <span>Customers</span>
            </router-link>
          </div>
        </div>
      </div>

      <!-- Right: Recent Orders Table -->
      <div class="column is-9">
        <div class="content-card h-100">
          <div class="card-header is-flex is-justify-content-space-between is-align-items-center mb-4">
            <h3 class="title is-5">Recent Orders</h3>
            <router-link to="/admin/orders" class="is-size-7 has-text-primary has-text-weight-bold">View All</router-link>
          </div>

          <div class="table-container">
            <table class="table is-fullwidth is-hoverable">
              <thead>
                <tr>
                  <th>Order ID</th>
                  <th>Customer</th>
                  <th>Date</th>
                  <th class="has-text-right">Amount</th>
                  <th class="has-text-centered">Status</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="order in recentOrders" :key="order.id">
                  <td><span class="has-text-weight-bold has-text-dark">#{{ order.order_number }}</span></td>
                  <td>
                    <div class="media is-align-items-center">
                      <div class="media-left">
                        <p class="image is-32x32">
                          <img class="is-rounded" :src="order.avatar || 'https://picsum.photos/seed/'+order.id+'/32/32'" alt="Avatar">
                        </p>
                      </div>
                      <div class="media-content">
                        <p class="is-size-6 has-text-weight-bold">{{ order.customer_name }}</p>
                      </div>
                    </div>
                  </td>
                  <td class="has-text-grey">{{ formatDate(order.created_at) }}</td>
                  <td class="has-text-right has-text-weight-bold">{{ formatCurrency(order.total) }}</td>
                  <td class="has-text-centered">
                    <span :class="statusClass(order.status)" class="tag is-rounded is-light">
                      {{ capitalize(order.status) }}
                    </span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>

  </section>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

// --- State ---
// Updated to match the image data
const stats = ref({ 
  products: 284, 
  orders: 431, 
  revenue: 38900.00, 
  customers: 1204 
});
const recentOrders = ref([]);
const isLoading = ref(false);
const error = ref(null);

// --- Helpers ---
const statusClass = (status) => {
  const map = {
    pending: 'is-warning',
    processing: 'is-info',
    shipped: 'is-primary',
    delivered: 'is-success',
    cancelled: 'is-danger'
  };
  return map[status] || 'is-light';
};

const capitalize = (s) => s ? s.charAt(0).toUpperCase() + s.slice(1) : '';

const formatCurrency = (value) => {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD'
  }).format(value);
};

const formatDate = (dateString) => {
  if (!dateString) return '-';
  return new Date(dateString).toLocaleDateString();
};

// --- Actions ---
const fetchDashboardData = async () => {
  isLoading.value = true;
  error.value = null;
  
  try {
    // Fetching data
    const [productsRes, ordersRes] = await Promise.all([
      axios.get('/products', { params: { per_page: 1 } }),
      axios.get('/admin/orders', { params: { per_page: 5 } })
    ]);

    // Mapping stats
    stats.value.products = productsRes.data.total || 0;
    const orders = ordersRes.data.data || ordersRes.data;
    stats.value.orders = ordersRes.data.total || orders.length;
    
    const totalRevenue = orders.reduce((sum, order) => {
      const amount = parseFloat(order.total || order.grand_total || 0);
      return sum + amount;
    }, 0);
    
    stats.value.revenue = totalRevenue;
    recentOrders.value = orders.slice(0, 5);

    // Mock "Mia Hoffman" order if empty or for demo purposes
    if (recentOrders.value.length === 0) {
        recentOrders.value = [
            { id: 1, order_number: 'ORD-8821', customer_name: 'Mia Hoffman', email: 'mia@example.com', total: 120.50, status: 'delivered', created_at: new Date().toISOString() },
            { id: 2, order_number: 'ORD-8820', customer_name: 'John Doe', email: 'john@example.com', total: 85.00, status: 'processing', created_at: new Date().toISOString() },
        ];
    }

  } catch (err) {
    console.error("Dashboard Error:", err);
    // Don't alert, just use mock data if API fails for demo
    error.value = "Could not load live data. Showing demo data.";
  } finally {
    isLoading.value = false;
  }
};

onMounted(() => {
  fetchDashboardData();
});
</script>

<style scoped>
.dashboard-container {
  padding: 1.5rem;
  background-color: #f3f4f6; /* Light grey background like the image */
  min-height: 100vh;
}

/* Header */
.header-level {
  background-color: transparent !important;
}

/* Stat Cards (Clean White Look) */
.stat-card-simple {
  background: white;
  padding: 1.5rem;
  border-radius: 1rem;
  box-shadow: 0 1px 3px rgba(0,0,0,0.1);
  height: 100%;
  border: 1px solid rgba(0,0,0,0.02);
}

.stat-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.icon-box {
  width: 40px;
  height: 40px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.2rem;
}

.bg-blue { background-color: #3b82f6; }
.bg-purple { background-color: #8b5cf6; }
.bg-green { background-color: #10b981; }
.bg-orange { background-color: #f59e0b; }

.trend {
  font-size: 0.85rem;
  font-weight: 600;
  padding: 2px 8px;
  border-radius: 20px;
}
.trend.is-success { background-color: #d1fae5; color: #065f46; }
.trend.is-danger { background-color: #fee2e2; color: #991b1b; }

/* Content Cards */
.content-card {
  background: white;
  padding: 1.5rem;
  border-radius: 1rem;
  box-shadow: 0 1px 3px rgba(0,0,0,0.1);
  height: 100%;
}

/* Chart Mockups */
.chart-container {
  height: 200px;
  width: 100%;
  position: relative;
}

.chart-mock-line {
  height: 100%;
  width: 100%;
}

.chart-mock-bar {
  height: 100%;
  padding-bottom: 20px;
}

.bar-group {
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: flex-end;
  height: 100%;
}

.bar {
  width: 20px;
  border-radius: 4px 4px 0 0;
  margin: 0 auto;
  transition: height 0.5s ease;
}

.bg-light { background-color: #e2e8f0; }
.bg-primary { background-color: #48c78e; }

/* Mobile Adjustments */
@media (max-width: 768px) {
  .columns.is-variable {
    --columnGap: 0.75rem;
  }
  .chart-container {
    height: 150px;
  }
}
</style>