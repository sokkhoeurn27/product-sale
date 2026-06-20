<template>
  <section class="section auth-page">
    <div class="container">
      <div class="columns is-centered">
        <div class="column is-5">
          <div class="box">
            <h1 class="title is-3">Register</h1>
            <p v-if="error" class="notification is-danger is-light">{{ error }}</p>

            <div class="field">
              <label class="label">Name</label>
              <input v-model="form.name" class="input" />
            </div>

            <div class="field">
              <label class="label">Email</label>
              <input v-model="form.email" class="input" type="email" />
            </div>

            <div class="field">
              <label class="label">Password</label>
              <input v-model="form.password" class="input" type="password" />
            </div>

            <div class="field">
              <label class="label">Confirm Password</label>
              <input v-model="form.password_confirmation" class="input" type="password" />
            </div>

            <button class="button is-info is-fullwidth" :class="{ 'is-loading': loading }" @click="submit">
              Create Account
            </button>

            <p class="mt-4">
              Already registered?
              <router-link to="/login">Login</router-link>
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
import { reactive, ref } from 'vue';
import { useRouter } from 'vue-router';
import { useStore } from '../store';

export default {
  name: 'RegisterView',
  setup() {
    const store = useStore();
    const router = useRouter();
    const loading = ref(false);
    const error = ref('');
    const form = reactive({
      name: '',
      email: '',
      password: '',
      password_confirmation: '',
    });

    const submit = async () => {
      loading.value = true;
      error.value = '';

      try {
        await store.dispatch('register', form);
        router.push('/products');
      } catch (e) {
        error.value = e.response?.data?.message || 'Registration failed.';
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
