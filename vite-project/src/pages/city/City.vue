<template>

 <div class="container-fluid page-container main-body-container">
  <div class="col-xl-12">
    <div class="card custom-card p-4">

      <h5 class="mb-4">This is city page</h5>

      <div class="row g-3">
        <!-- Division -->
        <div class="col-md-6">
          <div class="form-card">
            <label for="division" class="form-label">
              Division
            </label>
            <select
              id="division"
              v-model="division_id"
              class="form-select"
            >
              <option value="">Select Division</option>
              <option
                v-for="division in divisions"
                :key="division.id"
                :value="division.id"
              >
                {{ division.name }}
              </option>
            </select>
          </div>
        </div>

        <!-- City -->
        <div class="col-md-6">
          <div class="form-card">
            <label for="city" class="form-label">
              City
            </label>
            <select
              id="city"
              class="form-select"
            >
              <option value="">Select City</option>
              <option
                v-for="district in districts"
                :key="district.id"
                :value="district.id"
              >
                {{ district.name }}
              </option>
            </select>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>


</template>

<script setup>
import axios from "axios";
import { onMounted, ref, watch } from "vue";

const baseUrl = import.meta.env.VITE_API_BASE_URL;

const divisions = ref([]);
const districts = ref([]);

const division_id = ref("");

const fetchDivisions = () => {
  axios.get(`${baseUrl}/divisions`)
    .then(res => {
      divisions.value = res.data.divisions;
    })
    .catch(err => console.log(err));
};

const fetchDistricts = (id) => {
  axios.get(`${baseUrl}/districts/${id}`)
    .then(res => {
      districts.value = res.data.districts;
    })
    .catch(err => console.log(err));
};

watch(division_id, (newVal) => {
  if (!newVal) {
    districts.value = [];
    return;
  }
  fetchDistricts(newVal);
});

onMounted(fetchDivisions);
</script>


<style>

</style>