<template>
    <section class="section">
           <div class="d-flex justify-content-center py-5" v-if="isLoading">
               <div class="spinner-border" role="status"></div>
           </div>

           <template v-else>
               <div class="outer-wrapper">

                <ul class="list-tab list-group mb-4">
                    <li class="list-group-item" v-for="(option, index) in typeOptionList" :key="index">
                    <button
                    :class="{ active: activeTab === option }"
                    @click="changeTab(option)">
                    {{ option }}
                    </button>
                    </li>
                </ul>
                   <Form @submit="onSubmit" v-slot="{errors}" :initial-values="formInitialValues">
                       <div class="table-wrap">
                           <FieldArray name="addMultiItem" v-slot="{ fields, push, remove }">
                               <div class="table-responsive">
                                   <table class="table table-list mb-0 mw-lg">
                                       <thead>
                                           <tr>
                                               <th class="fw-semibold" width="30%">Icon</th>
                                               <th class="fw-semibold" width="30%">Title</th>
                                               <th class="fw-semibold" width="30%">Sub Title</th>
                                               <!-- <th class="fw-semibold" width="10%">Display on Website</th> -->
                                               <th style="width:90px;" class="text-secondary text-center fw-semibold">Action</th>
                                           </tr>
                                       </thead>
                                       <tbody>
                                           <tr v-for="(obj, index) in fields" :key="index">
                                                <td>
                                                   <div class="form-group mb-0">
                                                       <Field
                                                            class="form-control "
                                                            as="select"
                                                            :name="`icon_id_${index}`"  
                                                            v-model="obj.value.icon_id" 
                                                            >
                                                        <option value="" selected disabled>Icon</option>
                                                        <option v-for="(icons, idc) in iconListData" :key="idc" :value="icons.id">
                                                            {{ icons.icons_name }}
                                                        </option>
                                                       </Field>
                                                   </div>
                                                </td>
                                               <td>
                                                   <div class="form-group mb-0">
                                                       <Field
                                                           :name="`title${index}`"
                                                           type="text"
                                                           class="form-control"
                                                           :class="{'border-danger': errors[`title${index}`]}"
                                                           v-model="obj.value.title"
                                                           
                                                       />
                                                   </div>

                                               </td>
                                               <td>
                                                   <div class="form-group mb-0">
                                                       <Field
                                                           :name="`sub_title${index}`"
                                                           type="text"
                                                           class="form-control"
                                                           :class="{'border-danger': errors[`sub_title${index}`]}"
                                                           v-model="obj.value.sub_title"
                                                           
                                                       />
                                                   </div>
                                               </td>
                                               
                                               <!-- <td>
                                                   <div class="form-group mb-0">
                                                       <div class="form-check form-switch">
                                                           <Field
                                                               :name="`display-on-website-${index}`"
                                                               type="checkbox"
                                                               class="form-check-input"
                                                               v-model="obj.value.display_on_website"
                                                               :value="1"
                                                               :unchecked-value="0"
                                                           />
                                                       </div>
                                                   </div>
                                               </td> -->
                                               <td>
                                                   <ul class="action-btn-group justify-content-center mb-0 mw-0">
                                                       <li>
                                                           <button
                                                               v-if="obj.value.id"
                                                               type="button"
                                                               @click="deleteItem(obj.value.id)"
                                                               class="btn p-1 fs-5 text-black">
                                                               <i class="icon-bi bi-trash"></i>
                                                           </button>

                                                           <button
                                                               v-else
                                                               type="button"
                                                               @click="remove(index)"
                                                               class="btn p-1 fs-5 text-black">
                                                               <i class="icon-bi bi-trash"></i>
                                                           </button>
                                                       </li>
                                                   </ul>
                                               </td>
                                           </tr>
                                       </tbody>
                                   </table>
                               </div>

                               <div class="table-footer pt-3">
                                   <div class="row align-items-center">
                                       <div class="col-auto">
                                           <button
                                               type="button"
                                               class="btn btn-save btn-secondary"
                                               @click="push({
                                                   title: '',
                                                   sub_title: '',
                                                   type_option: '',
                                                   id: '',
                                                   display_on_website: 0

                                               })"
                                               :disabled="!perviousArrayItem(fields).title || !perviousArrayItem(fields).title">
                                               <i class="bi bi-plus-lg me-2"></i>Add More
                                           </button>
                                       </div>
                                   </div>
                               </div>
                           </FieldArray>
                       </div>

                       <div class="table-footer pt-4">
                           <div class="row align-items-center">
                               <div class="col-12">
                                   <button class="btn btn-save btn-primary">
                                       <div v-if="isSubmitLoading" class="spinner-border spinner-border-sm" role="status"></div>
                                       <span v-else>SUBMIT</span>
                                   </button>
                               </div>
                           </div>
                       </div>

                   </Form>
               </div>
           </template>
       </section>
