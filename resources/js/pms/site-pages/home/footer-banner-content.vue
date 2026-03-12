<template>
    <div class="page-wrap">
      <!-- Page Title Section -->
      <div class="page-title mb-4">
        <div class="row gy-3 align-items-center">
          <div class="col align-self-end">
            <h1 class="h2 mb-0">Footer Banner Content</h1>
          </div>
        </div>
      </div>
  
      <!-- Main Section -->
      <section class="section">
        <!-- Loading Spinner -->
        <div class="d-flex justify-content-center py-5" v-if="isLoading">
          <div class="spinner-border" role="status"></div>
        </div>
         
        <!-- Form Content (shown after loading is complete) -->
        <div class="page-content" v-else>
          <Form @submit="onSubmit" v-slot="{ errors, values }" :initial-values="formInitialValues">
            <!-- Title Input -->
            <div class="row">
              <div class="col-12">
                <div class="form-group title-editor">
                  <label for="title">Title <span class="text-danger">*</span></label>
                  <ckeditor
                    name="title"
                    :toolbar="['italic', 'fontColor']"
                    v-model:data="slideEdit.title"
                    rules="required"
                  />
                </div>
              </div>
              <!-- Subtitle Input -->
              <div class="col-12">
                <div class="form-group">
                  <label for="sub_title">Subtitle <span class="text-danger">*</span></label>
                  <Field
                    type="text"
                    name="sub_title"
                    class="form-control"
                    :class="{'border-danger': errors.sub_title}"
                    v-model="slideEdit.sub_title"
                    rules="required"
                  />
                </div>
              </div>
            </div>
  
            <!-- Table for Dynamic Fields -->
            <div class="table-wrap">
              <FieldArray name="addMultiItem" v-slot="{ fields, push, remove }">
                <div class="table-responsive">
                  <table class="table table-list mb-0 mw-lg">
                    <thead>
                      <tr>
                        <th class="fw-semibold">Footer List Content</th>
                        <th style="width: 90px;" class="text-secondary text-center fw-semibold">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <!-- Loop through dynamic fields -->
                      <tr v-for="(obj, index) in fields" :key="index">
                        
                        <td>
                          <div class="form-group mb-0">
                            <Field
                              :name="`list_content${index}`"
                              type="text"
                              class="form-control"
                              :class="{'border-danger': errors[`list_content${index}`]}"
                              v-model="obj.value.list_content"
                              rules="required"
                            />
                          </div>
                        </td>
                        <td>
                          <ul v-if="fields.length > 1" class="action-btn-group justify-content-center mb-0 mw-0">
                            <li>
                              <button @click="remove(index)" type="button" class="btn p-1 fs-5 text-black">
                                <i class="icon-bi bi-trash"></i>
                              </button>
                            </li>
                          </ul>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
  
                <!-- Add More Button -->
                <div class="table-footer pt-3">
                  <div class="row align-items-center">
                    <div class="col-auto">
                      <button
                        type="button"
                        class="btn btn-save btn-secondary"
                        @click="push({ list_content: '' })"
                      >
                        <i class="bi bi-plus-lg me-2"></i>Add More
                      </button>
                    </div>
                  </div>
                </div>
              </FieldArray>
            </div>
  
            <!-- Submit Button -->
            <div class="row pt-2">
              <div class="col-12">
                <div class="form-group mb-0">
                  <button type="submit" class="btn btn-save btn-primary">
                    <div v-if="isSubmitLoading" class="spinner-border spinner-border-sm" role="status"></div>
                    <span v-else>SUBMIT</span>
                  </button>
                </div>
              </div>
            </div>
          </Form>
        </div>
      </section>
    </div>
  </template>
  
  <script setup>
  import { ref, reactive, onMounted } from 'vue';
  import { Form, Field, FieldArray } from 'vee-validate';
  import axios from 'axios';
  import ckeditor from '@components/ckeditor.vue';
  import { toast } from '@utils/toast';
  
  const isLoading = ref(true);
  const isSubmitLoading = ref(false);
  const submitApiUrl = ref(null)
  const slideEdit = ref([]);
  const formInitialValues = reactive({
    addMultiItem: [{ list_content: '' }] 
  });
  
  // Fetch existing data from API
  const getSlidesEdit = async () => {
    try {
      const res = await axios.get('/api/footer-banner-content');
      if (res.data.status) {
        const bannerData = res.data.data[0] || res.data.data;
        slideEdit.value = bannerData;

        //console.log(slideEdit.value)


        const listContent = bannerData.list_content.map(item => ({
          list_content: item.list_content,
        }));
  
        formInitialValues.addMultiItem = listContent.length > 0 ? listContent : [{ list_content: '' }];
      }
    } catch (error) {
      toast(error.response?.data?.message || 'Error loading data', 'error').show();
    } finally {
      isLoading.value = false;
    }
  };
  
  // Form submission handler
  const onSubmit = async (values) => {
    isSubmitLoading.value = true;
    
    const banner_id = slideEdit.value.id 
    if(banner_id){
           var submitApiUrl = `/api/home-footer-banner/${banner_id}`
        }
    else{
       var submitApiUrl = '/api/home-footer-banner'
    }
//console.log(submitApiUrl,"url");
  
    try {
      const response = await axios.post(submitApiUrl, {
        title: values.title.replace(/^<[^>]+>|<[^>]+>$/g, ''),
        subtitle: values.sub_title,
        addMultiItem: values.addMultiItem
      });
      if (response.data.status) {
        toast(response.data.message, 'success').show();
        getSlidesEdit(); 
      }
    } catch (error) {
      toast(error.response?.data?.message || 'Submission failed', 'error').show();
    } finally {
      isSubmitLoading.value = false;
    }
  };
  
  // Fetch data when the component is mounted
  onMounted(() => {
    getSlidesEdit();
  });
  </script>
  
  <style scoped>
  .page-wrap {
    padding: 20px;
  }
  
  .table-list {
    width: 100%;
  }
  
  .spinner-border {
    color: #007bff;
  }
  </style>
  