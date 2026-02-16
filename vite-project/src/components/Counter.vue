<template>
  <div class="counter">
    <h2>Counter Component</h2>
    <button @click="count++">Increment</button>
    <button @click="count--">Decrement</button>
    <p>Count: {{ count }}</p>
  </div>
</template>

<script setup>
import { ref } from "vue";

const count = ref(0);

function increment() {
  count.value++;
}

function decrement() {
  count.value--;
}
</script >

<style scoped>
.counter {
  border: 1px solid #ccc;
  padding: 16px;
  width: 400px;
  text-align: center;
  align-items: center;
  
  margin:auto;
  
}
</style>