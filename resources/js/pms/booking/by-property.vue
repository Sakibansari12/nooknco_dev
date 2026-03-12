<template>
    <div class="page-wrap property-add">
        <div class="page-title mb-4">
            <div class="row gy-3 align-items-center">
                <div class="col align-self-end">
                    <h1 class="h2 mb-0">New Booking</h1>
                </div>
                <div class="col-auto">
                    <router-link :to="{ name: 'booking-list' }" class="btn rounded-pill btn-secondary-light">
                        <i class="icon-list me-2"></i>
                        Manage
                    </router-link>
                </div>
            </div>
        </div>
        <ul class="list-tab list-group mb-4">
            <li class="list-group-item">
                <router-link :to="{name: 'by-location'}">By Location</router-link>
            </li>
            <li class="list-group-item">
                <router-link :to="{name: 'by-property'}" class="active">By Property</router-link>
            </li>
        </ul>
        <section class="section">
            <Form @submit="onFrmSearch" v-slot="{ errors, resetForm }">
                <div class="links-box mb-4">
                    <div class="row g-2 g-md-3">
                        <div
                            v-for="(obj, idx) in location"
                            class="col-6 col-md-4 col-lg-3 col-xxl-auto">
                            <div class="label-radio">
                                <Field
                                    type="radio"
                                    name="location[]"
                                    :id="`hr${idx}`"
                                    :value="obj.id"
                                    v-model="vLocationId"
                                    rules="required"
                                    @change="onLocationChange(obj, resetForm)"
                                />
                                <label :for="`hr${idx}`" :class="{'border-danger': errors['location[]']}">
                                    <h3>{{ obj.location_name }}</h3>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <template v-if="noRecord || homeList.length">
                    <div class="links-box my-4 pt-4 border-top border-secondary-2">
                        <div class="d-flex justify-content-center py-4" v-if="isLoading">
                            <div class="spinner-border" role="status"></div>
                        </div>
                        <template v-else>
                            <template v-if="!noRecord">
                                <div class="row g-2 g-md-3">
                                    <div
                                        v-for="(obj, idx) in homeList"
                                        :key="idx"
                                        class="col-6 col-md-4 col-lg-3 col-xxl-auto">
                                        <div class="label-radio">
                                            <Field
                                                type="radio"
                                                name="home[]"
                                                :id="`pr${idx}`"
                                                :value="obj.id"
                                                v-model="vHomeId"
                                                @change="onHomeRadio($event, obj.id, idx, resetForm, obj.minStay)"
                                                rules="required"
                                            />
                                            <label :for="`pr${idx}`" :class="{'border-danger': errors['home[]']}">
                                                <h3>{{  obj.home_name }}</h3>
                                                <div class="row gx-0 align-items-center">
                                                    <div class="col-auto">
                                                        <p class="mb-0 lh-normal"><i class="bi bi-person cms-n2"></i> {{ obj.maximum_number_of_guests }} Max Occupancy</p>
                                                    </div>
                                                    <div class="col-auto px-2 lh-normal">|</div>
                                                    <div class="col-auto">
                                                        <p class="mb-0 lh-normal"><i class="icon-property fs-13 me-1"></i> {{ obj.minStay }} Min Stay</p>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </template>
                            <template v-else>
                                <div class="message text-center">
                                    <h6 class="fw-bold">No Property Found</h6>
                                </div>
                            </template>
                        </template>
                    </div>



                    <template v-if="isSearchFormShow">
                        <div class="d-flex justify-content-center py-4" v-if="isSearchFormLoading">
                            <div class="spinner-border" role="status"></div>
                        </div>

                        <div class="search-location-properties mb-4" v-else>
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
                                                @date-update="onChangeCheckInDate"
                                                auto-apply
                                                :disabledDates="checkoutDisabledDates"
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
                                                :disabledDates="checkoutDisabledDates"
                                            />
                                        </Field>
                                    </div>
                                </div>

                                <!-- <div class="col-6 col-lg-3">
                                    <div class="form-group mb-0">
                                        <label for="">Arrival - Departure<span class="text-danger">*</span></label>
                                        <Field
                                            name="searchDateRange"
                                            v-model="searchDateRange"
                                            v-slot="{ field }"
                                            rules="required"
                                            >
                                            <DatePicker
                                                ref="searchDateRangeRef"
                                                v-bind="field"
                                                v-model="searchDateRange"
                                                :enable-time-picker="false"
                                                placeholder="From-To"
                                                :format="dateRangeFormat"
                                                auto-apply
                                                range multi-calendars
                                                :input-class-name="errors.searchDateRange ? 'form-control border-danger' : 'form-control'"
                                                :disabled-dates="checkoutDisabledDates"
                                                @update:model-value="dateUpdate"
                                            />
                                        </Field>
                                    </div>
                                </div> -->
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
                                                    <option value="" selected >Please Select</option>
                                                    <option value="0" selected>0</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>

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
                    </template>
                </template>
            </Form>
            <div class="page-content">
                <Form @submit="onSubmit" v-slot="{ errors, resetForm }">
                    <template v-if="isFilterActive">
                        <div class="d-flex justify-content-center py-4" v-if="isSubmitFormLoading">
                            <div class="spinner-border" role="status"></div>
                        </div>
                        <template v-else>
                            <div class="message text-center" v-if="isExtraFormFieldsError">
                                <h6 class="fw-bold">No Record Found!</h6>
                            </div>
                            <div class="form-fields" v-else>
                                <div class="row gx-2 gx-md-3">
                                    <div class="col-6 col-lg-3">
                                        <div class="form-group">
                                            <label for="">Email Address<span class="text-danger">*</span></label>
                                            <Field
                                                type="text"
                                                name="email_address"
                                                class="form-control"
                                                :class="{'border-danger': errors.email_address}"
                                                @keyup="fetchGuestDetail($event, errors.email_address, 'email')"
                                                v-model="guestDetail.email"
                                                rules="required|email"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-6 col-lg-3">
                                        <div class="form-group">
                                            <label for="">Mobile Number<span class="text-danger">*</span></label>
                                            <Field
                                                type="text"
                                                name="mobile_number"
                                                class="form-control"
                                                :class="{'border-danger': errors.mobile_number}"
                                                @keyup="fetchGuestDetail($event, errors.mobile_number, 'number')"
                                                v-model="guestDetail.mobile_no"
                                                rules="required|numeric"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-6 col-lg-3">
                                        <div class="form-group">
                                            <label for="">First Name<span class="text-danger">*</span></label>
                                            <Field
                                                type="text"
                                                name="first_name"
                                                class="form-control"
                                                :class="{'border-danger': errors.first_name}"
                                                v-model="guestDetail.name"
                                                rules="required|alpha_spaces"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-6 col-lg-3">
                                        <div class="form-group">
                                            <label for="">Last Name<span class="text-danger">*</span></label>
                                            <Field
                                                type="text"
                                                name="last_name"
                                                class="form-control"
                                                :class="{'border-danger': errors.last_name}"
                                                v-model="guestDetail.last_name"
                                                rules="required|alpha_spaces"
                                            />
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 text-end" v-if="constPropertyDetail">
                                    <div class="row justify-content-end">
                                        <div class="col-auto">
                                            <table class="table fs-13 table-sm table-borderless w-auto booking-price-info">
                                                <tbody>
                                                    <tr>
                                                        <th>Price Per Night:</th>
                                                        <td>Rs. {{  currFormat(constPropertyDetail.per_night_price) }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Number of Nights:</td>
                                                        <td>{{ noOfNights }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Base Price:</th>
                                                        <td>Rs. {{ currFormat(constPropertyDetail.price) }}</td>
                                                    </tr>

                                                    <tr v-if="extraGuestCharge > 0">
                                                        <td>Extra Guest:</td>
                                                        <td>Rs. {{ currFormat(extraGuestCharge) }}</td>
                                                    </tr>


                                                    <tr>
                                                        <td>Discount:</td>
                                                        <td>
                                                            <div class="input-group small-input-group">
                                                                <span class="input-group-text">Rs</span>
                                                                <Field
                                                                    type="number"
                                                                    name="discount_amount"
                                                                    class="form-control"
                                                                    :class="{'border-danger': errors.discount_amount}"
                                                                    v-model="discountAmount"
                                                                    @keyup="onChangeDiscountAmount"
                                                                    :rules="{max_value: price}"
                                                                    data-bs-toggle="tooltip"
                                                                />
                                                                <Tooltip
                                                                    :error="errors.discount_amount"
                                                                    :message="`The value should be less than or equal to ${currFormatTotal(price)}`"
                                                                />
                                                            </div>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <th>Sub Total:</th>
                                                        <th>Rs. {{ currFormatTotal(totalAmount) }}</th>
                                                    </tr>

                                                    <template v-if="constPropertyDetail.additional_charge.length">
                                                        <tr>
                                                            <th>Add-ons</th>
                                                            <td></td>
                                                        </tr>
                                                        <tr v-for="(obj, index) in constPropertyDetail.additional_charge">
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
                                                                        name="add_ons_discount_amount"
                                                                        class="form-control"
                                                                        :class="{'border-danger': errors.add_ons_discount_amount}"
                                                                        v-model="adOnsDiscountAmount"
                                                                        @keyup="onChangeAdOnsDiscountAmount"
                                                                        :rules="{max_value: addOnsTotalAmount}"
                                                                        data-bs-toggle="tooltip"
                                                                    />
                                                                    <Tooltip
                                                                        :error="errors.add_ons_discount_amount"
                                                                        :message="`The value should be less than or equal to ${currFormatTotal(addOnsTotalAmount)}`"
                                                                    />
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Sub Total:</th>
                                                            <th>Rs. {{ currFormatTotal(addOnsDiscountTotalAmount) }}</th>
                                                        </tr>
                                                    </template>
                                                    <tr>
                                                        <th>Total Taxable Amount:</th>
                                                        <td>Rs. {{ currFormatTotal(totalTaxableAmount) }}</td>
                                                    </tr>

                                                    <tr>
                                                        <td>GST ({{ tax }}%):</td>
                                                        <td>Rs. {{ currFormat(taxAmount) }}</td>
                                                    </tr>


                                                    <tr class="fs-6">
                                                        <th class="text-primary">Total Amount Payable:</th>
                                                        <th class="text-primary">Rs. {{ currFormatTotal(totalPayableAmount) }}</th>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="">Note</label>
                                        <textarea name="booking_note" v-model="booking_note" id="" cols="30" rows="4" class="form-control"></textarea>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="row">
                                        <!-- <div class="col-2">
                                            <div class="form-group">
                                                <div class="form-check form-check-lg form-check-box border-0 p-0">
                                                    <div class="row gx-2">
                                                        <div class="col-auto">
                                                            <Field
                                                                type="checkbox"
                                                                name="cbk-block"
                                                                id="cbk-block"
                                                                class="form-check-input"
                                                                v-model="isBlock"
                                                                :value="1"
                                                                :unchecked-value="0"
                                                            />
                                                        </div>
                                                        <div class="col">
                                                            <label for="cbk-block">Don't Block</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> -->

                                        

                                    </div>
                                </div>

                                <div class="col-12 pt-4">
                                    <button type="submit" class="btn btn-save btn-primary">
                                        <div v-if="isSubmitLoading" class="spinner-border spinner-border-sm" role="status"></div>
                                        <span v-else>SUBMIT</span>
                                    </button>
                                </div>
                            </div>

                        </template>
                    </template>
                </Form>
            </div>

        </section>
    </div>
</template>

<script setup>
    import Tooltip from '@components/tooltip.vue'
    import axios from 'axios'
    import dayjs from 'dayjs'
    import { Form, Field, ErrorMessage } from 'vee-validate'
    import { useRouter, useRoute } from 'vue-router'
    import { ref, onMounted, watch, nextTick, computed } from 'vue'
    import { format, currFormat, currFormatTotal, dateRangeFormat } from '@utils/common'
    import { toast } from '@utils/toast'

    const route = useRoute()
    const router = useRouter()
    const location = ref([])
    const homeList = ref([])
    const homePrices = ref({})
    const vLocationId = ref('')
    const vHomeId = ref('')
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
    const tax = ref()

    const taxAmount = ref()
    const totalAmount = ref()
    const discountAmount = ref()

    const no_children = ref(0)
    const no_adults = ref(1)
    const price = ref()

    const isFilterActive = ref(false)

    const constPropertyDetail = ref({})

    const isSubmitFormLoading = ref(false)
    const isExtraFormFieldsError = ref(false)

    const disabledDates = ref( [])
    const gstText = ref('Exclusive')

    const isInvoiceRequired = ref(0)
    const state = ref(null)

    const gstSlab = ref([])
    const guestIncluded = ref()
    const extraGuestCharge = ref(0)
    const extraGuestChargePerNight = ref()
    const totalGuest = ref()
    const extraAddedGuestNumber = ref()

    const isSearchFormShow = ref(false)
    const isSearchFormLoading = ref(false)

    const addOnsTotalAmount = ref()
    const addOnsDiscountTotalAmount = ref()
    const adOnsDiscountAmount = ref()

    const isBlock = ref(0)

    const checkinDisabledDates = ref([])
    const checkoutDisabledDates = ref([])
    const matchValue = ref(false)
    const booking_note = ref('')
    const disableDatesArray = ref([])

    const searchDateRange = ref()

    const isEmailNotSent = ref(0)

    const getMinStay = ref()


    const guestDetail = ref({})




    const dateUpdate = (e)=>{
        console.log(e)
    }

    

    // For get location list
    const getLocation = async () => {
        axios.get(`/api/location`, {
            params: {
                status: 1
            }
        }).then(res => {
            if(res.data.status){
                location.value = res.data.data.data;
            }
        }).catch(error => {
            console.log(error)
        })
    }


    // For on change check in date
    watch(checkInDate, async (newVal, oldVal) => {

        let disableDatesCount = 0;
        matchValue.value = false

        if(newVal){
            try{
                const formData = {
                    home_id: vHomeId.value,
                    checkin_date: dayjs(newVal).format('YYYY-MM-DD')
                }
                
                const res = await axios.post(`/api/get/min/stay`, formData)

                
                if(res.data.status){
                    getMinStay.value = res.data.minStay
                }


                checkOutMinDate.value = dayjs(newVal).add(getMinStay.value, 'day').format()

                if(new Date(checkInDate.value) >= new Date(checkOutDate.value)){
                    checkOutDateRef.value.clearValue()
                }
                if(new Date(checkInDate.value) >= new Date(checkOutDate.value) || !checkOutDate.value){
                    checkOutDateRef.value.openMenu()
                }

                let dDate;

                for(let i = 1; i<=30; i++){
                    let nextCheckoutDate;
                    nextCheckoutDate = dayjs(new Date(newVal)).add(i, 'day').format('YYYY-MM-DD');
                    disableDatesArray.value.forEach((item, ci) => {
                        let checkDate = dayjs(new Date(item)).format('YYYY-MM-DD');
                        if(nextCheckoutDate === checkDate){
                            if(!matchValue.value){
                                disabledDates.value.forEach(di=>{
                                    if(dayjs(new Date(di)).format('YYYY-MM-DD') === checkDate){
                                        dDate = checkDate;
                                        matchValue.value = true;
                                    }
                                })
                            }
                        }
                    })
                }

                if(dDate !=undefined){
                    checkoutDisabledDates.value =[];
                    let nextDisableDate;
                    for(let i = 0; i<=600; i++){
                        nextDisableDate = dayjs(new Date(dDate)).add(i, 'day').format('YYYY-MM-DD');
                        nextDisableDate = new Date(nextDisableDate);
                        checkoutDisabledDates.value.push(nextDisableDate);
                    }
                }

                // if(dDate !=undefined){
                //     dDate = new Date(dDate)
                //     checkoutDisabledDates.value = disableDatesArray.value.filter(
                //         disabledDate => disabledDate.getTime() !== dDate.getTime()
                //     );
                // }
            }
            catch(error){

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
        isFilterActive.value = false
    }



    //For on change checkin date for get min stay
    const onChangeCheckInDate = (date) => {
        
    }



    const resetSearchForm = () => {
        checkInDate.value = ''
        checkOutDate.value = ''
        no_adults.value = 1
        no_children.value = ''
    }



    const onLocationChange = (obj, resetForm) => {
        vHomeId.value = ''

        resetSearchForm()
        getProperty()
    }



    const getProperty = (v) => {
        isSearchFormShow.value = false
        isFilterActive.value = false
        isLoading.value = true
        noRecord.value = true

        axios.post('/api/property/list/by/id', {
            location_id: vLocationId.value,
            checkin_date: dayjs(new Date()).format('YYYY-MM-DD'),
            checkout_date: dayjs(new Date()).format('YYYY-MM-DD')
        }).then(res => {
            if(res.data.status){
                homeList.value = res.data.data.property_list
                noOfNights.value = res.data.data.no_of_nights
                !homeList.value.length ? noRecord.value = true : noRecord.value = false

                setTimeout(() => {
                    isLoading.value = false
                }, 400)
            }
        }).catch(error => {
            toast(error.response.data.message, 'error').show()
            isLoading.value = false
        })
    }



    // For form on search
    const onFrmSearch = (v) => {
        isSearchLoading.value = true
        isSubmitFormLoading.value = true
        isFilterActive.value = true

        axios.post('/api/property/avaliability/detail', {
            location_id: vLocationId.value,
            checkin_date: dayjs(checkInDate.value).format('YYYY-MM-DD'),
            checkout_date: dayjs(checkOutDate.value).format('YYYY-MM-DD'),
            no_children: no_children.value,
            no_adults: no_adults.value,
            propertyId: vHomeId.value
        }).then(res => {
            if(res.data.status){
                if(res.data.data.propertyDetail != null){
                    gstSlab.value = res.data.data.gst_slab
                    noOfNights.value = res.data.data.no_of_nights
                    constPropertyDetail.value = res.data.data.propertyDetail
                    state.value = res.data.data.states

                    tax.value = res.data.data.propertyDetail.gst_percentage
                    extraGuestChargePerNight.value = constPropertyDetail.value.extra_guest_charges
                    guestIncluded.value = constPropertyDetail.value.guests_included
                    totalGuest.value = no_adults.value


                    if(totalGuest.value > guestIncluded.value){
                        extraAddedGuestNumber.value = (totalGuest.value - guestIncluded.value)
                        extraGuestCharge.value = (extraGuestChargePerNight.value * extraAddedGuestNumber.value) * noOfNights.value
                        price.value = constPropertyDetail.value.price + extraGuestCharge.value
                        totalAmount.value = price.value
                        taxAmount.value = ((totalAmount.value * tax.value) / 100)

                    }
                    else{
                        price.value = constPropertyDetail.value.price
                        totalAmount.value = price.value
                        taxAmount.value = ((totalAmount.value * tax.value) / 100)

                        extraGuestCharge.value = 0
                    }


                    isExtraFormFieldsError.value = false


                    if(res.data.data.is_gst_allowed == 1){
                        gstText.value = "Inclusive"
                    }
                }
                else{
                    isExtraFormFieldsError.value = true
                }

                isSubmitFormLoading.value = false

                let additionalPrice =  constPropertyDetail.value.additional_charge.reduce((value, item, index) => {
                    let finalPrice = item.price * noOfNights.value
                    constPropertyDetail.value.additional_charge[index].final_price = finalPrice
                    return value += finalPrice
                }, 0)

                addOnsTotalAmount.value = additionalPrice
                addOnsDiscountTotalAmount.value = additionalPrice

                isInvoiceRequired.value = 0
                discountAmount.value = ''
                adOnsDiscountAmount.value = ''

                setTimeout(() => {
                    isSubmitFormLoading.value = false
                    isSearchLoading.value = false
                }, 400)

            }
        }).catch(error => {
            // toast(error.response.data.message, 'error').show()
            isSubmitFormLoading.value = false
        })
    }


    // For get slab base gst
    const getSlabBaseGst = (list) => {
        let slabAmount = totalTaxableAmount.value / noOfNights.value

        list.forEach((item, idx) => {
            if(slabAmount >= item.slabs_start && slabAmount < item.slabs_upto){
                tax.value = item.gst_percentage
                taxAmount.value = ((totalTaxableAmount.value * tax.value) / 100)
            }
        })
    }


    // For on watch get value
    watch(gstSlab, (newVal, oldVal) => {
        getSlabBaseGst(newVal)
    })


    // For on change discount amount
    const onChangeDiscountAmount = ({target}) => {
        if(target.value > price.value){
            totalAmount.value = price.value
        }
        else{
            totalAmount.value = price.value - discountAmount.value
        }

        getSlabBaseGst(gstSlab.value)
    }


    // For on change add ons discount amount
    const onChangeAdOnsDiscountAmount = ({target}) => {
        if(target.value > addOnsTotalAmount.value){
            addOnsDiscountTotalAmount.value = addOnsTotalAmount.value
        }
        else{
            addOnsDiscountTotalAmount.value = addOnsTotalAmount.value - adOnsDiscountAmount.value
        }

        getSlabBaseGst(gstSlab.value)
    }


    const totalTaxableAmount = computed(() => {
        let totalFinalTaxableAmount = totalAmount.value + addOnsDiscountTotalAmount.value
        return totalFinalTaxableAmount
    })


    // For get total payable amount
    const totalPayableAmount = computed(() => {
        let totalFinalAmount = totalTaxableAmount.value + taxAmount.value
        return totalFinalAmount
    })



    // For home radio input change
    const onHomeRadio = (e, id, idx, resetForm, minStay) => {
        isSearchFormLoading.value = true
        isFilterActive.value = false
        disabledDates.value = []

        resetSearchForm()


        axios.post('/api/property/unavaliabile/dates', {
            id: id
        }).then(res => {
            if(res.data.status){
                isSearchFormShow.value = true

                if(res.data.propertyUnavailableDates != null){
                    res.data.propertyUnavailableDates.forEach(element => {
                        disabledDates.value.push(new Date(element))
                    })
                }

                checkoutDisabledDates.value =  disabledDates.value;
                checkinDisabledDates.value  =  disabledDates.value;
                disableDatesArray.value =  disabledDates.value;

                setTimeout(() => {
                    isSearchFormLoading.value = false
                    isLoading.value = false
                }, 400)
            }
        }).catch(error => {
            toast(error.response.data.message, 'error').show()
            isLoading.value = false
        })
    }



     // For get guest detail on enter email or phone 
     const fetchGuestDetail = async (e, error, type) => {
        if(!error && type == 'email' || e.target.value.length == 10 && type == 'number'){
            axios.post('/api/guestlist', {
                email: guestDetail.value.email,
                mobile: guestDetail.value.mobile_no
            }).then(res => {
                if(res.data.status){
                    guestDetail.value = res.data.data[0]
                }
            }).catch(error => {
                //toast(error.response.data.message, 'error').show()
            })
        }
    }




    // For form on Submit
    const onSubmit = (v) => {
        isSubmitLoading.value = true

        v.locationId = vLocationId.value
        v.propertyId = vHomeId.value
        v.checkInDate = dayjs(checkInDate.value).format('YYYY-MM-DD')
        v.checkOutDate = dayjs(checkOutDate.value).format('YYYY-MM-DD')
        v.noOfNights = noOfNights.value
        v.tax = tax.value
        v.taxAmount = taxAmount.value
        v.netAmount = totalAmount.value
        v.netPayableAmount = totalPayableAmount.value
        v.discount_amount = discountAmount.value
        v.additional_charges = constPropertyDetail.value.additional_charge
        v.type = 'Property'
        v.no_children = no_children.value
        v.no_adult = no_adults.value
        v.per_night_price = constPropertyDetail.value.per_night_price
        v.initial_price = constPropertyDetail.value.initial_price
        v.dont_block = isBlock.value
        v.is_invoice = isInvoiceRequired.value,
        v.id = ''
        v.tot_additional_charge_amount = addOnsDiscountTotalAmount.value
        v.base_price = price.value
        v.extra_guest_charge = extraGuestCharge.value
        v.totalTaxableAmount = totalTaxableAmount.value
        v.booking_note = booking_note.value
        v.isEmailNotSent = isEmailNotSent.value

        axios.post('/api/property/booking', v).then(res => {
            if(res.data.status){
                setTimeout(() => {
                    toast(res.data.message, 'success').show()
                    isSubmitLoading.value = false
                    router.push({name: 'booking-list'})
                }, 400)
            }
        }).catch(error => {
            toast(error.response.data.message, 'error').show()
            isSubmitLoading.value = false
        })
    }

    onMounted(() => {
        getLocation()
    })
</script>
