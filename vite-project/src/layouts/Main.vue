<template>
  <Header />

  <div class="app-layout">
    <!-- Sidebar -->
    <Sidebar />

    <!-- Main Content -->
    <main class="main-content">
      <RouterView />
    </main>
  </div>

  <Footer />
</template>

<script lang="ts" setup>
import Header from './Header.vue'
import Sidebar from './Sidebar.vue'
import Footer from './Footer.vue'
</script>

<style scoped>
.app-layout {
  display: flex;
  min-height: calc(100vh - 120px); /* header + footer space */
  background: #f1f5f9;
}

/* Main content area */
.main-content {
  flex: 1;
  padding: 24px;
  background: #f8fafc;
  overflow-y: auto;
}

/* Responsive */
@media (max-width: 768px) {
  .app-layout {
    flex-direction: column;
  }
}
</style>
