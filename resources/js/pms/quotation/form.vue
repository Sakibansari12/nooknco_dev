<template>
    <div class="page-wrap property-add">
        <div class="page-title mb-4">
            <div class="row gy-3 align-items-center">
                <div class="col align-self-end">
                    <h1 class="h2 mb-0">{{ route.params.id ? 'Modify Quotation' : 'New Quotation' }}</h1>
                </div>
                <div class="col-auto">
                    <router-link :to="{ name: 'quotation-list' }" class="btn rounded-pill btn-secondary-light">
                        <i class="icon-list me-2"></i>
                        Manage
                    </router-link>
                </div>
            </div>
        </div>
        <section class="section">
            <div class="page-content">
                <div class="booking-filter">
                    <Form @submit="onFrmSearch" v-slot="{ errors, resetForm }">
                        <div class="row gy-4">
                            <div class="col-12">
                                <div class="links-box">
                                    <div class="row g-2 g-md-3">
                                        <div
                                            v-for="(obj, idx) in location"
                                            class="col-6 col-md-4 col-lg-3 col-xxl-auto">
                                            <div class="label-radio">
                                                <Field
                                                    type="radio"
                                                    name="location[]"
                                                    :id="`lr${idx}`"
                                                    :value="obj.id"
                                                    v-model="vLocationId"
                                                    rules="required"
                                                    @change="onLocationChange(obj, resetForm)"
                                                />
                                                <label :for="`lr${idx}`" :class="{'border-danger': errors['location[]']}">
                                                    <h3>{{ obj.location_name }}</h3>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="search-location-properties">
                                    <div class="row gy-3 gx-2 gx-md-3">
                                        <div class="col-6 col-lg-3">
                                            <div class="form-group mb-0">
                                                <label for="">Arrival<span class="text-danger">*</span></label>
                                                <Field
                                                    name="check-in-date"
                                                    v-model="checkInDate"
                                                    rules="required"
                                                    v-slot="{ field }">
                                                    <DatePicker
                                                        ref="checkInDateRef"
                                                        v-bind="field"
                                                        v-model="checkInDate"
                                                        :format="format"
                                                        :enable-time-picker="false"
                                                        :min-date="new Date()"
                                                        :input-class-name="`form-control ${errors['check-in-date'] ? 'border-danger' : ''}`"
                                                        :clearable="false"
                                                        prevent-min-max-navigation
                                                        auto-apply
                                                    />
                                                </Field>
                                            </div>
                                        </div>
                                        <div class="col-6 col-lg-3">
                                            <div class="form-group mb-0">
                                                <label for="">Departure<span class="text-danger">*</span></label>
                                                <Field name="check-out-date" v-model="checkOutDate" rules="required" v-slot="{ field }">
                                                    <DatePicker
                                                        ref="checkOutDateRef"
                                                        v-bind="field"
                                                        v-model="checkOutDate"
                                                        :format="format"
                                                        :enable-time-picker="false"
                                                        :min-date="checkOutMinDate"
                                                        :start-date="checkOutMinDate"
                                                        :input-class-name="`form-control ${errors['check-out-date'] ? 'border-danger' : ''}`"
                                                        :clearable="false"
                                                        prevent-min-max-navigation
                                                        auto-apply
                                                    />
                                                </Field>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <div class="row gx-2 gy-3 g-md-3">
                                                <div class="col-6 col-lg">
                                                    <div class="form-group mb-0">
                                                        <label for="">No. of Adults</label>
                                                        <Field
                                                            as="select"
                                                            name="no_adults"
                                                            v-model="no_adults"
                                                            class="form-control form-select"
                                                            :class="{'border-danger': errors.no_adults}"
                                                            @change="resetBooking">
                                                            <option
                                                                v-for="(obj, idx) in 20"
                                                                :value="obj">
                                                                {{ obj }}
                                                            </option>
                                                        </Field>
                                                    </div>
                                                </div>
                                                <div class="col-6 col-lg">
                                                    <div class="form-group mb-0">
                                                        <label for="">No. of Children(Up to 4 yrs)</label>
                                                        <Field
                                                            as="select"
                                                            name="no_children"
                                                            v-model="no_children"
                                                            class="form-control form-select"
                                                            :class="{'border-danger': errors.no_children}"
                                                            >
                                                            <option value="" selected>Select</option>
                                                            <option value="0">0</option>
                                                            <option
                                                                v-for="(obj, idx) in 2"
                                                                :value="obj">
                                                                {{ obj }}
                                                            </option>
                                                        </Field>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-lg-auto align-self-end">
                                                    <button type="submit" class="btn w-100 btn-primary fw-bold miw-120">
                                                        <div v-if="isSearchLoading" class="spinner-border spinner-border-sm" role="status"></div>
                                                        <span v-else>SEARCH</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </Form>
                </div>
                <template v-if="noRecord || homeList.length">
                    <div class="booking-search-results mt-4 pt-4 border-top border-secondary-2">
                        <div class="d-flex justify-content-center py-4" v-if="isLoading">
                            <div class="spinner-border" role="status"></div>
                        </div>
                        <template v-else>
                            <template v-if="!noRecord">
                                <Form @submit="onSubmit" v-slot="{ errors }">
                                    <div class="row gy-4">
                                        <div class="col-12">
                                            <div class="links-box">
                                                <div class="row g-2 g-md-3">
                                                    <div
                                                        v-for="(obj, idx) in homeList"
                                                        :key="idx"
                                                        class="col-12 col-sm-6 col-lg-4 col-xxl-3">

                                                        <div class="card">
                                                            <div class="card-body p-0">
                                                                <div class="label-radio home-radio border-0">
                                                                    <Field
                                                                        type="checkbox"
                                                                        :name="`cbk-${idx}`"
                                                                        :id="`hr${idx}`"
                                                                        :value="obj.id"
                                                                        v-model="vHomeId"
                                                                        @change="onHomeRadio($event, obj.id, idx)"
                                                                        rules="required"
                                                                    />
                                                                    <label :for="`hr${idx}`" :class="{'border-danger': errors['home[]']}">
                                                                        <h3>{{ obj.home_name }}</h3>
                                                                        <p><i class="bi bi-person cms-n2"></i> {{ obj.maximum_number_of_guests }} Max Occupancy</p>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            <div class="card-footer p-0">
                                                                <table class="table table-list mb-0 fs-11">
                                                                    <tbody>
                                                                        <tr>
                                                                            <th>Price Per Night:</th>
                                                                            <td>Rs. {{ currFormat(obj.per_night_price) }}</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Number of Nights:</td>
                                                                            <td>{{ noOfNights }}</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Base Price:</td>
                                                                            <td>Rs. {{ currFormat(obj.price) }}</td>
                                                                        </tr>
                                                                        <tr v-if="calculationsItem[idx].extraGuestCharge > 0">
                                                                            <td>Extra Guest:</td>
                                                                            <td>Rs. {{ currFormat(calculationsItem[idx].extraGuestCharge) }}</td>
                                                                        </tr>

                                                                        <tr>
                                                                            <td>Discount:</td>
                                                                            <td>
                                                                                <div class="input-group small-input-group">
                                                                                    <span class="input-group-text">Rs</span>
                                                                                    <Field
                                                                                        type="number"
                                                                                        :name="`discount_amount${idx}`"
                                                                                        class="form-control"
                                                                                        :class="{'border-danger': errors[`discount_amount${idx}`]}"
                                                                                        v-model="obj.discountAmount"
                                                                                        :disabled="calculationsItem[idx].isDiscountDisabled"
                                                                                        @keyup="onChangeDiscountAmount($event, idx)"
                                                                                        :rules="{max_value: calculationsItem[idx].price.toFixed()}"
                                                                                        data-bs-toggle="tooltip"
                                                                                         style="width: 1%;"
                                                                                    />
                                                                                    <Tooltip
                                                                                        :error="errors[`discount_amount${idx}`]"
                                                                                        :message="`The value should be less than or equal to ${currFormatTotal(calculationsItem[idx].price)}`"
                                                                                    />
                                                                                </div>
                                                                            </td>
                                                                        </tr>

                                                                        <tr>
                                                                            <th>Sub Total:</th>
                                                                            <th>Rs. {{ currFormatTotal(calculationsItem[idx].totalAmount) }}</th>
                                                                        </tr>

                                                                        <template v-if="obj.additional_charge.length">
                                                                            <tr>
                                                                                <th>Add-ons</th>
                                                                                <td></td>
                                                                            </tr>
                                                                            <tr v-for="(obj, index) in obj.additional_charge">
                                                                                <td>{{ obj.name }}:</td>
                                                                                <td>Rs. {{ obj.final_price }}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>Discount:</td>
                                                                                <td>
                                                                                    <div class="input-group small-input-group">
                                                                                        <span class="input-group-text">Rs</span>
                                                                                        <Field
                                                                                            type="number"
                                                                                            :name="`add_ons_discount_amount${idx}`"
                                                                                            class="form-control"
                                                                                            :class="{'border-danger': errors[`add_ons_discount_amount${idx}`]}"
                                                                                            v-model="obj.adOnsDiscountAmount"
                                                                                            @keyup="onChangeAdOnsDiscountAmount($event, idx)"
                                                                                            :disabled="calculationsItem[idx].isDiscountDisabled"
                                                                                            :rules="{max_value: calculationsItem[idx].addOnsTotalAmount.toFixed()}"
                                                                                            data-bs-toggle="tooltip"
                                                                                            style="width: 1%;"
                                                                                        />
                                                                                        <Tooltip
                                                                                            :error="errors[`add_ons_discount_amount${idx}`]"
                                                                                            :message="`The value should be less than or equal to ${currFormatTotal(calculationsItem[idx].addOnsTotalAmount)}`"
                                                                                        />
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <th>Sub Total:</th>
                                                                                <th>Rs. {{ currFormatTotal(calculationsItem[idx].addOnsDiscountTotalAmount) }}</th>
                                                                            </tr>
                                                                        </template>
                                                                        <tr>
                                                                            <th>Total Taxable Amount:</th>
                                                                            <td>Rs. {{ currFormatTotal(totalTaxableAmount[idx]) }}</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>GST ({{ calculationsItem[idx].tax }}%):</td>
                                                                            <td>Rs. {{ currFormat(calculationsItem[idx].taxAmount) }}</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th class="text-primary">Total Amount Payable:</th>
                                                                            <th class="text-primary">Rs. {{ currFormatTotal(totalPayableAmount[idx]) }}</th>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                       <template v-if="isPropertyBookingForm">
                                        <div class="col-12">
                                            <div class="form-fields">
                                                <div class="row gx-2 gx-md-3">
                                                    <div class="col-6 col-lg">
                                                        <div class="form-group">
                                                            <label for="">Email Address<span class="text-danger">*</span></label>
                                                            <Field
                                                                type="text"
                                                                name="email_address"
                                                                class="form-control"
                                                                :class="{'border-danger': errors.email_address}"
                                                                rules="required|email"
                                                                v-model="dataRow.email"
                                                            />
                                                        </div>
                                                    </div>
                                                    <div class="col-6 col-lg">
                                                        <div class="form-group">
                                                            <label for="">Mobile Number<span class="text-danger">*</span></label>
                                                            <Field
                                                                type="text"
                                                                name="mobile_number"
                                                                class="form-control"
                                                                :class="{'border-danger': errors.mobile_number}"
                                                                rules="required|numeric"
                                                                v-model="dataRow.mobile_number"
                                                            />
                                                        </div>
                                                    </div>
                                                    <div class="col-6 col-lg">
                                                        <div class="form-group">
                                                            <label for="">First Name<span class="text-danger">*</span></label>
                                                            <Field
                                                                type="text"
                                                                name="first_name"
                                                                class="form-control"
                                                                :class="{'border-danger': errors.first_name}"
                                                                rules="required|alpha"
                                                                v-model="dataRow.first_name"
                                                            />
                                                        </div>
                                                    </div>
                                                    <div class="col-6 col-lg">
                                                        <div class="form-group">
                                                            <label for="">Last Name<span class="text-danger">*</span></label>
                                                            <Field
                                                                type="text"
                                                                name="last_name"
                                                                class="form-control"
                                                                :class="{'border-danger': errors.last_name}"
                                                                rules="required|alpha"
                                                                v-model="dataRow.last_name"
                                                            />
                                                        </div>
                                                    </div>
                                                    <div class="col-6 col-lg">
                                                        <div class="form-group">
                                                            <label for="">Validity<span class="text-danger">*</span></label>
                                                            <Field
                                                                as="select"
                                                                name="validity"
                                                                class="form-control"
                                                                :class="{'border-danger': errors.validity}"
                                                                rules="required"
                                                                v-model="dataRow.validity">
                                                                <option value="" selected disabled>Select Validity</option>
                                                                <!-- <option value="" disabled>Subject To Validity</option> -->
                                                                <option value="1">1 Hours</option>
                                                                <option value="24">24 Hours</option>
                                                                <option value="48">48 Hours</option>
                                                                <option value="72">72 Hours</option>
                                                            </Field>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 mt-0">
                                            <button type="submit" class="btn btn-save btn-primary">
                                                <div v-if="isSubmitLoading" class="spinner-border spinner-border-sm" role="status"></div>
                                                <span v-else>SUBMIT</span>
                                            </button>
                                        </div>
                                       </template>
                                    </div>
                                </Form>
                            </template>
                            <template v-else>
                                <div class="message text-center">
                                    <h6 class="fw-bold">No Record Found!</h6>
                                </div>
                            </template>
                        </template>
                    </div>
                </template>
            </div>
        </section>
    </div>
