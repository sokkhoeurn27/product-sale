<template>
  <section class="section" style="margin-top:3rem">
    <div class="container">
      <h1 class="title is-2">Profile</h1>

      <div class="columns">
        <div class="column is-6">
          <div class="box">
            <h2 class="title is-4">Account</h2>
            <p v-if="message" class="notification is-success is-light">{{ message }}</p>

            <div class="field">
              <label class="label">Name</label>
              <input v-model="profile.name" class="input" />
            </div>

            <div class="field">
              <label class="label">Email</label>
              <input v-model="profile.email" class="input" type="email" />
            </div>

            <button class="button is-info" @click="updateProfile">Save Profile</button>
          </div>
        </div>

        <div class="column is-6">
          <div class="box">
            <h2 class="title is-4">Change Password</h2>
            <p v-if="passwordError" class="notification is-danger is-light">{{ passwordError }}</p>

            <div class="field">
              <label class="label">Current Password</label>
              <input v-model="password.current_password" class="input" type="password" />
            </div>

            <div class="field">
              <label class="label">New Password</label>
              <input v-model="password.password" class="input" type="password" />
            </div>

            <div class="field">
              <label class="label">Confirm New Password</label>
              <input v-model="password.password_confirmation" class="input" type="password" />
            </div>

            <button class="button is-warning" @click="changePassword">Change Password</button>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
import { onMounted, reactive, ref } from 'vue';
import api from '../services/api';
import { useStore } from '../store';

export default {
  name: 'ProfileView',
  setup() {
    const store = useStore();
    const message = ref('');
    const passwordError = ref('');
    const profile = reactive({ name: '', email: '' });
    const password = reactive({
      current_password: '',
      password: '',
      password_confirmation: '',
    });

    onMounted(async () => {
      const { data } = await api.get('/profile');
      profile.name = data.name;
      profile.email = data.email;
    });

    const updateProfile = async () => {
      const { data } = await api.put('/profile', profile);
      store.commit('SET_AUTH', { user: data, token: store.state.token });
      message.value = 'Profile updated.';
    };

    const changePassword = async () => {
      passwordError.value = '';

      try {
        await api.put('/profile/password', password);
        message.value = 'Password changed.';
        password.current_password = '';
        password.password = '';
        password.password_confirmation = '';
      } catch (e) {
        passwordError.value = e.response?.data?.message || 'Password change failed.';
      }
    };

    return { profile, password, message, passwordError, updateProfile, changePassword };
  },
};
</script>
