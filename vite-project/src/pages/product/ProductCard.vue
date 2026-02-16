<template>
  <!-- Product Card -->
  <div class="product-card">
    <img :src="product.thumbnail" alt="product" class="product-img"/>

    <div class="product-info">
      <h6 class="product-title">{{ product.title }}</h6>

      <p class="product-desc">{{ product.description }}</p>

      <div class="action-row">
        <button class="btn btn-primary btn-sm add-btn">Add</button>

        <button class="btn btn-outline-secondary btn-sm detail-btn" @click="openModal">
          Details
        </button>
      </div>
    </div>
  </div>

  <!-- Product Detail Modal -->
  <div v-if="showModal" class="modal fade show modal-backdrop-custom">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <!-- Header -->
        <div class="modal-header">
          <h5 class="modal-title">{{ product.title }}</h5>
          <button type="button" class="btn-close" @click="closeModal"></button>
        </div>

        <!-- Body -->
        <div class="modal-body">
          <div class="row">
            <div class="col-md-5 text-center">
              <img :src="product.thumbnail" class="modal-img"/>
            </div>

            <div class="col-md-7">
              <p class="modal-desc">{{ product.description }}</p>

              <p class="price"><strong>Price:</strong> ৳ {{ product.price }}</p>

              <p><strong>Brand:</strong> {{ product.brand }}</p>

              <p><strong>Category:</strong> {{ product.category }}</p>
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div class="modal-footer">
          <button class="btn btn-secondary btn-sm" @click="closeModal">
            Close
          </button>
          <button class="btn btn-primary btn-sm">
            Add to Cart
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue";

defineProps({
  product: Object
});

const showModal = ref(false);

const openModal = () => {
  showModal.value = true;
  document.body.classList.add("modal-open");
};

const closeModal = () => {
  showModal.value = false;
  document.body.classList.remove("modal-open");
};
</script>

<style scoped>
/* Card */
.product-card {
  height: 155px;
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.08);
}

/* Image */
.product-img {
  width: 85px;
  height: 85px;
  object-fit: cover;
  border-radius: 10px;
}

/* Info */
.product-info {
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

/* Title */
.product-title {
  font-size: 14px;
  font-weight: 600;
  margin-bottom: 2px;
}

/* Description */
.product-desc {
  font-size: 12px;
  color: #6c757d;
  line-height: 1.3;
  margin-bottom: 6px;

  overflow: hidden;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
}

/* Buttons */
.action-row {
  display: flex;
  gap: 8px;
}

.add-btn,
.detail-btn {
  padding: 2px 10px;
  font-size: 12px;
}

/* Modal */
.modal-backdrop-custom {
  display: block;
  background: rgba(0,0,0,0.5);
}

.modal-img {
  width: 100%;
  max-height: 260px;
  object-fit: contain;
}

.modal-desc {
  font-size: 14px;
  line-height: 1.5;
}

.price {
  font-size: 16px;
  color: #198754;
}
</style>
