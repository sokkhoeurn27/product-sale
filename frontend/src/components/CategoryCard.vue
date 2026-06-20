<template>
  <div 
    class="category-card" 
    :style="{ background: gradientStyle }"
    @click="$emit('select', active ? null : category.id)"
  >
    <div class="cat-icon">{{ icon }}</div>
    <h3 class="title is-5 has-text-white">{{ category.name }}</h3>
  </div>
</template>

<script>
export default {
  name: 'CategoryCard',
  props: {
    category: { type: Object, required: true },
    active: { type: Boolean, default: false }
  },
  computed: {
    icon() {
      const icons = {
        'Electronics': '📱',
        'Clothing': '👕',
        'Home & Garden': '🏡',
        'Sports': '⚽',
        'Books': '📚'
      };
      return icons[this.category.name] || '🛍️';
    },
    gradientStyle() {
      const gradients = {
        'Electronics': 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
        'Clothing': 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
        'Home & Garden': 'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
        'Sports': 'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)',
        'Books': 'linear-gradient(135deg, #fa709a 0%, #fee140 100%)'
      };
      return gradients[this.category.name] || 'linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%)';
    }
  }
};
</script>