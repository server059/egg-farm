import { createApp } from 'vue'
import ProductionInput from './spa/ProductionInput.vue'

const app = createApp({})
app.component('production-input', ProductionInput)
app.mount('#app-vue')
