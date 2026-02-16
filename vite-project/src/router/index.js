import { createRouter, createWebHistory } from "vue-router";

import EditRole from "../pages/role/EditRole.vue";
import Dashboard from "../pages/dashboard/Dashboard.vue";
import RoleList from "../pages/role/RoleList.vue";
import CreateRole from "../pages/role/CreateRole.vue";
import CustomerList from "../pages/customer/CustomerList.vue";
import CustomerEdit from "../pages/customer/CustomerEdit.vue";
import CustomerCreate from "../pages/customer/CustomerCreate.vue";
import BasicVue from "../pages/basic/BasicVue.vue";
import Test from "../pages/basic/Test.vue";
import Products from "../pages/product/Products.vue";
import City from "../pages/city/City.vue";
import LoginTemplate from "../layouts/LoginTemplate.vue";
import Login from "../login/Login.vue";
import Register from "../login/Register.vue";
import Main from "../layouts/Main.vue";
import auth from "../services/auth";




const routes = [

  {
    path: '/login',
    component: LoginTemplate,
    children: [
      { path: '/login', component: Login },
      { path: '/logout', component: Register }
    ],

  },

  {
    path: '/',
    component: Main,
    children: [
      { path: "/", component: Dashboard, meta: { requiresAuth: true } },
      { path: "/basic", component: BasicVue },
      { path: "/test", component: Test },


      { path: "/role", component: RoleList },
      { path: "/role/create", component: CreateRole },
      { path: "/role/edit/:id", component: EditRole },


      { path: "/customer", component: CustomerList },
      { path: "/customer/edit/:id", component: CustomerEdit },
      { path: "/customer/create", component: CustomerCreate },


      { path: "/products", component: Products },

      { path: "/city", component: City },

    ]
  }

]

export const router = createRouter({
  history: createWebHistory(),
  routes
});


router.beforeEach((to, from, next) => {
  const logged = auth.isAuthenticated();

  if (to.meta.requiresAuth && !logged) {
    return next('/login');
  }

  if (to.meta.guest && logged) {
    return next('/')
  }

  next();


});