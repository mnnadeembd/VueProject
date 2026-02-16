<script setup>

import { ref } from "vue";
import Counter from "../../components/Counter.vue";
let Name = "Hasnat Abdul Hai";
let Address = "Zigatola, 1209, Dhaka";
let html =
  "The BNP’s future is at stake in the upcoming 13th National Parliamentary Election.";

let active = ref(true);

const changeName = () => {
  active.value = !active.value;
};

let Students = ["Rashed", "Mozammel", "Sakib", "Fahim", "Arif"];
</script>

<template>

  <Counter />


  <h1>Hello {{ Name }}!</h1>
  <p>Address: {{ Address }}</p>

  <h1>Hello <span v-text="Name"></span>!</h1>

  <h3 v-html="html"></h3>

  <!-- <h3 v-if="active">General Tikka Khan</h3>
  <h3 v-else></h3> -->
  <img v-if="active" src="/testfile/pic_bulboff.gif">
<img v-else src="/testfile/pic_bulbon.gif">

  <button v-on:click="changeName">click me</button>

  <ol>
    <li v-for="(student, index) in Students" :key="index">
      {{ student }}
    </li>
  </ol>
</template>

<style scoped></style>
