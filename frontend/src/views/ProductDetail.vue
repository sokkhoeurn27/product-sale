<template>
  <section class="section" style="margin-top: 3rem">
    <div class="container">
      <!-- Loading Skeleton/State -->
      <div v-if="loading" class="has-text-centered my-6 py-6">
        <button class="button is-loading is-large is-ghost">Loading product details...</button>
      </div>

      <!-- Main Product View -->
      <div v-else-if="product" class="columns is-desktop">
        <!-- Left Column: Product Image Placeholder -->
        <div class="column is-5-desktop">
          <div class="product-image-placeholder has-background-light is-flex is-justify-content-center is-align-items-center image-wrapper" style="height: 450px; border-radius: 12px; position: sticky; top: 2rem;">
            <span style="font-size: 7rem" class="has-text-weight-bold has-text-grey-lighter">
              {{ product.name ? product.name.charAt(0).toUpperCase() : 'P' }}
            </span>
          </div>
        </div>

        <!-- Right Column: Product Info & Actions -->
        <div class="column is-7-desktop">
          <!-- Breadcrumb Navigation -->
          <nav class="breadcrumb mb-4" aria-label="breadcrumbs">
            <ul>
              <li><router-link to="/">Home</router-link></li>
              <li><router-link to="/products">Products</router-link></li>
              <li class="is-active"><a href="#" aria-current="page">{{ product.name }}</a></li>
            </ul>
          </nav>

          <h1 class="title is-2 mb-2">{{ product.name }}</h1>
          <p class="subtitle is-5 has-text-grey mb-4">{{ product.category?.name || 'Uncategorized' }}</p>
          <p class="is-size-5 mb-5 has-text-dark" style="line-height: 1.6;">{{ product.description }}</p>

          <!-- Price and Stock Badges -->
          <div class="is-flex is-align-items-center mb-5">
            <span class="has-text-weight-bold is-size-3">${{ product.price }}</span>
            <span :class="['tag ml-3 is-medium', product.stock > 0 ? 'is-success is-light' : 'is-danger is-light']">
              {{ product.stock > 0 ? `${product.stock} in stock` : 'Out of stock' }}
            </span>
          </div>

          <!-- Inline Status/Feedback Banner -->
          <div v-if="uiMessage.text" :class="['notification py-2 px-4 mb-4', uiMessage.type === 'success' ? 'is-success is-light' : 'is-danger is-light']">
            {{ uiMessage.text }}
          </div>

          <!-- Purchase Panel Box -->
          <div class="box has-background-white-bis p-5 mb-5" v-if="product.stock > 0">
            <div class="columns is-mobile is-vcentered">
              <div class="column">
                <label class="label is-small has-text-grey">Quantity</label>
                <div class="field has-addons">
                  <div class="control">
                    <button class="button" @click="adjustQuantity(-1)" :disabled="quantity <= 1">—</button>
                  </div>
                  <div class="control">
                    <input 
                      class="input has-text-centered" 
                      type="number" 
                      v-model.number="quantity" 
                      min="1" 
                      :max="product.stock" 
                      style="width: 70px" 
                    />
                  </div>
                  <div class="control">
                    <button class="button" @click="adjustQuantity(1)" :disabled="quantity >= product.stock">+</button>
                  </div>
                </div>
              </div>
              <div class="column has-text-right">
                <p class="heading has-text-grey mb-0">Total Price</p>
                <p class="title is-4">${{ totalPrice }}</p>
              </div>
            </div>

            <div class="buttons mt-4">
              <button 
                class="button is-success is-medium is-fullwidth" 
                :class="{'is-loading': addingToCart}"
                @click="addToCart"
              >
                Add to Cart
              </button>
            </div>
          </div>

          <!-- Quick Actions Panel -->
          <div class="buttons mb-6">
            <button 
              class="button is-warning is-light" 
              :class="{'is-loading': addingToWishlist}" 
              @click="addToWishlist"
            >
              Add to Wishlist
            </button>
            <button class="button is-light" @click="$router.back()">Back</button>
          </div>

          <!-- Reviews Section Container -->
          <div class="box">
            <h2 class="title is-4 mb-4">Customer Reviews ({{ reviews.length }})</h2>

            <div v-if="reviews.length === 0" class="has-text-grey mb-5 is-italic">No reviews yet. Be the first to leave one!</div>

            <!-- Review List Split out dynamically -->
            <div class="review-list">
              <article v-for="review in reviews" :key="review.id" class="media py-3 border-bottom-light">
                <div class="media-content">
                  <div class="content">
                    <div class="is-flex is-justify-content-between is-align-items-center">
                      <strong>{{ review.user?.name || 'Customer' }}</strong>
                      <span class="has-text-warning" :aria-label="`Rating: ${review.rating} stars`">
                        {{ '★'.repeat(review.rating) }}{{ '☆'.repeat(5 - review.rating) }}
                      </span>
                    </div>
                    <p class="has-text-grey-dark mt-2 mb-0">{{ review.comment }}</p>
                  </div>
                </div>
              </article>
            </div>

            <hr class="my-5" />

            <!-- New Review Form Submission -->
            <form @submit.prevent="submitReview" class="mt-4">
              <h3 class="title is-5 mb-3">Write a Review</h3>
              
              <div v-if="reviewError" class="notification is-danger is-light py-2 px-4 mb-4">
                {{ reviewError }}
              </div>

              <!-- Interactive Star Rating Input Component Selector -->
              <div class="field mb-3">
                <label class="label">Your Rating</label>
                <div class="control star-rating">
                  <span 
                    v-for="star in 5" 
                    :key="star" 
                    class="star-input"
                    :class="{ 'filled': star <= reviewForm.rating }"
                    @click="reviewForm.rating = star"
                  >
                    ★
                  </span>
                </div>
              </div>

              <div class="field mb-4">
                <label class="label">Comment</label>
                <div class="control">
                  <textarea 
                    v-model="reviewForm.comment" 
                    class="textarea" 
                    placeholder="What did you think of the quality, fit, or delivery speed?"
                    rows="3"
                    required
                  ></textarea>
                </div>
              </div>

              <button 
                class="button is-info" 
                type="submit" 
                :disabled="submittingReview" 
                :class="{'is-loading': submittingReview}"
              >
                Submit Review
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
import { ref, computed, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useStore } from '../store';
import api from '../services/api';

