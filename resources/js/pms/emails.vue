<template>
    <div class="page-wrap property-add">
        <div class="page-title mb-4">
            <div class="row gy-3 align-items-center">
                <div class="col align-self-end">
                    <h1 class="h2 mb-0">Emails</h1>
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
                            <label>Vacation Manager Email</label>
                            <div class="form-group">
                                <div class="input-group">
                                    <Field
                                        type="text"
                                        name="vacation_manager_email"
                                        class="form-control"
                                        :class="{'border-danger': errors.vacation_manager_email}"
                                        v-model="vacation_manager_email"
                                    />

                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <label>Account Team Email</label>
                            <div class="form-group">
                                <div class="input-group">
                                    <Field
                                        type="text"
                                        name="account_user_email"
                                        class="form-control"
                                        :class="{'border-danger': errors.account_user_email}"
                                        v-model="account_user_email"
                                    />

                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-lg-4">
                            <label>Site Team Manager Email</label>
                            <div class="form-group">
                                <div class="input-group">
                                    <Field
                                        type="text"
                                        name="site_team_email"
                                        class="form-control"
                                        :class="{'border-danger': errors.site_team_email}"
                                        v-model="site_team_email"
                                    />

                                </div>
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

    const vWebsiteMarkup = ref()
    const isLoading = ref(false)
    const isSubmitLoading = ref(false)
    const site_team_email = ref('')
    const account_user_email = ref('')
    const vacation_manager_email = ref('')

    const getWebsiteMarkup = () => {
        isLoading.value = true

        axios.get('/api/setting').then(res => {
            if(res.data.status){
                site_team_email.value = res.data.data[0]?.site_team_email
                account_user_email.value = res.data.data[0]?.account_user_email
                vacation_manager_email.value = res.data.data[0]?.vacation_manager_email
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

        axios.post('/api/set-emails', {
            site_team_email: site_team_email.value,
            account_user_email: account_user_email.value,
            vacation_manager_email: vacation_manager_email.value
        }).then(res => {
            if(res.data.status){
                setTimeout(() => {
                    isSubmitLoading.value = false
                    toast(res.data.message, 'success').show()
                    getWebsiteMarkup()
                }, 400)
            }
        }).catch(error => {
            isSubmitLoading.value = false
        })
    }


    onMounted(() => {
        getWebsiteMarkup()
    })

</script>
