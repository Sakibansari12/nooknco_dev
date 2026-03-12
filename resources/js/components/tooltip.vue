<template>
    <div hidden>{{ infoTooltip }}</div>
</template>
<script setup>
    import { onMounted, computed, watch, ref } from 'vue'
    import * as bootstrap from 'bootstrap'
    import $ from 'jquery'

    const tooltipTriggerList = ref()
    const tooltipList = ref()

    const props = defineProps({
        error: String,
        message: String,
        customClass: String,
        customHoverMessage: String,
        customMessage: String,
        customTrigger: String,
        customHideTime: String
    })


    const infoTooltip = computed(() => {
        if(tooltipTriggerList.value && props.customMessage){
            [...tooltipTriggerList.value].forEach(item => {
                const tooltip = new bootstrap.Tooltip(item, {
                    customClass: props.customClass,
                    title: props.customHoverMessage ? props.customHoverMessage : props.customMessage,
                    trigger: props.customTrigger,
                })

                item.addEventListener('click', () => {
                    if(props.customHoverMessage){
                        tooltip.setContent({ '.tooltip-inner': props.customMessage })

                        setTimeout(() => {
                            tooltip.setContent({ '.tooltip-inner':  props.customHoverMessage })
                            tooltip.hide()
                        }, props.customHideTime)
                    }
                })

                item.addEventListener('show.bs.tooltip', () => {
                    if(!props.customHoverMessage){
                        setTimeout(() => {
                            tooltip.hide()
                        }, props.customHideTime)
                    }
                }) 
            })

            return props.customMessage
        }
    })


    watch(props, (newVal, oldVal) => {
        tooltipList.value = [...tooltipTriggerList.value].filter(item => {
            if($(item).is(':focus')){
                if(newVal.error){
                    //let error = newVal.error.split(/(\d+)/)[1] ? newVal.message : newVal.error
                    let error = !isNaN(parseInt(newVal.error.charAt(newVal.error.length - 1))) ? newVal.message : newVal.error
                    const tooltip = new bootstrap.Tooltip(item, {
                        customClass: 'error-tooltip',
                        title: error,
                        trigger: 'focus manual'
                    })

                    tooltip.show()

                    item.addEventListener('show.bs.tooltip', () => {
                        tooltip.hide()
                    }) 
                }
                else{
                    const tooltip = bootstrap.Tooltip.getInstance(item)
                    tooltip?.dispose()
                }
            }
        })
    })

    onMounted(() => {
        tooltipTriggerList.value = document.querySelectorAll('[data-bs-toggle="tooltip"]') 
    })

</script>