</template>
<script setup>
   import { Form, Field, FieldArray } from 'vee-validate'
   import { useRoute } from 'vue-router'
   import { ref, reactive, onMounted, toRef, provide, watch } from 'vue'
   import { toast } from '@utils/toast'
   import { dialog } from '@utils/modal'


   

   const route = useRoute()

   const isLoading = ref(false)
   const isSubmitLoading = ref(false)

   const emit = defineEmits(['emitCurrentTab', 'emitInfoCurrentTab'])
   const props = defineProps({
       data: Object,
       infotype: String,
   })
   

   const homeEdit = toRef(props, 'data')
   const informationtype = toRef(props, 'infotype')
   const typeOptionList = ref(['House Rules', 'Safety & Property', 'Cancellation Policy']);
   const iconListData = ref({})
   const type_option = ref([]);
   // For initial value of addMultiItem
   const formInitialValues = reactive({
       addMultiItem: [
           {
               title: '',
               sub_title: '',
               type_option: '',
               id: '',
               display_on_website: 0
           }
       ]
   })

const activeTab = ref(informationtype.value || typeOptionList.value[0]);
watch(activeTab, (newVal) => {
    emit('emitInfoCurrentTab', newVal);
});
// Method to change the tab
const changeTab = (tab) => {
    activeTab.value = tab;
};

   // For get additional charges
   if(homeEdit.value.important_information?.length && route.params.id){

   
       formInitialValues.addMultiItem = homeEdit.value.important_information
   }

   // For get pervious array item
   const perviousArrayItem = (value) => {
       let perviousItem = value[value.length - 1]
       return perviousItem.value
   }


   // For Delete item
   const deleteItem = (id, remove) => {
       dialog('Are you sure you want to remove?', confirm).show()

       function confirm(){
           axios.delete(`/api/delete-important-information/${id}`).then(res => {
               if(res.data.status){
                   toast(res.data.message, 'success').show()

                   setTimeout(() => {
                       emit('emitCurrentTab', 'Important Information')
                   }, 400)
               }
           }).catch(error => {
               toast(error.response.data.message, 'error').show()
           })
       }
   }


   // For form on submit
   const onSubmit = (v) => {
  
       isSubmitLoading.value = true

       axios.post('/api/save-important-information', {
        important_information: v.addMultiItem,
           home_id: route.params.id,
           type: activeTab.value
       }).then(res => {
           if(res.data.status){
               toast(res.data.message, 'success').show()

               setTimeout(() => {
                   isSubmitLoading.value = false
                   emit('emitCurrentTab', 'Important Information')
               }, 400)
           }
       }).catch(error => {
           toast(error.response.data.message, 'error').show()
           isSubmitLoading.value = false
       })
   }



    // For location edit 
    const iconList = () => {
        if(route.params.id){
            isLoading.value = true

            axios.get(`/api/icons-list/`).then(res => {
                if(res.data.status){
                    iconListData.value = res.data.data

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
    onMounted(() => {
        iconList()
    })
</script>
