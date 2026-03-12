<template>
    <div class="page-wrap property-add">
        <div class="page-title mb-4">
            <div class="row gy-3 align-items-center">
                <div class="col align-self-end">
                    <h1 class="h2 mb-0">Booking Hold Hours</h1>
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
                        <div class="col-12 col-lg-4">
                            <label>Hours</label>
                            <div class="form-group">
                                <Field
                                    type="number"
                                    name="hold_hours"
                                    class="form-control"
                                    :class="{'border-danger': errors.hold_hours}"
                                    v-model="vHoldHours"
                                />
                            </div>
                        </div>
                    </div>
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
    import axios from 'axios'
    import { ref, onMounted } from 'vue'
    import { Form, Field } from 'vee-validate'
    import { toast } from '@utils/toast'

    const vHoldHours = ref()
    const isLoading = ref(false)
    const isSubmitLoading = ref(false)


    const getHoldHours = () => {
        isLoading.value = true

        axios.get('/api/setting').then(res => {
            if(res.data.status){
                vHoldHours.value = res.data.data[0]?.blocking_hour

                setTimeout(() => {
                    isLoading.value = false
                }, 400)
            }
        }).catch(error => {
            console.log(error)
        })
    }


    const onSubmit = (v) => {
        isSubmitLoading.value = true

        axios.post('/api/update-booking-blocking-hour', {
            blocking_hour: vHoldHours.value
        }).then(res => {
            if(res.data.status){
                setTimeout(() => {
                    isSubmitLoading.value = false
                    toast(res.data.message, 'success').show()
                    getHoldHours()
                }, 400)
            }
        }).catch(error => {
            isSubmitLoading.value = false
        })
    }


    onMounted(() => {
        getHoldHours()
    })

</script>
