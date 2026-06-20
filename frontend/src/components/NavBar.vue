<template>
  <nav class="navbar is-info is-fixed-top custom-navbar" role="navigation">
    <div class="container">
      <!-- Logo -->
      <div class="navbar-brand">
        <router-link
          to="/"
          class="navbar-item logo"
          @click="closeMenu"
        >
          🛒 ProductSale
        </router-link>

        <button
          class="navbar-burger"
          :class="{ 'is-active': isOpen }"
          @click="toggleMenu"
          aria-label="menu"
        >
          <span></span>
          <span></span>
          <span></span>
        </button>
      </div>

      <!-- Menu -->
      <div
        class="navbar-menu"
        :class="{ 'is-active': isOpen }"
      >
        <div class="navbar-start">
          <router-link
            to="/"
            class="navbar-item"
            @click="closeMenu"
          >
            Home
          </router-link>

          <router-link
            to="/products"
            class="navbar-item"
            @click="closeMenu"
          >
            Products
          </router-link>

          <router-link
            to="/admin"
            class="navbar-item"
            @click="closeMenu"
          >
            Admin
          </router-link>

          <router-link
            v-if="isAuthenticated"
            to="/wishlist"
            class="navbar-item"
            @click="closeMenu"
          >
            Wishlist
          </router-link>

          <router-link
            v-if="isAuthenticated"
            to="/orders"
            class="navbar-item"
            @click="closeMenu"
          >
            Orders
          </router-link>
        </div>

        <div class="navbar-end">
          <router-link
            to="/cart"
            class="navbar-item cart-link"
            @click="closeMenu"
          >
            🛒 Cart

            <span
              v-if="cartCount > 0"
              class="cart-badge"
            >
              {{ cartCount }}
            </span>
          </router-link>

          <router-link
            v-if="isAuthenticated"
            to="/profile"
            class="navbar-item"
            @click="closeMenu"
          >
            Profile
          </router-link>

          <a
            v-if="isAuthenticated"
            class="navbar-item"
            @click="logout"
          >
            Logout
          </a>

          <template v-else>
            <router-link to="/login" class="navbar-item" @click="closeMenu">Login</router-link>
            <router-link to="/register" class="navbar-item" @click="closeMenu">Register</router-link>
          </template>
        </div>
      </div>
    </div>
  </nav>

  <!-- Notification -->
  
</template>

<script>
import { computed, ref } from "vue";
import { useRouter } from "vue-router";
import { useStore } from "../store";

export default {
  name: "NavBar",

  setup() {
    const store = useStore();
    const router = useRouter();
    const isOpen = ref(false);

    const toggleMenu = () => {
      isOpen.value = !isOpen.value;
    };

    const closeMenu = () => {
      isOpen.value = false;
    };

    const dismissNotification = () => {
      store.state.notification = null;
    };

    const logout = async () => {
      await store.dispatch("logout");
      closeMenu();
      router.push("/login");
    };

    return {
      isAuthenticated: computed(() => store.getters.isAuthenticated),
      cartCount: computed(() => store.getters.cartCount),
      notification: computed(() => store.state.notification),
      isOpen,
      toggleMenu,
      closeMenu,
      dismissNotification,
      logout,
    };
  },
};
</script>

<style scoped>
/* Navbar */
.custom-navbar {
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
}

.logo {
  font-size: 1.2rem;
  font-weight: bold;
}

/* Active Route */
.router-link-active {
  font-weight: 700;
  border-bottom: 3px solid white;
}

/* Cart Badge */
.cart-link {
  position: relative;
}

.cart-badge {
  background: #ff3860;
  color: white;
  border-radius: 999px;
  padding: 2px 8px;
  font-size: 12px;
  margin-left: 8px;
  font-weight: bold;
}

/* Notification */
.custom-notification {
  position: fixed;
  top: 70px;
  right: 20px;
  z-index: 999;
  min-width: 300px;
  box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
}

/* Animation */
.fade-enter-active,
.fade-leave-active {
  transition: all 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
  transform: translateY(-15px);
}

/* Mobile */
@media screen and (max-width: 768px) {
  .custom-notification {
    left: 10px;
    right: 10px;
    min-width: auto;
  }

  .navbar-menu {
    background: white;
    border-radius: 0 0 10px 10px;
  }
}
</style>
