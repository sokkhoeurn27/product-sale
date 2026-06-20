<template>
  <div id="app">
    <NavBar />
    <router-view />
    <FooterSection />
  </div>
</template>

<script>
import NavBar from './components/NavBar.vue';
import FooterSection from './components/FooterSection.vue';

export default {
  name: 'App',
  components: { NavBar, FooterSection },
};
</script>

<style>
@import '/node_modules/bulma/css/bulma.css';

body {
  font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background-color: #f9fafb; /* Light grey background */
  color: #1f2937;
}

/* Hero Section */
.hero-banner {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 5rem 1.5rem;
  border-bottom-left-radius: 2rem;
  border-bottom-right-radius: 2rem;
}

/* Category Cards */
.category-card {
  border-radius: 1rem;
  padding: 1.5rem;
  color: white;
  cursor: pointer;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  min-height: 140px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  text-align: center;
}
.category-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0,0,0,0.15);
}
.category-card .cat-icon {
  font-size: 2.5rem;
  margin-bottom: 0.5rem;
}

/* Modern Product Cards */
.modern-product-card {
  border-radius: 1rem;
  border: none;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  overflow: hidden;
  height: 100%;
  display: flex;
  flex-direction: column;
  background: white;
}
.modern-product-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}
.modern-product-card .card-image {
  background: #f3f4f6;
  height: 200px;
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
}
.modern-product-card .placeholder-img {
  font-size: 4rem;
  color: #d1d5db;
}
.modern-product-card .card-content {
  flex: 1;
  display: flex;
  flex-direction: column;
  padding: 1.25rem;
}
.modern-product-card .product-title {
  font-size: 1rem;
  font-weight: 600;
  color: #111827;
  margin-bottom: 0.5rem;
  line-height: 1.3;
  flex: 1;
}
.modern-product-card .product-price {
  font-size: 1.25rem;
  font-weight: 700;
  color: #10b981; /* Emerald green */
}
.modern-product-card .add-btn {
  border-radius: 50%;
  width: 36px;
  height: 36px;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: #6366f1; /* Indigo */
  color: white;
  border: none;
  cursor: pointer;
  transition: background 0.2s;
  padding: 0;
}
.modern-product-card .add-btn:hover {
  background-color: #4f46e5;
}

/* Footer */
.footer-modern {
  background-color: #111827;
  color: #9ca3af;
  padding: 4rem 1.5rem 3rem;
}
.footer-modern .footer-title {
  color: white;
  font-weight: 600;
  margin-bottom: 1rem;
  font-size: 1.1rem;
}
.footer-modern a {
  color: #9ca3af;
  transition: color 0.2s;
}
.footer-modern a:hover {
  color: white;
}
.footer-links li {
  margin-bottom: 0.5rem;
}

/* Notification Cart Count */
.cart-count {
  background-color: #f56565;
  color: white;
  border-radius: 50%;
  padding: 0.1rem 0.5rem;
  font-size: 0.75rem;
  font-weight: bold;
  margin-left: 0.3rem;
}

/* Navbar tweaks */
.navbar.is-info {
  background-color: #4f46e5;
}
</style>