</template>

<script setup>
    import Tooltip from '@components/tooltip.vue'
    import axios from 'axios'
    import dayjs from 'dayjs'
    import { Form, Field } from 'vee-validate'
    import { useRouter, useRoute } from 'vue-router'
    import { ref, onMounted, watch, computed, defineEmits, nextTick } from 'vue'
    import { format, currFormat, currFormatTotal } from '@utils/common'
    import { toast } from '@utils/toast'

    const emit = defineEmits(['onFrmSearch'])
    const route = useRoute()
    const router = useRouter()
    const location = ref([])
    const homeList = ref([])
    const vLocationId = ref('')
    const vHomeId = ref([])
    const currentDay = dayjs()
    const checkInDate = ref()
    const checkOutDate = ref()
    const checkOutMinDate = ref(currentDay.format())
    const checkInDateRef = ref()
    const checkOutDateRef = ref()
    const noRecord = ref(false)
    const isLoading = ref(false)
    const isSearchLoading = ref(false)
    const isSubmitLoading = ref(false)
    const noOfNights = ref()
    const no_children = ref(0)
    const no_adults = ref(1)

    const state = ref(null)
    const gstSlab = ref([])

    const isPropertyBookingForm = ref(false)

    const calculationsItem = ref([])
    const dataRow = ref({})



    // For get location list
    const getLocation = async () => {
        axios.get(`/api/qlocation/detail/${route.params.id}`).then(res => {
            if(res.data.status){
                location.value = res.data.data.data
            }
        }).catch(error => {
            console.log(error)
        })
    }


    // For on change check in date
    watch(checkInDate, (newVal, oldVal) => {
        if(newVal){
            checkOutMinDate.value = dayjs(newVal).add(1, 'day').format()

            if(new Date(checkInDate.value) >= new Date(checkOutDate.value)){
                checkOutDateRef.value.clearValue()
            }
            if(new Date(checkInDate.value) >= new Date(checkOutDate.value) || !checkOutDate.value){
                checkOutDateRef.value.openMenu()
            }
        }
    })


    // For on change check out date
    watch(checkOutDate, (newVal, oldVal) => {
        if(newVal && !checkInDate.value){
            checkInDateRef.value.openMenu()
        }
    })



    // For reset booking when checkin and checkout date change
    watch([checkInDate, checkOutDate], ([newCheckInDate, newCheckOutDate]) => {
        if(typeof(newCheckInDate) != 'string' || typeof(newCheckOutDate) != 'string'){
            resetBooking()
        }
    })



    // For reset booking
    const resetBooking = () => {
        homeList.value = []
    }


    // For reset form data on location change
    const onLocationChange = (obj, resetForm) => {
        if(checkInDate.value && checkOutDate.value){
            resetForm({
                values: {
                    'location[]': vLocationId.value,
                }
            })
            homeList.value = []
        }
    }


    // For get quotation edit data
    const getQuotationEditData = () => {
        if(route.params.id){
            isSearchLoading.value = true
            isLoading.value = true
            noRecord.value = true

            axios.get(`/api/quotation/detail/${route.params.id}`).then(res => {
                if(res.data.status){
                    dataRow.value = res.data.data
                    homeList.value = dataRow.value.booking_properties
                    gstSlab.value = res.data.gst_slab
                    noOfNights.value = dataRow.value.no_of_nights

                    vLocationId.value = dataRow.value.location_id
                    checkInDate.value = dataRow.value.checkin_date
                    checkOutDate.value = dataRow.value.checkout_date

                    no_adults.value = dataRow.value.no_adults
                    no_children.value = dataRow.value.no_children

                    getEachProperty(homeList.value)

                    !homeList.value.length ? noRecord.value = true : noRecord.value = false

                    setTimeout(() => {
                        isSearchLoading.value = false
                        isLoading.value = false
                        isPropertyBookingForm.value = true
                    }, 400)

                }
            }).catch(error => {

            })
        }
    }


    // For form on search
    const onFrmSearch = (v) => {
        isSearchLoading.value = true
        isLoading.value = true
        noRecord.value = true

        vHomeId.value = []
        calculationsItem.value = []

        isPropertyBookingForm.value = false

        axios.post('/api/property/list', {
            location_id: vLocationId.value,
            checkin_date: dayjs(checkInDate.value).format('YYYY-MM-DD'),
            checkout_date: dayjs(checkOutDate.value).format('YYYY-MM-DD'),
            no_children: no_children.value,
            no_adults: no_adults.value,
        }).then(res => {
            if(res.data.status){
                homeList.value = res.data.data.property_list
                gstSlab.value = res.data.data.gst_slab
                noOfNights.value = res.data.data.no_of_nights
                state.value = res.data.data.states

                getEachProperty(homeList.value, 'search')

                !homeList.value.length ? noRecord.value = true : noRecord.value = false

                setTimeout(() => {
                    isSearchLoading.value = false
                    isLoading.value = false
                }, 400)
            }
        }).catch(error => {
            isSearchLoading.value = false
            isLoading.value = false
        })
    }


    // For get each property item
    const getEachProperty = (value, searchType) => {
        value.forEach((item, idx) => {

            homeList.value[idx].additional_charge = route.params.id ? route.params.id && searchType ? item.additional_charge : item.additional_charges_detail : item.additional_charge

            let tax  = item.gst_percentage
            let extraGuestChargePerNight = item.extra_guest_charges
            let guestIncluded = item.guests_included
            let totalGuest = no_adults.value
            let extraGuestCharge = 0
            let price = 0
            let totalAmount = 0
            let taxAmount = 0


            if(totalGuest > guestIncluded){
                let extraAddedGuestNumber = (totalGuest - guestIncluded)
                extraGuestCharge = (extraGuestChargePerNight * extraAddedGuestNumber) * noOfNights.value
                price = item.price + extraGuestCharge
            }
            else{
                price = item.price
                extraGuestCharge = 0
            }

            totalAmount = price
            taxAmount = ((totalAmount * tax) / 100)


            let additionalPrice = item.additional_charge.reduce((value, list, index) => {
                let finalPrice = list.price * noOfNights.value
                item.additional_charge[index].final_price = finalPrice
                return value += finalPrice
            }, 0)


            calculationsItem.value.push({
                id: item.id,
                perNightPrice: item.per_night_price,
                tax: tax,
                extraGuestCharge: extraGuestCharge,
                price: price,
                basePrice: item.price,
                totalAmount: totalAmount,
                taxAmount: taxAmount,
                addOnsTotalAmount: additionalPrice,
                addOnsDiscountTotalAmount: additionalPrice,
                isDiscountDisabled: route.params.id ? route.params.id && searchType ? true : false : true,
                additionalCharges: item.additional_charge,
                discountAmount: item.discountAmount,
                adOnsDiscountAmount: item.adOnsDiscountAmount,
            })


            getSlabBaseGst(gstSlab.value, idx)

            if(route.params.id && !searchType){
                vHomeId.value.push(item.id)

                if(item.discountAmount){
                    onChangeDiscountAmount('', idx, item.discountAmount)
                }
                if(item.adOnsDiscountAmount){
                    onChangeAdOnsDiscountAmount('', idx, item.adOnsDiscountAmount)
                }
            }
        })
    }


    // For home radio input change
    const onHomeRadio = (e, id, idx) => {
        isPropertyBookingForm.value = vHomeId.value.length ? true : false
        calculationsItem.value[idx].isDiscountDisabled = e.target.checked ? false : true

        if(!e.target.checked && homeList.value[idx].discountAmount){
            homeList.value[idx].discountAmount = ''
            onChangeDiscountAmount('', idx, 0)
        }
        if(!e.target.checked && homeList.value[idx].adOnsDiscountAmount){
            homeList.value[idx].adOnsDiscountAmount = ''
            onChangeAdOnsDiscountAmount('', idx, 0)
        }

    }


    // For get slab base gst
    const getSlabBaseGst = (list, idx) => {
        let slabAmount = totalTaxableAmount.value[idx] >= 1 ? totalTaxableAmount.value[idx] / noOfNights.value : 1
        //let slabAmount = totalTaxableAmount.value[idx] / noOfNights.value

        if(slabAmount < 1){
            calculationsItem.value[idx].tax = ''
            calculationsItem.value[idx].taxAmount = calculationsItem.value[idx].taxAmount = ((totalTaxableAmount.value[idx] * calculationsItem.value[idx].tax) / 100)
        }
        // if(totalTaxableAmount.value[idx] == 0){
        //     calculationsItem.value[idx].tax = 0
        //     calculationsItem.value[idx].taxAmount = 0
        // }
        else{
            list.forEach((item, index) => {
                if(slabAmount >= item.slabs_start && slabAmount <= item.slabs_upto){
                    calculationsItem.value[idx].tax = item.gst_percentage
                    calculationsItem.value[idx].taxAmount = ((totalTaxableAmount.value[idx] * calculationsItem.value[idx].tax) / 100)
                }
            })
        }
    }


    // For on change discount amount
    const onChangeDiscountAmount = (e, idx, price) => {
        const discountAmount = e ? e.target.value : price.toFixed()

        if(Number(discountAmount) > Number(calculationsItem.value[idx].price)){
            calculationsItem.value[idx].totalAmount = calculationsItem.value[idx].price
        }
        else{
            calculationsItem.value[idx].totalAmount = calculationsItem.value[idx].price - discountAmount
        }

        calculationsItem.value[idx].discountAmount = discountAmount

        getSlabBaseGst(gstSlab.value, idx)
    }


    // For on change add ons discount amount
    const onChangeAdOnsDiscountAmount = (e, idx, price) => {
        const adOnsDiscountAmount = e ? e.target.value : price

        if(Number(adOnsDiscountAmount) > Number(calculationsItem.value[idx].addOnsTotalAmount)){
            calculationsItem.value[idx].addOnsDiscountTotalAmount = calculationsItem.value[idx].addOnsTotalAmount
        }
        else{
            calculationsItem.value[idx].addOnsDiscountTotalAmount = calculationsItem.value[idx].addOnsTotalAmount - adOnsDiscountAmount
        }

        calculationsItem.value[idx].adOnsDiscountAmount = adOnsDiscountAmount

        getSlabBaseGst(gstSlab.value, idx)
    }


    // For get total Taxable amount
    const totalTaxableAmount = computed(() => {
        let totalTaxableAmount = []

        calculationsItem.value.forEach((item, idx) => {
            let total = item.totalAmount + item.addOnsDiscountTotalAmount
            calculationsItem.value[idx].totalTaxableAmount = total
            totalTaxableAmount.push(total)
        })

        return totalTaxableAmount
    })


    // For get total payable amount
    const totalPayableAmount = computed(() => {
        let totalPayableAmount = []

        calculationsItem.value.forEach((item, idx) => {
            let total = item.totalTaxableAmount + item.taxAmount
            calculationsItem.value[idx].totalPayableAmount = total
            totalPayableAmount.push(total)
        })

        return totalPayableAmount
    })


    // For form on Submit
    const onSubmit = (v) => {
        isSubmitLoading.value = true

        let calculationsItemMap = calculationsItem.value.filter(item => item.isDiscountDisabled != true)

        v.locationId = vLocationId.value
        v.checkInDate = dayjs(checkInDate.value).format('YYYY-MM-DD')
        v.checkOutDate = dayjs(checkOutDate.value).format('YYYY-MM-DD')
        v.noOfNights = noOfNights.value
        v.no_children = no_children.value
        v.no_adult = no_adults.value
        v.property_list = calculationsItemMap
        v.id = route.params.id


        axios.post('/api/quotation/save', v).then(res => {
            if(res.data.status){
                setTimeout(() => {
                    toast(res.data.message, 'success').show()
                    isSubmitLoading.value = false
                    router.push({name: 'quotation-list'})
                }, 400)
            }
        }).catch(error => {
            toast(error.response.data.message, 'error').show()
            isSubmitLoading.value = false
        })
    }


    onMounted(() => {
        getLocation()
        getQuotationEditData()
    })


</script>
