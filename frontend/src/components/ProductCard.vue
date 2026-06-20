<template>
  <div class="card product-card">
    <!-- Product Image -->
    <div class="card-image">
      <figure class="image product-image">
        <img
          v-if="product.image"
          :src="product.image"
          :alt="product.name"
        />
        <div v-else class="product-image-placeholder">
          {{ product.name.charAt(0).toUpperCase() }}
        </div>
      </figure>
    </div>

    <!-- Content -->
    <div class="card-content product-content">
      <p class="title is-5 product-title">
        {{ product.name }}
      </p>

      <p class="subtitle is-6 category-text">
        {{ product.category?.name || "Uncategorized" }}
      </p>

      <!-- <p class="description">
        {{ product.description?.substring(0, 80) || "No description available." }}
        <span v-if="product.description?.length > 80">...</span>
      </p> -->

      <div class="product-info">
        <span class="price-tag">
          ${{ Number(product.price).toFixed(2) }}
        </span>

        <span
          class="tag stock-badge"
          :class="product.stock > 0 ? 'is-success' : 'is-danger'"
        >
          {{ product.stock > 0
            ? `${product.stock} Available`
            : 'Out of Stock' }}
        </span>
      </div>
    </div>

    <!-- Footer -->
    <footer class="card-footer">
      <router-link
        :to="`/products/${product.id}`"
        class="card-footer-item details-btn"
      >
        View Details
      </router-link>

      <a
        class="card-footer-item cart-btn"
        :class="{ disabled: product.stock <= 0 }"
        @click.prevent="product.stock > 0 && addToCart(product)"
      >
        🛒 Add to Cart
      </a>
    </footer>
  </div>
</template>

<script>
import { useStore } from "../store";

export default {
  name: "ProductCard",

  props: {
    product: {
      type: Object,
      required: true,
    },
  },

  setup() {
    const store = useStore();

    const addToCart = (product) => {
      store.dispatch("addToCart", product);
    };

    return { addToCart };
  },
};
</script>

<style scoped>
.product-card {
  height: 100%;
  display: flex;
  flex-direction: column;
  border-radius: 16px;
  overflow: hidden;
  transition: all 0.3s ease;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
}

.product-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
}

/* Product Image */
.product-image {
  height: 150px;
  overflow: hidden;
  
}

.product-image img {
  width: 100%;
  height: 220px;
  object-fit: cover;
  transition: transform 0.3s ease;

}

.product-image-placeholder {
  height: 150px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(
    135deg,
    #3273dc,
    #48c78e
  );
  color: white;
  font-size: 2rem;
  font-weight: bold;
}

/* Content */
.product-content {
  display: flex;
  flex-direction: column;
  flex: 1;
}

.product-title {
  margin-bottom: 8px !important;
}

.category-text {
  color: #777;
  margin-bottom: 12px !important;
}

.description {
  color: #666;
  line-height: 1;
  flex: 1;
}

/* Price & Stock */
.product-info {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 10px;
}

.price-tag {
  font-size: 1rem;
  font-weight: 700;
  color: #00a86b;
}

.stock-badge {
  font-size: 0.6.5rem;
  border-radius: 999px;
  padding: 5px 10px;
}

/* Footer */
.card-footer {
  border-top: 1px solid #eee;
}

.details-btn {
  background: #139f73;
  color: white !important;
  font-weight: 700;
  font-size: 0.6rem;
}

.cart-btn {
  background: #2876c9;
  font-weight: 900;
  font-size: 0.6rem;
  color: white !important;
  transition: 0.3s;

}

.cart-btn:hover {
  background: #3273dc;
  color: white !important;
}

.disabled {
  pointer-events: none;
  opacity: 0.5;
}

/* Mobile */
@media (max-width: 768px) {
  .product-image,
  .product-image img,
  .product-image-placeholder {
    height: 180px;
  }
}
</style>