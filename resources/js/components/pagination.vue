<template>
    <nav class="pagination-nav" aria-label="Page navigation example">
        <ul class="pagination justify-content-end mb-0 fw-normal">
            <li
                v-for="(obj, index) in links"
                :key="index"
                :class="['page-item', {'active': obj?.active}, { 'disabled': !obj?.url }]">
                <a
                    class="page-link"
                    href="javascript:void(0)"
                    @click="callback(obj?.url)">

                    <template v-if="index != 0 && index != links.length - 1">
                        {{ obj?.label }}
                    </template>


                    <template v-else>
                        <i class="bi bi-chevron-left" v-if="index == 0"></i>
                        <i class="bi bi-chevron-right" v-if="!index == 0"></i>
                    </template>

                </a>
            </li>
        </ul>
    </nav>
</template>
<script setup>
    import { inject, ref, onMounted } from 'vue'
    import { useRouter, useRoute } from 'vue-router'

    const store = inject('store')
    const route = useRoute()
    const router = useRouter()

    const props = defineProps({
        links: Array
    })

    const emit = defineEmits(['pagination'])

    const callback = (v) => {
        emit('pagination', v.split('=')[1])
       // router.push({name: route.name, params: { page: v.split('=')[1] }})
    }

</script>
