<template>
  <section class="section" style="margin-top:3rem">
    <div class="container">
      <div class="is-flex is-justify-content-space-between is-align-items-center mb-4">
        <h1 class="title is-2">📦 Products Management</h1>
        <button class="button is-success" @click="openModal()">+ Add Product</button>
      </div>

      <table class="table is-fullwidth is-hoverable is-striped">
        <thead>
          <tr>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="product in products" :key="product.id">
            <td><strong>{{ product.name }}</strong></td>
            <td>{{ product.category?.name || '-' }}</td>
            <td>${{ product.price }}</td>
            <td>{{ product.stock }}</td>
            <td><span :class="['tag', product.is_active ? 'is-success' : 'is-danger']">{{ product.is_active ? 'Active' : 'Inactive' }}</span></td>
            <td>
              <button class="button is-small is-info mr-1" @click="openModal(product)">Edit</button>
              <button class="button is-small is-danger" @click="deleteProduct(product)">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Modal -->
      <div :class="['modal', { 'is-active': showModal }]">
        <div class="modal-background" @click="showModal = false"></div>
        <div class="modal-card">
          <header class="modal-card-head">
            <p class="modal-card-title">{{ editingProduct ? 'Edit' : 'Add' }} Product</p>
            <button class="delete" @click="showModal = false"></button>
          </header>
          <section class="modal-card-body">
            <div class="field">
              <label class="label">Name *</label>
              <input class="input" v-model="form.name" />
            </div>
            <div class="field">
              <label class="label">Category</label>
              <div class="select is-fullwidth">
                <select v-model="form.category_id">
                  <option :value="null">-- None --</option>
                  <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                </select>
              </div>
            </div>
            <div class="field">
              <label class="label">Description</label>
              <textarea class="textarea" v-model="form.description"></textarea>
            </div>
            <div class="columns">
              <div class="column">
                <div class="field">
                  <label class="label">Price *</label>
                  <input class="input" type="number" step="0.01" v-model="form.price" />
                </div>
              </div>
              <div class="column">
                <div class="field">
                  <label class="label">Stock *</label>
                  <input class="input" type="number" v-model="form.stock" />
                </div>
              </div>
            </div>
            <div class="field">
              <label class="checkbox">
                <input type="checkbox" v-model="form.is_active" />
                Active
              </label>
            </div>
            <p v-if="formErrors" class="notification is-danger is-light">{{ formErrors }}</p>
          </section>
          <footer class="modal-card-foot">
            <button class="button is-success" :class="{ 'is-loading': saving }" @click="saveProduct">Save</button>
            <button class="button" @click="showModal = false">Cancel</button>
          </footer>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
import { ref, onMounted, reactive } from 'vue';
import axios from 'axios';

export default {
  name: 'AdminProducts',
  setup() {
    const products = ref([]);
    const categories = ref([]);
    const showModal = ref(false);
    const editingProduct = ref(null);
    const saving = ref(false);
    const formErrors = ref('');

    const form = reactive({
      name: '',
      description: '',
      category_id: null,
      price: '',
      stock: '',
      is_active: true,
    });

    const fetchProducts = async () => {
      const { data } = await axios.get('/products', { params: { per_page: 100 } });
      products.value = data.data;
    };

    const fetchCategories = async () => {
      const { data } = await axios.get('/categories');
      categories.value = data;
    };

    const openModal = (product = null) => {
      editingProduct.value = product;
      formErrors.value = '';
      if (product) {
        Object.assign(form, {
          name: product.name,
          description: product.description || '',
          category_id: product.category_id,
          price: product.price,
          stock: product.stock,
          is_active: product.is_active,
        });
      } else {
        Object.assign(form, { name: '', description: '', category_id: null, price: '', stock: '', is_active: true });
      }
      showModal.value = true;
    };

    const saveProduct = async () => {
      saving.value = true;
      formErrors.value = '';

      try {
        if (editingProduct.value) {
          await axios.put(`/admin/products/${editingProduct.value.id}`, form);
        } else {
          await axios.post('/admin/products', form);
        }
        showModal.value = false;
        fetchProducts();
      } catch (e) {
        formErrors.value = e.response?.data?.message || 'Validation error';
        if (e.response?.data?.errors) {
          const errs = Object.values(e.response.data.errors).flat().join(' ');
          formErrors.value = errs;
        }
      } finally {
        saving.value = false;
      }
    };

    const deleteProduct = async (product) => {
      if (confirm(`Delete "${product.name}"?`)) {
        await axios.delete(`/admin/products/${product.id}`);
        fetchProducts();
      }
    };

    onMounted(() => {
      fetchProducts();
      fetchCategories();
    });

    return { products, categories, showModal, editingProduct, form, saving, formErrors, openModal, saveProduct, deleteProduct };
  },
};
</script>