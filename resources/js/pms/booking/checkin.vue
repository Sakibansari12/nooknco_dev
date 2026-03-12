<template>
    <div class="page-wrap">
        <div class="page-title mb-4">
            <div class="row gy-3 align-items-center">
                <div class="col align-self-end">
                    <h1 class="h2 mb-0">Upload Guest ID</h1>
                </div>
                <div class="col-auto">
                    <router-link :to="{ name: 'booking-list' }" class="btn rounded-pill btn-secondary-light">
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
                <Form @submit="onSubmit" v-slot="{ errors }">
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <h6 class="mb-0 fw-bold">Booking ID : {{ bookingID }}</h6>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="row nth-row g-4">
                                <div class="col-12 col-lg-6" v-for="(obj, index) in guests">
                                    <div class="multi-row">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="small-action-btn">
                                                                <div class="btn btn-icon btn-secondary-light pe-none">{{ index + 1 }}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row gx-3">
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label for="">Name<span v-if="!index" class="text-danger">*</span></label>
                                                        <Field
                                                            type="text"
                                                            :name="`name-${index}`"
                                                            class="form-control"
                                                            :class="{'border-danger': errors[`name-${index}`]}"
                                                            v-model="obj.name"
                                                            :rules="!index ? 'required' : ''"
                                                        />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label for="">Email<span v-if="!index" class="text-danger">*</span></label>
                                                        <Field
                                                            type="text"
                                                            :name="`email-${index}`"
                                                            class="form-control"
                                                            :class="{'border-danger': errors[`email-${index}`]}"
                                                            v-model="obj.email"
                                                            @input="onInputChange($event, index, 'email')"
                                                            :rules="!index ? 'required|email' : 'email'"
                                                            data-bs-toggle="tooltip"
                                                        />
                                                        <Tooltip
                                                            :error="obj.guestUniqueEmailMessage"
                                                        />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label for="">Mobile No<span v-if="!index" class="text-danger">*</span></label>
                                                        <Field
                                                            type="text"
                                                            :name="`mobile_no-${index}`"
                                                            class="form-control"
                                                            :class="{'border-danger': errors[`mobile_no-${index}`]}"
                                                            v-model="obj.mobile_no"
                                                            @input="onInputChange($event, index, 'number')"
                                                            :rules="!index ? 'required|numeric|max:16|min:8' : 'numeric|max:16|min:8'"
                                                            data-bs-toggle="tooltip"
                                                        />
                                                        <Tooltip
                                                            :error="obj.guestUniqueNumberMessage"
                                                        />
                                                    </div>
                                                </div>

                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label for="">DOB<span v-if="!index" class="text-danger">*</span></label>
                                                        <Field :name="`dob-${index}`" v-model="obj.dob" v-slot="{ field }">
                                                            <DatePicker
                                                                ref="dob"
                                                                v-bind="field"
                                                                :name="`dob-${index}`"
                                                                v-model="obj.dob"
                                                                :format="format"
                                                                :enable-time-picker="false"
                                                                input-class-name="form-control"
                                                                :clearable="false"
                                                                :max-date="new Date()"
                                                                prevent-min-max-navigation
                                                                auto-apply
                                                                @date-update="setDOB($event, index)"
                                                            />
                                                        </Field>
                                                    </div>
                                                </div>

                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label for="">Anniversary<span v-if="!index" class="text-danger">*</span></label>
                                                        <Field :name="`anniversary-${index}`" v-model="obj.anniversary" v-slot="{ field }">
                                                            <DatePicker
                                                                ref="anniversary"
                                                                v-bind="field"
                                                                :name="`anniversary-${index}`"
                                                                v-model="obj.anniversary"
                                                                :format="format"
                                                                :enable-time-picker="false"
                                                                input-class-name="form-control"
                                                                :clearable="false"
                                                                prevent-min-max-navigation
                                                                :max-date="new Date()"
                                                                auto-apply
                                                                @date-update="setAnniversary($event, index)"
                                                            />
                                                        </Field>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-lg-12">
                                                <div class="form-group">
                                                    <label for="">Id Proof<span v-if="!index" class="text-danger">*</span></label>
                                                    <UploadFile
                                                        :name="`image${index}`"
                                                        :id="`image${index}`"
                                                        fileType="image"
                                                        acceptType="image/*"
                                                        info="Max size: 1mb"
                                                        changeText="To change the image please click / drag new image here!"
                                                        size="1"
                                                        ratio="40%"
                                                        :isDeleteDisabled="true"
                                                        :filePath="obj.id_proof_img ? uploadFilePath + obj.id_proof_img : ''"
                                                        :fileName="obj.id_proof_img"
                                                        :rules="obj.id_proof_img ? 'image|size:1048|ext:jpg,jpeg,webp,svg,png' : !index ? 'required|image|size:1048|ext:jpg,jpeg,webp,svg,png' : ''"
                                                        @emitUploadFile="getUploadFile($event, index)"
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row pt-4">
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
    import Tooltip from '@components/tooltip.vue'
    import axios from 'axios'
    import dayjs from 'dayjs'
    import { ref, onMounted, defineAsyncComponent, nextTick } from 'vue'
    import { Form, Field } from 'vee-validate'
    import { toast } from '@utils/toast'
    import { useRoute } from 'vue-router'
    import { format, currFormat, currFormatTotal } from '@utils/common'

    const UploadFile = defineAsyncComponent(() => import('@components/upload-file.vue'))
    const route = useRoute()
    const booking = ref({})
    const uploadFilePath = ref('')
    const isLoading = ref(false)
    const isSubmitLoading = ref(false)
    const bookingID = ref('')
    const disableDate = ref(new Date())

    // For initial value of guest
    const guests = ref([
        {
            name: '',
            email: '',
            mobile_no: '',
            id_proof_img: '',
            dob: '',
            anniversary:''
        }
    ])

    const setDOB = (e, idx) =>{
        guests.value[idx].dob = dayjs(e).format('YYYY-MM-DD')
    }

    const setAnniversary = (e, idx) =>{
        guests.value[idx].anniversary = dayjs(e).format('YYYY-MM-DD')
    }

    // For get guests data
    const getBookingDetail = () => {
        console.log(route.params.id)
        if(route.params.id){
            isLoading.value = true
            axios.get(`/api/property/booking/${route.params.id}`).then(res => {

                if(res.data.status){
                    bookingID.value = res.data.data.booking_id
                    booking.value = res.data.data
                    let guestsIds = res.data.data.bookingGuestsIds
                    let guestIncludedNo = parseInt(res.data.data.no_of_adult)
                    guestIncludedNo = guestIncludedNo
                    let guestDetail = JSON.parse(res.data.data.customer_detail)
                    let guestFullName = guestDetail.first_name + ' ' + guestDetail.last_name
                    if(guestsIds.length){
                        uploadFilePath.value = res.data.id_path
                        guests.value = guestsIds

                        for(let i = 0; i < guestsIds.length; i++){
                            guests.value[i].isFileUpload = false
                        }




                    }
                    else{

                        for(let i = 0; i < guestIncludedNo; i++){
                            if(i == 0){
                                guests.value[i].name = guestFullName
                                guests.value[i].email = guestDetail.email
                                guests.value[i].mobile_no = guestDetail.mobile_number
                                guests.value[i].dob = guestDetail.dob
                                guests.value[i].anniversary = guestDetail.anniversary
                                guests.value[i].isFileUpload = false
                                guests.value[i].id = ''
                            }
                            else{
                                guests.value.push({
                                    name: '',
                                    email: '',
                                    mobile_no: '',
                                    id_proof_img: '',
                                    isFileUpload: false,
                                    id: '',
                                    dob:'',
                                    anniversary:''
                                })
                            }



                        }
                    }
                    console.log('guests.value', guests.value)
                    setTimeout(() => {
                        isLoading.value = false;
                    }, 400)
                }
            }).catch(error => {
                isLoading.value = false;
            })
        }
    }



    // For upload file values
    const getUploadFile = (value, idx) => {
        guests.value[idx].id_proof_img = value.filename
        if(value.status){
            guests.value[idx].isFileUpload = true
        }
    }

    const onInputChange = ({ target }, idx, inputType) => {
        guests.value.forEach(async el => {
            if(inputType == 'email'){
                if(target.value && target.value.toLowerCase() === el.email.toLowerCase()){
                    guests.value[idx].guestUniqueEmailMessage = await 'Email ID already taken'
                }
                else{
                    guests.value[idx].guestUniqueEmailMessage = ''
                }
            }
            else if(inputType == 'number'){
                if(target.value && target.value === el.mobile_no){
                    guests.value[idx].guestUniqueNumberMessage = await 'Mobile no already taken'
                }
                else{
                    guests.value[idx].guestUniqueNumberMessage = ''
                }
            }

        })
    }

    // For form on submit
    const onSubmit = (v) => {
        isSubmitLoading.value = true
        axios.post('/api/property/booking/ids', {
            guest_list: guests.value,
            property_booking_id: route.params.id,
            checkin_date: dayjs(booking.value.checkin_date).format('YYYY-MM-DD'),
            checkout_date: dayjs(booking.value.checkout_date).format('YYYY-MM-DD')
        }).then(res => {
            if(res.data.status){
                toast(res.data.message, 'success').show()

                setTimeout(() => {
                    isSubmitLoading.value = false
                    getBookingDetail()
                }, 400)
            }
        }).catch(error => {
            toast(error.response.data.message, 'error').show()
            isSubmitLoading.value = false
        })
    }

    onMounted(() => {
        getBookingDetail()
    })
</script>
