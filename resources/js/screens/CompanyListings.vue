<template>
    <NavBar></NavBar>
    <div class="top-container">
    <div class="container">
        <span class="all-jobs-text" @click="moveToHome()"> < All jobs</span>
        <div class="company-details-header">
            <div class="img-wrapper">

            </div>
        </div>
    </div>
    </div>
</template>
<script setup>
import { ref, reactive, computed, onMounted } from 'vue';
import NavBar from "../components/NavBar.vue";
import router from "../router/index.js";
import { useRoute } from "vue-router";
import { useCompanyAuthStore } from "../stores/CompanyAuthStore.js";

const loading = ref(false);
const error = ref('');
const companyStore = useCompanyAuthStore();
const route = useRoute();
const moveToHome = async () => {
    loading.value = true;
    try {
        await router.push({
            name: 'home',
        });
    } catch (err) {
        error.value = error.response?.data?.message || 'failed too move back to home';
    } finally {
        loading.value = false;
    }
}

onMounted(async () => {
    await companyStore.getCompany(route.params.companyId);
})

</script>
<style scoped>
.container {
    display: flex;
    width: 100%;
}
.top-container {
    display: flex;
    background-color: #0F172A;
    height: 25%;
    width: 100%;
}
.all-jobs-text {
    border-bottom: 1px solid #ffffff;
    color: #ffffff;
    margin-top: 24px;
    margin-left: 12px;
}
.all-jobs-text {
    cursor: pointer;
}
.company-details-header {
    display: flex;
    flex-direction: row;
    margin-left: 12px;
    margin-top: 20px;
}
.img-wrapper {
    overflow: hidden;
    height: 60px;
    width: 60px;
}
</style>