export default {
  name: 'ProductDetail',
  setup() {
    const route = useRoute();
    const router = useRouter();
    const store = useStore();

    // Data references
    const product = ref(null);
    const reviews = ref([]);
    const reviewForm = ref({ rating: 5, comment: '' });
    const reviewError = ref('');
    const quantity = ref(1);

    // Dynamic Tracking UI Status States
    const loading = ref(true);
    const addingToCart = ref(false);
    const addingToWishlist = ref(false);
    const submittingReview = ref(false);
    const uiMessage = ref({ type: '', text: '' });

    // Computed Properties
    const totalPrice = computed(() => {
      if (!product.value) return 0;
      return (product.value.price * quantity.value).toFixed(2);
    });

    const triggerNotification = (type, text) => {
      uiMessage.value = { type, text };
      setTimeout(() => {
        uiMessage.value = { type: '', text: '' };
      }, 4000);
    };

    const fetchProduct = async () => {
      try {
        const [productRes, reviewsRes] = await Promise.all([
          api.get(`/products/${route.params.id}`),
          api.get(`/products/${route.params.id}/reviews`)
        ]);
        product.value = productRes.data;
        reviews.value = reviewsRes.data;
      } catch (error) {
        console.error('Failed to resolve data payload:', error);
        router.push('/products');
      } finally {
        loading.value = false;
      }
    };

    const adjustQuantity = (amount) => {
      const target = quantity.value + amount;
      if (target >= 1 && target <= product.value.stock) {
        quantity.value = target;
      }
    };

    const addToCart = async () => {
      if (quantity.value < 1 || quantity.value > product.value.stock) return;
      
      addingToCart.value = true;
      try {
        await store.dispatch('addToCart', { 
          product: product.value, 
          quantity: quantity.value 
        });
        triggerNotification('success', `Successfully added ${quantity.value} item(s) to your cart.`);
      } catch {
        triggerNotification('danger', 'Could not add items to cart. Please try again.');
      } finally {
        addingToCart.value = false;
      }
    };

    const addToWishlist = async () => {
      addingToWishlist.value = true;
      try {
        await api.post('/wishlist', { product_id: product.value.id });
        triggerNotification('success', 'Added to your favorites wishlist.');
      } catch {
        router.push({ name: 'login', query: { redirect: route.fullPath } });
      } finally {
        addingToWishlist.value = false;
      }
    };

    const submitReview = async () => {
      reviewError.value = '';
      if (!reviewForm.value.comment.trim()) {
        reviewError.value = 'Review comment cannot be left completely blank.';
        return;
      }

      submittingReview.value = true;
      try {
        await api.post(`/products/${product.value.id}/reviews`, reviewForm.value);
        
        // Refresh component reviews listing asynchronously
        const { data } = await api.get(`/products/${product.value.id}/reviews`);
        reviews.value = data;
        
        // Form Clear reset state
        reviewForm.value.comment = '';
        reviewForm.value.rating = 5;
        triggerNotification('success', 'Thank you! Your feedback review has been published.');
      } catch (e) {
        reviewError.value = e.response?.data?.message || 'Please log in to review this item.';
      } finally {
        submittingReview.value = false;
      }
    };

    onMounted(fetchProduct);

    return { 
      product, reviews, reviewForm, reviewError, loading, quantity, totalPrice,
      addingToCart, addingToWishlist, submittingReview, uiMessage,
      adjustQuantity, addToCart, addToWishlist, submitReview 
    };
  },
};
</script>

<style scoped>
.border-bottom-light {
  border-bottom: 1px solid #f5f5f5;
}
.star-rating {
  display: flex;
  gap: 0.25rem;
  font-size: 1.5rem;
}
.star-input {
  cursor: pointer;
  color: #dbdbdb;
  transition: color 0.1s ease-in-out;
}
.star-input:hover,
.star-input.filled {
  color: #ffdd57;
}
.image-wrapper {
  transition: transform 0.3s ease;
}
.image-wrapper:hover {
  transform: scale(1.02);
}
</style>