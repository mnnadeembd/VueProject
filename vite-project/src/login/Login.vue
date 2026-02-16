<template>
  <div class="login-wrapper">
    <div class="login-card">

      <div class="login-header">
        <h2>Welcome Back!</h2>
        <p>Please login to see your dashboard.</p>
      </div>
      <form class="login-form" @submit.prevent="submit">

        <div class="form-group">
          <label>Email</label>
          <input type="email" class="form-control" v-model="form.email" placeholder="Enter your email" />
        </div>

        <div class="form-group">
          <label>Password</label>
          <input type="password" class="form-control" v-model="form.password" placeholder="Enter your password" />
           <div class="form-text text">Don't share your email or password with anyone.</div>
        </div>

        <div class="form-options">
          <label class="remember">
            <input type="checkbox" />
            Remember me
          </label>
          <a href="#">Forgot password?</a>
        </div>

        <button type="submit"  class="login-btn">Login</button>

      </form>

      <div class="login-footer">
        Don’t have an account?
        <a href="#">Register</a>
      </div>

    </div>
  </div>
</template>

<script setup>

import { reactive, ref, useTemplateRef } from "vue";
import { useRouter } from "vue-router";
import auth from "../services/auth";




const password = useTemplateRef('password')

function handleSee(){

    password.value.setAttribute("type", "text")
  
}


const router = useRouter();

const form = reactive({
  email:"",
  password:""
});

const error = ref("");

const submit = async () => {
  try{
    // console.log('Button has created');
   let res=  await auth.login(form);
   console.log(res);
   
    router.push("/");
  }
  catch(e){
    error.value = "Login Failed";
  }
};
</script>

<style scoped>

/* 🌈 Background */
.login-wrapper {
  
  background: linear-gradient(135deg, #4f46e5, #06b6d4, #22c55e);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
}

/* 💎 Card */
.login-card {
  width: 380px;
  background: rgba(255,255,255,0.95);
  backdrop-filter: blur(8px);
  border-radius: 16px;
  padding: 35px 30px;
  box-shadow: 0 15px 40px rgba(0,0,0,0.15);
  text-align: center;
}

/* Header */
.login-header h2 {
  margin-bottom: 6px;
  color: #111827;
}

.login-header p {
  color: #6b7280;
  font-size: 14px;
  margin-bottom: 25px;
}

/* Form */
.form-group {
  text-align: left;
  margin-bottom: 18px;
}

.form-group label {
  font-size: 14px;
  font-weight: 600;
  color: #374151;
}

.form-group input {
  width: 100%;
  margin-top: 6px;
  padding: 12px;
  border-radius: 8px;
  border: 1px solid #d1d5db;
  outline: none;
  transition: 0.2s;
}

.form-group input:focus {
  border-color: #4f46e5;
  box-shadow: 0 0 0 2px rgba(79,70,229,0.15);
}

/* Options */
.form-options {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 13px;
  margin-bottom: 20px;
}

.form-options a {
  color: #4f46e5;
  text-decoration: none;
}

.remember {
  display: flex;
  align-items: center;
  gap: 6px;
}

/* Button */
.login-btn {
  width: 100%;
  padding: 12px;
  background: linear-gradient(135deg, #4f46e5, #6366f1);
  border: none;
  border-radius: 8px;
  color: white;
  font-size: 15px;
  cursor: pointer;
  transition: 0.3s;
}

.login-btn:hover {
  transform: translateY(-1px);
  box-shadow: 0 8px 18px rgba(79,70,229,0.35);
}

/* Footer */
.login-footer {
  margin-top: 20px;
  font-size: 14px;
  color: #374151;
}

.login-footer a {
  color: #4f46e5;
  text-decoration: none;
  font-weight: 600;
}

</style>
