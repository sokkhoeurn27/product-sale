import { reactive } from 'vue';
import api from '../services/api';

const state = reactive({
  cart: JSON.parse(localStorage.getItem('cart') || '[]'),
  user: JSON.parse(localStorage.getItem('auth_user') || 'null'),
  token: localStorage.getItem('auth_token'),
  notification: null,
});

const saveCart = () => {
  localStorage.setItem('cart', JSON.stringify(state.cart));
};

const store = {
  state,
  getters: {
    get isAuthenticated() {
      return Boolean(state.token);
    },
    get cartItems() {
      return state.cart;
    },
    get cartCount() {
      return state.cart.reduce((sum, item) => sum + item.quantity, 0);
    },
    get cartSubtotal() {
      return state.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    },
    get cartTax() {
      return store.getters.cartSubtotal * 0.10;
    },
    get cartTotal() {
      return store.getters.cartSubtotal + store.getters.cartTax;
    },
  },
  mutations: {
    SET_AUTH({ user, token }) {
      state.user = user;
      state.token = token;
      localStorage.setItem('auth_user', JSON.stringify(user));
      localStorage.setItem('auth_token', token);
    },

    CLEAR_AUTH() {
      state.user = null;
      state.token = null;
      localStorage.removeItem('auth_user');
      localStorage.removeItem('auth_token');
    },

    SET_CART(items) {
      state.cart = items;
      saveCart();
    },

    ADD_TO_CART(product) {
      const existing = state.cart.find(item => item.id === product.id);
      if (existing) {
        existing.quantity += 1;
      } else {
        state.cart.push({ ...product, quantity: 1 });
      }
      saveCart();
    },

    UPDATE_CART_ITEM({ id, quantity }) {
      const item = state.cart.find(item => item.id === id);
      if (item) {
        item.quantity = quantity;
        if (quantity <= 0) {
          state.cart = state.cart.filter(item => item.id !== id);
        }
      }
      saveCart();
    },

    REMOVE_FROM_CART(productId) {
      state.cart = state.cart.filter(item => item.id !== productId);
      saveCart();
    },

    CLEAR_CART() {
      state.cart = [];
      saveCart();
    },

    SET_NOTIFICATION(notification) {
      state.notification = notification;
      setTimeout(() => { state.notification = null; }, 3000);
    },
  },

  actions: {
    async register(payload) {
      const { data } = await api.post('/register', payload);
      store.commit('SET_AUTH', data);
      await store.dispatch('syncLocalCart');
      return data;
    },

    async login(payload) {
      const { data } = await api.post('/login', payload);
      store.commit('SET_AUTH', data);
      await store.dispatch('syncLocalCart');
      return data;
    },

    async logout() {
      if (state.token) {
        await api.post('/logout');
      }
      store.commit('CLEAR_AUTH');
      store.commit('CLEAR_CART');
    },

    async fetchCart() {
      if (!state.token) return;

      const { data } = await api.get('/cart');
      const items = data.map(item => ({
        ...item.product,
        quantity: item.quantity,
        cart_item_id: item.id,
      }));
      store.commit('SET_CART', items);
    },

    async syncLocalCart() {
      if (!state.token) return;

      if (state.cart.length === 0) {
        await store.dispatch('fetchCart');
        return;
      }

      const localItems = [...state.cart];
      store.commit('SET_CART', []);
      await Promise.all(localItems.map(item => api.post('/cart', {
        product_id: item.id,
        quantity: item.quantity,
      })));
      await store.dispatch('fetchCart');
    },

    async addToCart(product) {
      if (state.token) {
        await api.post('/cart', { product_id: product.id, quantity: 1 });
        await store.dispatch('fetchCart');
      } else {
        store.commit('ADD_TO_CART', product);
      }
      store.commit('SET_NOTIFICATION', { type: 'success', message: `${product.name} added to cart!` });
    },

    async updateCartItem(payload) {
      const item = state.cart.find(cartItem => cartItem.id === payload.id);

      if (state.token && item?.cart_item_id) {
        if (payload.quantity <= 0) {
          await api.delete(`/cart/${item.cart_item_id}`);
        } else {
          await api.put(`/cart/${item.cart_item_id}`, { quantity: payload.quantity });
        }
        await store.dispatch('fetchCart');
      } else {
        store.commit('UPDATE_CART_ITEM', payload);
      }
    },

    async removeFromCart(productId) {
      const item = state.cart.find(cartItem => cartItem.id === productId);

      if (state.token && item?.cart_item_id) {
        await api.delete(`/cart/${item.cart_item_id}`);
        await store.dispatch('fetchCart');
      } else {
        store.commit('REMOVE_FROM_CART', productId);
      }
    },

    async clearCart() {
      if (state.token) {
        await api.delete('/cart');
      }
      store.commit('CLEAR_CART');
    },
  },
  commit(mutation, payload) {
    store.mutations[mutation]?.(payload);
  },
  dispatch(action, payload) {
    return store.actions[action]?.(payload);
  },
  install(app) {
    app.config.globalProperties.$store = store;
  },
};

export const useStore = () => store;
export default store;
