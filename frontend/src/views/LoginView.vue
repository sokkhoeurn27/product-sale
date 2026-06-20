<template>
  <section class="section auth-page">
    <div class="container">
      <div class="columns is-centered">
        <div class="column is-5">
          <div class="box">
            <h1 class="title is-3">Login</h1>
            <p v-if="error" class="notification is-danger is-light">{{ error }}</p>

            <div class="field">
              <label class="label">Email</label>
              <input v-model="form.email" class="input" type="email" />
            </div>

            <div class="field">
              <label class="label">Password</label>
              <input v-model="form.password" class="input" type="password" />
            </div>

            <button class="button is-info is-fullwidth" :class="{ 'is-loading': loading }" @click="submit">
              Login
            </button>

            <p class="mt-4">
              No account?
              <router-link to="/register">Register</router-link>
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
import { reactive, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useStore } from '../store';

export default {
  name: 'LoginView',
  setup() {
    const store = useStore();
    const route = useRoute();
    const router = useRouter();
    const loading = ref(false);
    const error = ref('');
    const form = reactive({ email: '', password: '' });

    const submit = async () => {
      loading.value = true;
      error.value = '';

      try {
        await store.dispatch('login', form);
        router.push(route.query.redirect || '/products');
      } catch (e) {
        error.value = e.response?.data?.message || 'Login failed.';
      } finally {
        loading.value = false;
      }
    };

    return { form, loading, error, submit };
  },
};
</script>

<style scoped>
.auth-page {
  margin-top: 3rem;
}
</style>
