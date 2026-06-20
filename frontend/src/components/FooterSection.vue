<template>
  <!-- Added 'has-border-top' class for the accent border -->
  <footer class="footer has-background-dark has-text-light is-size-7 footer-pro">
    <div class="container">
      <div class="columns">
        
        <!-- Column 1: Branding, Tech Stack & Newsletter -->
        <div class="column is-4">
          <div class="mb-3">
            <p class="is-size-5 has-text-weight-bold has-text-success">ProductSale</p>
            <p class="has-text-grey-light mt-1">
              Empowering your business with the best tools available.
            </p>
            <p class="has-text-grey is-size-7 mt-2">
              <span class="icon is-small"><i class="fas fa-code"></i></span> 
              Built with Laravel & Vue.js
            </p>
          </div>

          <!-- New: Newsletter Section -->
          <div class="newsletter-box mt-4">
            <p class="is-uppercase has-text-weight-bold has-text-light mb-2">Subscribe to our newsletter</p>
            <form @submit.prevent>
              <div class="field has-addons">
                <div class="control is-expanded">
                  <input class="input is-small is-rounded" type="email" placeholder="Enter your email">
                </div>
                <div class="control">
                  <button type="submit" class="button is-small is-success is-rounded">
                    <span class="icon is-small"><i class="fas fa-paper-plane"></i></span>
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>

        <!-- Column 2: Navigation Links -->
        <div class="column is-2 has-text-centered-mobile">
          <p class="heading has-text-white-ter has-text-weight-bold mb-3">Explore</p>
          <ul class="footer-links">
            <li><router-link to="/" class="has-text-grey-light">Home</router-link></li>
            <li><router-link to="/products" class="has-text-grey-light">Products</router-link></li>
            <li><router-link to="/about" class="has-text-grey-light">About Us</router-link></li>
            <li><router-link to="/contact" class="has-text-grey-light">Contact</router-link></li>
          </ul>
        </div>

        <!-- Column 3: Contact Info -->
        <div class="column is-3 has-text-centered-mobile">
          <p class="heading has-text-white-ter has-text-weight-bold mb-3">Contact Info</p>
          <ul class="footer-links contact-list">
            <li>
              <span class="icon has-text-grey"><i class="fas fa-map-marker-alt"></i></span>
              <span>123 Street Name, City, Country</span>
            </li>
            <li>
              <span class="icon has-text-grey"><i class="fas fa-envelope"></i></span>
              <span>support@productsale.com</span>
            </li>
            <li>
              <span class="icon has-text-grey"><i class="fas fa-phone"></i></span>
              <span>+1 234 567 890</span>
            </li>
          </ul>
        </div>

        <!-- Column 4: Social & Legal -->
        <div class="column is-3 has-text-right has-text-centered-mobile">
          <p class="heading has-text-white-ter has-text-weight-bold mb-3">Follow Us</p>
          
          <div class="buttons is-right is-centered-mobile">
            <a href="#" class="button is-small is-dark is-rounded" aria-label="Twitter">
              <span class="icon is-small"><i class="fab fa-twitter"></i></span>
            </a>
            <a href="#" class="button is-small is-dark is-rounded" aria-label="Facebook">
              <span class="icon is-small"><i class="fab fa-facebook-f"></i></span>
            </a>
            <a href="#" class="button is-small is-dark is-rounded" aria-label="Instagram">
              <span class="icon is-small"><i class="fab fa-instagram"></i></span>
            </a>
            <a href="#" class="button is-small is-dark is-rounded" aria-label="LinkedIn">
              <span class="icon is-small"><i class="fab fa-linkedin-in"></i></span>
            </a>
          </div>

          <div class="mt-5">
            <a href="#" class="has-text-grey mr-3 is-hoverable">Privacy Policy</a>
            <a href="#" class="has-text-grey is-hoverable">Terms of Service</a>
          </div>
        </div>

      </div>

      <!-- Bottom Copyright Bar with Payment Icons -->
      <div class="content has-text-centered mt-5 pt-4 footer-bottom">
        <p class="has-text-grey mb-2">
          &copy; {{ new Date().getFullYear() }} ProductSale. All rights reserved.
        </p>
        
        <!-- New: Payment Method Icons -->
        <div class="payment-icons">
          <span class="icon-text has-text-grey-light mr-3">We Accept:</span>
          <span class="icon is-medium has-text-grey-light"><i class="fab fa-cc-visa fa-lg"></i></span>
          <span class="icon is-medium has-text-grey-light"><i class="fab fa-cc-mastercard fa-lg"></i></span>
          <span class="icon is-medium has-text-grey-light"><i class="fab fa-cc-paypal fa-lg"></i></span>
          <span class="icon is-medium has-text-grey-light"><i class="fab fa-cc-apple-pay fa-lg"></i></span>
        </div>
      </div>
    </div>
  </footer>
</template>

<script>
export default {
  name: 'AppFooter'
}
</script>

<style scoped>
/* Add a nice colored border at the top */
.footer-pro {
  border-top: 4px solid #48c78e; /* Bulma Success Green */
  padding-top: 3rem;
  padding-bottom: 2rem;
}

/* List Styling */
.footer-links {
  list-style: none;
  margin-left: 0;
  line-height: 2.2;
}

/* Icon alignment for contact list */
.contact-list li {
  display: flex;
  align-items: flex-start; /* Aligns icon to top if text wraps */
  justify-content: inherit;
  gap: 10px;
}

/* Hover Animation: Slide links slightly right */
.footer-links a {
  color: #b5b5b5;
  transition: all 0.2s ease;
  display: inline-block;
  text-decoration: none;
}

.footer-links a:hover {
  color: #fff;
  transform: translateX(5px);
  text-decoration: underline;
}

/* Newsletter Input Styling */
.newsletter-box .input {
  background-color: #2c2c2c;
  border-color: #444;
  color: white;
}

.newsletter-box .input::placeholder {
  color: #888;
}

.newsletter-box .input:focus {
  border-color: #48c78e;
  box-shadow: 0 0 0 0.125em rgba(72, 199, 142, 0.25);
}

/* Payment Icons Styling */
.payment-icons {
  display: flex;
  justify-content: center;
  align-items: center;
}

.payment-icons .icon {
  margin: 0 5px;
  transition: transform 0.2s;
}

.payment-icons .icon:hover {
  transform: scale(1.1);
  color: white;
}

/* Top border for bottom section */
.footer-bottom {
  border-top: 1px solid rgba(255,255,255,0.05);
}

/* Mobile Adjustments */
@media (max-width: 768px) {
  .footer-links li, .contact-list li {
    justify-content: center;
  }
  .column.is-3, .column.is-2, .column.is-4 {
    text-align: center !important;
    margin-bottom: 2rem;
  }
  .buttons {
    justify-content: center;
  }
  .newsletter-box .field {
    max-width: 300px;
    margin: 0 auto;
  }
}
</style>