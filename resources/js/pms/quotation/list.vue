<template>

    <div class="page-wrap property-add">
        <div class="page-title mb-4">
            <div class="row gy-3">
                <div class="col align-self-end">
                    <h1 class="h2 mb-0">Quotation List</h1>
                </div>
                <div class="col-auto">
                    <router-link :to="{name: 'quotation-form'}" class="btn rounded-pill btn-secondary-light" v-if="role == 'Admin' || role == 'Reservations' || role == 'Finance' ">
                        <i class="bi bi-plus-lg fs-6 lh-1 me-2"></i>
                        New Quotation
                    </router-link>
                </div>
                <div class="col-12">
                    <div class="search-filter">

                    </div>
                </div>
            </div>
        </div>
        <section class="section">
            <div class="d-flex justify-content-center py-5" v-if="isLoading">
                <div class="spinner-border" role="status"></div>
            </div>
            <template v-else>
                <div class="outer-wrapper" v-if="list.length">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table class="table table-list mb-0 mw-lg">
                                <thead>
                                    <tr>

                                        <th class="border-end-0">Reference Details</th>
                                        <th>Created by</th>
                                        <th>Arrival - Departure</th>
                                        <th>No. of nights</th>
                                        <th>Guests</th>
                                        <th>Validity</th>
                                        <th>Url</th>
                                        <th>Email sent</th>
                                        <th>Booking status</th>
                                        <th width="125">Action</th>
                                    </tr>
                                </thead>
                                <tbody v-for="(obj, index) in list" :key="index">
                                    <tr>
                                        <td class="border-end-0">
                                            <h6 >{{ obj.first_name }} {{ obj.last_name }}</h6>
                                            <small>{{ obj.mobile_number }} | {{ obj.email }}</small>
                                        </td>
                                        <td>Admin
                                            <br>
                                            {{ obj.quotation_date }}
                                        </td>
                                        <td>{{ obj.checkin_date }} - {{ obj.checkout_date }}</td>
                                        <td>{{ obj.no_of_nights }}</td>
                                        <td>{{ obj.no_adults + obj.no_children }}</td>
                                        <td>{{ obj.validity }} Hours
                                            <br>
                                            <span class="text-danger" v-if="obj.is_link_expired">Expired</span>
                                        </td>
                                        <td>
                                            <div class="position-relative">
                                                <button
                                                    @click="copyText(obj, index)"
                                                    data-bs-toggle="tooltip"
                                                    class="btn btn-sm btn-light">
                                                    <i class="bi bi-copy me-1"></i> Copy
                                                </button>

                                                <Tooltip
                                                    custom-class="info-tooltip"
                                                    custom-message="Copied!"
                                                    custom-trigger="click manual"
                                                    custom-hide-time="600"
                                                />
                                            </div>
                                        </td>
                                        <td v-if="obj.is_email_sent == 0">No</td>
                                        <td v-else>Yes</td>
                                        <td>{{ obj.booking_status }}</td>
                                        <td>
                                            <ul class="action-btn-group mb-0 mw-0">
                                                <!-- <li>
                                                    <button @click="viewItem(obj.id)" class="btn p-1 fs-5 text-black">
                                                        <i class="icon-bi bi-eye"></i>
                                                    </button>
                                                </li> -->
                                                <li v-if="!obj.is_link_expired && obj.booking_status =='Not Booked'">
                                                    <router-link :to="{name: 'quotation-form', params: { id: obj.id }}" class="btn ps-0 p-1 fs-5 text-black">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </router-link>
                                                </li>
                                                <li>
                                                    <button @click="deleteItem(obj.id)" class="btn p-1 fs-5 text-black">
                                                        <i class="icon-bi bi-trash"></i>
                                                    </button>
                                                </li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="table-footer pt-3">
                        <div class="row align-items-center">
                            <div class="col" v-if="dataRow.last_page > 1">
                                <Pagination
                                    :links="dataRow.links"
                                    @pagination="getLocationList"
                                />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="message text-center" v-else>
                    <h6 class="fw-bold">No Record Found</h6>
                </div>
            </template>
        </section>
    </div>
</template>

<script setup>
    import Pagination from '@components/pagination.vue'
    import Tooltip from '@components/tooltip.vue'
    import axios from 'axios'
    import { ref, onMounted, inject, nextTick } from 'vue'
    import dayjs from 'dayjs'
    import { toast } from '@utils/toast'
    import { dialog } from '@utils/modal'


    const store = inject('store')
    const role = store.getters.user?.role
    const userId = store.getters.user?.id
    const list = ref([])
    const isLoading = ref(false)
    const checkInDate = ref()
    const checkOutDate = ref()
    const searchPropertyId = ref()
    const dataRow = ref([])


    const copyText = (obj, idx)=>{
        const textToCopy = obj.url

        if (navigator.clipboard) {
            navigator.clipboard.writeText(textToCopy).then(
                () => {
                    obj.showTooltip = true
                    setTimeout(() =>  obj.showTooltip = false, 2000)
                },
                (err) => {
                    console.error('Failed to copy text: ', err)
                }
            )
        }
        else{
            // Fallback for older browsers
            const textArea = document.createElement('textarea')
            textArea.value = textToCopy
            document.body.appendChild(textArea)
            textArea.select();
            try {
                document.execCommand('copy')
                obj.showTooltip = true
                setTimeout(() => obj.showTooltip = false, 2000)
            }
            catch (err) {
                console.error('Failed to copy text: ', err)
            }
            document.body.removeChild(textArea)
        }
    }


    // For get quotation list
    const getBookingList = (pageNumber) => {
        isLoading.value = true
        axios.get('/api/quotation/list', {
            params: {
                page: pageNumber,
                property_id: searchPropertyId.value,
                checkin_date: checkInDate.value ? dayjs(checkInDate.value).format('YYYY-MM-DD') : checkInDate.value,
                checkout_date: checkOutDate.value ? dayjs(checkOutDate.value).format('YYYY-MM-DD') : checkOutDate.value,
                role: role.value,
                userId: userId.value,
            }
        }).then(res => {
            if(res.data.status){
                list.value = res.data.data
                //propertyList.value = res.data.propertyList
                setTimeout(() => {
                    isLoading.value = false
                }, 400)
            }
        }).catch(error => {
            isLoading.value = false
        })
    }


    const viewItem = (obj) => {

    }


    // For delete quotation item
    const deleteItem = (v)=> {
        dialog('Are you sure you want to delete?', confirm).show()

        function confirm(){
            axios.delete(`/api/quotation/delete/${v}`).then(res => {
                if(res.data.status){
                    toast(res.data.message, 'success').show()

                    nextTick(() => {
                        getBookingList()
                    })
                }
            }).catch(error => {
                console.log(error)
            })
        }
    }


    onMounted(() => {
        getBookingList()
    })

</script>

<style scoped>
    .toggleTbl th, .toggleTbl td{
        background: #F1F2E3 !important;
    }
    table{
        font-size: 12px !important;
    }
    .absToolTip{
        position:absolute; top:0px; left:60px; border-radius:4px; padding:4px 8px; background:#000; color:#ffffff; font-size:10px;
    }
</style>

