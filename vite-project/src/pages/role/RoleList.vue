<template>
  <div class="container-fluid page-container main-body-container">
      <div class="col-xl-12">
        <div class="card custom-card">
          <div class="container mt-4">

            

            <div class="card-header d-flex justify-content-between align-items-center">
              <h5 class='card-title mb-0'>Role List</h5>
              <button @click="$router.push('/role/create')" class="btn btn-success btn-sm"><i class="ri-add-line me-1"></i>
                add new role
              </button>
            </div>

            <div class="table-responsive">
              <table class="table table-striped mb-0">
                <thead>
                  <tr>
                      <th>ID</th>
                      <th>Role Name</th>
                      <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                    
                </tbody>
              </table>
            </div>

          </div>
        </div>
      </div>
    </div>
</template>

<script lang="ts" setup>

</script>

<style>

</style>