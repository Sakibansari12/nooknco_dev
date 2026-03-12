<template>
    <Form @submit="onSubmit" v-slot="{ errors }" :initial-values="formInitialValues">
        <div class="row g-5">
            <div class="col-12 col-lg-8 col-xl-8 col-xxl-7">

                <div class="d-flex justify-content-center py-5" v-if="isLoading">
                    <div class="spinner-border" role="status"></div>
                </div>

                <template v-else>
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="">Name<span class="text-danger">*</span></label>
                                <Field
                                    type="text"
                                    name="name"
                                    :class="{'border-danger': errors.name}"
                                    class="form-control"
                                    rules="required"
                                    v-model="commsDetail.name"
                                />
                            </div>
                        </div>

                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label for="">Email<span class="text-danger">*</span></label>
                                <Field
                                    type="text"
                                    name="email"
                                    :class="{'border-danger': errors.email}"
                                    class="form-control"
                                    rules="required|email"
                                    v-model="commsDetail.email"
                                />
                            </div>
                        </div>

                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label for="">Phone<span class="text-danger">*</span></label>
                                <Field
                                    type="number"
                                    name="phone"
                                    :class="{'border-danger': errors.phone}"
                                    class="form-control"
                                    rules="required|numeric|min:10|max:10"
                                    v-model="commsDetail.phone"
                                />
                            </div>
                        </div>

                        <!-- <div class="col-12 col-lg-4">
                            <div class="form-group">
                                <label for="">Vacation Manager Name</label>
                                <Field
                                    type="text"
                                    name="vacation_manager_name"

                                    class="form-control"

                                    v-model="commsDetail.vacation_manager_name"
                                />
                            </div>
                        </div>

                        <div class="col-12 col-lg-4">
                            <div class="form-group">
                                <label for="">Vacation Manager Phone</label>
                                <Field
                                    type="number"
                                    name="vacation_manager_mobile_no"
                                    :class="{'border-danger': errors.vacation_manager_mobile_no}"
                                    class="form-control"
                                    rules="numeric|min:10|max:10"
                                    v-model="commsDetail.vacation_manager_mobile_no"
                                />
                            </div>
                        </div>

                        <div class="col-12 col-lg-4">
                            <div class="form-group">
                                <label for="">Vacation Manager Email</label>
                                <Field
                                    type="email"
                                    name="vacation_manager_email"
                                    :class="{'border-danger': errors.vacation_manager_email}"
                                    class="form-control"
                                    rules="email"
                                    v-model="commsDetail.vacation_manager_email"
                                />
                            </div>
                        </div>

                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label for="">Account Team Email<span class="text-danger">*</span></label>
                                <Field
                                    type="email"
                                    name="account_team_email"
                                    :class="{'border-danger': errors.account_team_email}"
                                    class="form-control"
                                    rules="required|email"
                                    v-model="commsDetail.account_team_email"
                                />
                            </div>
                        </div>


                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label for="">Site Team Manager Email<span class="text-danger">*</span></label>
                                <Field
                                    type="email"
                                    name="site_team_manager_email"
                                    :class="{'border-danger': errors.site_team_manager_email}"
                                    class="form-control"
                                    rules="required|email"
                                    v-model="commsDetail.site_team_manager_email"
                                />
                            </div>
                        </div> -->


                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label for="">CC Email</label>
                                <FieldArray name="addMultiItem" v-slot="{ fields, push, remove }">
                                    <div class="multi-row p-3">
                                        <div class="repeat-row" v-for="(obj, index) in fields">
                                            <div class="row gx-3 align-items-center">
                                                <div class="col">
                                                    <Field
                                                        type="email"
                                                        :name="`cc_email-${index}`"
                                                        class="form-control"
                                                        :class="{'border-danger': errors[`cc_email-${index}`]}"
                                                        v-model="obj.value.cc_email"
                                                        rules="email"
                                                    />
                                                </div>
                                                <div class="col-auto">
                                                    <ul class="action-btn-group small-action-btn action-w-45 mb-0" :class="{'min-w-113': fields.length > 1}">
                                                        <li v-if="fields.length > 1">
                                                            <button
                                                                type="button"
                                                                class="btn btn-icon btn-danger"
                                                                @click="remove(index)">
                                                                <i class="icon-bi bi-trash"></i>
                                                            </button>
                                                        </li>
                                                        <li v-if="index == (fields.length - 1)">
                                                            <button
                                                                type="button"
                                                                class="btn btn-icon btn-primary"
                                                                @click="push({
                                                                    cc_email: '',
                                                                })"
                                                                :disabled="!perviousArrayItem(fields).cc_email || errors[`cc_email-${index}`]">
                                                                <i class="bi bi-plus-lg"></i>
                                                            </button>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </FieldArray>
                            </div>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="form-group mb-0">
                                <button type="submit" class="btn btn-save btn-primary">
                                    <div v-if="isSubmitLoading" class="spinner-border spinner-border-sm" role="status"></div>
                                    <span v-else>SUBMIT</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </Form>
</template>
<style scoped>
    .min-w-113{
        min-width: 113px;
    }
</style>
<script setup>
    import axios from 'axios'
    import { Form, Field, FieldArray } from 'vee-validate'
    import { useRoute } from 'vue-router'
    import { ref, toRef, reactive } from 'vue'
    import { toast } from '@utils/toast'

    const route = useRoute()

    const isLoading = ref(false)
    const isSubmitLoading = ref(false)

    const emit = defineEmits(['emitCurrentTab'])
    const props = defineProps({
        data: Object
    })

    const homeEdit = toRef(props, 'data')
    const commsDetail = ref({})


    // For initial value of addMultiItem
    const formInitialValues = reactive({
        addMultiItem: [
            {
                cc_email: '',
            }
        ]
    })


    // For get pervious array item
    const perviousArrayItem = (value) => {
        let perviousItem = value[value.length - 1]
        return perviousItem.value
    }


    // For get comms data
    if(homeEdit.value.comms){
        commsDetail.value = JSON.parse(homeEdit.value.comms)
        formInitialValues.addMultiItem = commsDetail.value.addMultiItem
    }


    // For form on submit
    const onSubmit = (v, { resetForm }) => {
        isSubmitLoading.value = true

        axios.post('/api/save-comms', {
            id: route.params.id,
            comms: v
        }).then(res => {
            if(res.data.status){
                toast(res.data.message, 'success').show()

                setTimeout(() => {
                    isSubmitLoading.value = false
                    emit('emitCurrentTab', 'Comms')
                }, 400)
            }
        }).catch(error => {
            toast(error.response.data.message, 'error').show()
            isSubmitLoading.value = false
        })

    }


</script>
