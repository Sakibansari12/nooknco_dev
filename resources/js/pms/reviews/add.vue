<template>
    <div class="page-wrap property-add">
        <div class="page-title mb-4">
            <div class="row gy-3 align-items-center">
                <div class="col align-self-end">
                    <h1 class="h2 mb-0">{{ route.params.id ? 'Modify Review' : 'Add Review' }}</h1>
                </div>
                <div class="col-auto">
                    <router-link :to="{name: 'list-review'}" class="btn rounded-pill btn-secondary-light">
                        <i class="icon-list me-2"></i>
                        Manage
                    </router-link>
                </div>
            </div>
        </div>

        <section class="section">

            <div class="d-flex justify-content-center py-5" v-if="isLoading">
                <div class="spinner-border" role="status"></div>
            </div>

            <div class="page-content" v-else>
                <Form ref="submitFrmRef" @submit="onSubmit" v-slot="{ errors }">
                    <div class="row">
                        <div class="col-12 col-lg-10 col-xl-7">
                            <div class="row">
                                <div class="col-12 col-md-6">
                                    <div class="form-group">
                                        <label for="">Property<span class="text-danger">*</span></label>
                                        <Field 
                                            as="select"
                                            name="home_id"
                                            class="form-control"
                                            :class="{'border-danger': errors.review_rating}"
                                            v-model="reviewEditData.home_id" 
                                            rules="required">
                                            <option value="" disabled selected>Select Property</option>
                                            <option 
                                                v-for="(obj, index) in propertyList"
                                                :key="index"
                                                :value="obj.id">
                                                {{ obj.home_name }}
                                            </option>
                                        </Field>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="form-group">
                                        <label for="">Guest Name<span class="text-danger">*</span></label>
                                        <Field 
                                            type="text" 
                                            name="guest_name"
                                            class="form-control"
                                            :class="{'border-danger': errors.guest_name}" 
                                            rules="required"
                                            v-model="reviewEditData.guest_name"
                                        />
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="form-group">
                                        <label for="">Date<span class="text-danger">*</span></label>
                                        <Field name="date" v-model="date" rules="required" v-slot="{ field }">
                                            <DatePicker 
                                                v-bind="field"
                                                v-model="date" 
                                                :format="format" 
                                                :enable-time-picker="false" 
                                                :max-date="new Date()"
                                                :input-class-name="`form-control ${errors.date ? 'border-danger' : ''}`" 
                                                prevent-min-max-navigation
                                                auto-apply 
                                            />
                                        </Field>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="form-group">
                                        <label for="">Rating<span class="text-danger">*</span></label>
                                        <Field 
                                            as="select"
                                            name="rating"
                                            class="form-control"
                                            :class="{'border-danger': errors.review_rating}"
                                            v-model="reviewEditData.rating" 
                                            rules="required">
                                            <option value="" disabled selected>Select Rating</option>
                                            <option value="1">1</option>
                                            <option value="1.5">1.5</option>
                                            <option value="2">2</option>
                                            <option value="2.5">2.5</option>
                                            <option value="3">3</option>
                                            <option value="3.5">3.5</option>
                                            <option value="4">4</option>
                                            <option value="4.5">4.5</option>
                                            <option value="5">5</option>
                                        </Field>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="">Comment<span class="text-danger">*</span></label>
                                        <Field 
                                            as="textarea"
                                            name="comment"
                                            class="form-control"
                                            :class="{'border-danger': errors.comment}" 
                                            v-model="reviewEditData.comment"
                                            rows="8"
                                            rules="required"
                                        />
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="">Image<span class="text-danger">*</span></label>
                                        <UploadFile 
                                            name="image"
                                            id="image"
                                            fileType="image"
                                            acceptType="image/*"
                                            info="Max size: 1mb | Image size: 100px . 100px"
                                            changeText="To change the icon please click / drag new icon here!"
                                            size="1"
                                            ratio="40%"
                                            :filePath="reviewEditData.img"
                                            :fileName="reviewEditData.img"
                                            :rules="reviewEditData.img ? 'image|ext:jpg,jpeg,webp,svg,png|size:1048' : 'required|image|ext:jpg,jpeg,webp,svg,png|size:1048'" 
                                            @emitUploadFile="getUploadFile"
                                            @emitDeleteUploadFile="deleteUploadFile(reviewEditData.id)"
                                        />
                                    </div> 
                                </div>
                                <div class="col-12">
                                    <div class="form-check form-check-lg form-check-box border-0 p-0">
                                        <div class="row gx-2">
                                            <div class="col-auto">
                                                <Field
                                                    type="checkbox"
                                                    name="display_on_home_page"
                                                    id="cbk-display"
                                                    class="form-check-input"
                                                    v-model="isDisplayHomePage"
                                                    :value="1"
                                                    :unchecked-value="0"
                                                />
                                            </div>
                                            <div class="col">
                                                <label for="cbk-display">Display On Home Page</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row pt-5">
                        <div class="col-12">
                            <div class="form-group mb-0">
                                <button class="btn btn-save btn-primary">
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
    import axios from 'axios'
    import dayjs from 'dayjs'
    import { ref, onMounted, watch, defineAsyncComponent, nextTick } from 'vue'
    import { useRouter, useRoute } from 'vue-router'
    import { Form, Field } from 'vee-validate'
    import { toast } from '@utils/toast'
    import { format } from '@utils/common'

    const UploadFile = defineAsyncComponent(() => import('@components/upload-file.vue'))

    const router = useRouter()
    const route = useRoute()

    const date = ref()
    const propertyList = ref([])
    const isDisplayHomePage = ref(0)

    const reviewEditData = ref({})
    const uploadFile = ref({})

    const isLoading = ref(false)
    const isSubmitLoading = ref(false)

    const submitFrmRef = ref()



    watch(() => route.params.id, (newVal, oldVal) => {
        if(oldVal){
            
        }
    })


    // For get property list 
    const getPropertyList = () => {
        axios.get('/api/get/property/by/propertyTypes', {
            params: {
                ids: '[]'
            }
        }).then(res => {
            if(res.data.status){
                propertyList.value = res.data.data
            }
        }).catch(error => {
            console.log(error)
        })
    }


    // For review edit 
    const getReviewsEdit = () => {
        if(route.params.id){
            isLoading.value = true

            axios.get(`/api/show-home-review/${route.params.id}`).then(res => {
                if(res.data.status){
                    reviewEditData.value = res.data.data
                    date.value = reviewEditData.value.review_date
                    isDisplayHomePage.value = reviewEditData.value.display_on_home_page

                    setTimeout(() => {
                        isLoading.value = false
                    }, 400)
                }
            }).catch(error => {
                toast(error.response.data.message, 'error').show()
                isLoading.value = false
            })
        }
    }


    // For upload file values
    const getUploadFile = (value) => {
        uploadFile.value = value
    }


    // For delete uploaded file
    const deleteUploadFile = (id) => {
        axios.delete(`/api/delete-home-reviews-img/${id}`).then(res => {
            if(res.data.status){
                toast(res.data.message, 'success').show()
                reviewEditData.value.img = ''
            }
        }).catch(error => {
            toast(error.response.data.message, 'error').show()
        })
    }

    
    // For on submit form 
    const onSubmit = (v) => {
        isSubmitLoading.value = true

        v.review_date = dayjs(date.value).format('YYYY-MM-DD'),
        v.img = uploadFile.value.filename
        v.id = route.params.id

        axios.post('/api/save-home-review', v).then(res => {
            if(res.data.status){
                toast(res.data.message, 'success').show()

                setTimeout(() => {
                    isSubmitLoading.value = false
                    router.push({name: 'list-review'})
                }, 400)
            }
        }).catch(error => {
            toast(error.response.data.message, 'error').show()
            isSubmitLoading.value = false
        })
    }


    onMounted(() => {
        getPropertyList()
        getReviewsEdit()
    })

</script>