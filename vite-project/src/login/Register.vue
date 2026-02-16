<template>
  <div class="register-wrapper">
    <div class="register-card">

      <!-- Title -->
      <div class="register-header">
        <h3>Create Account</h3>
        <p>Register using your basic information</p>
      </div>

      <!-- Register Form -->
      <form class="register-form" @submit.prevent="register">
        <div class="form-group">
          <label>Name</label>
          <input
            type="text"
            v-model="form.name"
            placeholder="Enter your full name"
            required
          />
        </div>

        <div class="form-group">
          <label>Email</label>
          <input
            type="email"
            v-model="form.email"
            placeholder="Enter your email"
            required
          />
        </div>

        <div class="form-group">
          <label>Password</label>
          <input
            type="password"
            v-model="form.password"
            placeholder="Create a password"
            required
          />
        </div>

        <div class="form-group">
          <label>Confirm Password</label>
          <input
            type="password"
            v-model="form.password_confirmation"
            placeholder="Confirm your password"
            required
          />
        </div>

        <button type="submit" class="register-btn">
          Register
        </button>
      </form>

      <!-- Footer -->
      <div class="register-footer">
        <p>
          Already have an account?
          <router-link to="/login">Login</router-link>
        </p>
      </div>

    </div>
  </div>
</template>

<script setup>
import { reactive } from 'vue'
// later:
// import axios from 'axios'

const form = reactive({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
})

const register = () => {
  console.log(form)
  // axios.post('/api/register', form)
}
</script>

<style scoped>
.register-wrapper {
  min-height: 100vh;
  background: linear-gradient(135deg, #06b6d4, #4f46e5);
  display: flex;
  align-items: center;
  justify-content: center;
}

.register-card {
  width: 100%;
  max-width: 420px;
  background: #fff;
  border-radius: 14px;
  padding: 30px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.register-header {
  text-align: center;
  margin-bottom: 25px;
}
.register-header p {
  font-size: 14px;
  color: #666;
}

.register-form .form-group {
  margin-bottom: 15px;
}
.register-form label {
  font-size: 14px;
  margin-bottom: 6px;
  display: block;
}
.register-form input {
  width: 100%;
  padding: 10px 12px;
  border-radius: 8px;
  border: 1px solid #ddd;
}
.register-form input:focus {
  border-color: #4f46e5;
}

.register-btn {
  width: 100%;
  padding: 12px;
  background: #4f46e5;
  border: none;
  border-radius: 8px;
  color: #fff;
  font-size: 15px;
  cursor: pointer;
}
.register-btn:hover {
  background: #4338ca;
}

.register-footer {
  text-align: center;
  margin-top: 20px;
  font-size: 14px;
}
.register-footer a {
  color: #4f46e5;
  font-weight: 500;
  text-decoration: none;
}
</style>
