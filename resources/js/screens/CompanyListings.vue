<template>
    <NavBar></NavBar>
    <div class="container">
    <div class="top-container">
        <span class="all-jobs-text" @click="moveToHome()"> < All jobs</span>
        <div class="company-details-header">
            <div class="img-wrapper">
                <img :src="companyStore.currentCompany?.logo ? `/storage/${companyStore.currentCompany.logo}` : defaultLogo" class="company-img"/>
            </div>
            <div class="company-info">
            <h1 class="company-name"> {{ companyStore.currentCompany.name}}</h1>
                <div class="company-key-info">
                    <span>gweewg</span>
                    <span> hey</span>
                </div>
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
import defaultLogo from '../assets/dafaultLogo.png';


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
    flex-direction: column;
    background-color: #0F172A;
    height: 25%;
    width: 100%;
}
.all-jobs-text {
    border-bottom: 1px solid #ffffff;
    color: #ffffff;
    margin-top: 24px;
    width: fit-content;
    margin-left: 18px;
}
.all-jobs-text {
    cursor: pointer;
}
.company-details-header {
    display: flex;
    align-items: center;
    gap: 25px;
    flex-direction: row;
    margin-left: 18px;
    margin-top: 20px;
}
.img-wrapper {
    overflow: hidden;
    height: 120px;
    width: 120px;
    border-radius: 70px;
}
.company-img {
    object-fit: cover;
    width: 100%;
}
.company-name {
    color: #f7fafc;
}
.company-info {
    display: flex;
    flex-direction: column;
}
.company-key-info {
    display: flex;
    flex-direction: row;
}
</style>
