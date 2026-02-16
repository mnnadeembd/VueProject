<template>
    <div class="container-fluid page-container main-body-container">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="container">
                    <div class="row g-2">
                        <div class="col-md- col-sm-6 mb-2"  v-for="product in products" :key="product.id" >
                            <ProductCard :product="product"/>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import axios from 'axios';
import { onMounted, ref } from 'vue';
import ProductCard from './ProductCard.vue';



let products = ref([]);

function fetchProducts(){
    axios.get(`https://dummyjson.com/products`)
    .then((res)=>{
        console.log(res);
        products.value = res.data.products;

    })
    .catch((err)=>{
        console.log(err);
    })

}

onMounted(()=>{
    fetchProducts()
})

</script>

<style>

</style>