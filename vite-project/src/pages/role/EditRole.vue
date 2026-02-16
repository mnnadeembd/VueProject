<template>
<div class="container-fluid page-container main-body-container">
    <div class="col-xl-12">
        <div class="card custom-card">
          <div class="container mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h5 class='card-title mb-0'>Role Create Form</h5>
              <button @click = "$router.push('/role')" class="btn btn-success btn-sm"><i class="ri-add-line me-1"></i>
                back to role list
              </button>
            </div>
            
            <div class="card-body">
                <form >
                    <div class="row">

                        <!-- Name -->
                        <div class="col-md-6 mb-3 row">
                            <label for="customerName" class="col-sm-4 col-form-label">Name :</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control"  id="customerName" placeholder="Enter name">
                            </div>
                        </div>

                        

                        

                        <!-- Submit -->
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-success">
                                Update Role
                            </button>
                        </div>

                    </div>
                </form>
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