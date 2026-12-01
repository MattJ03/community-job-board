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
                    <span class="company-industry-value"> {{ companyStore.currentCompany.industry }}</span>
                    <div class="company-info-field">
                        <img :src="employeesnum" class="employees-num-img" alt="employee number"/>
                        <span class="company-info-value"> {{ companyStore.currentCompany.number_of_employees }} employees</span>
                    </div>
                    <div class="company-info-field">
                        <img :src="briefcase" class="employees-num-img" alt="briefcase"/>
                        <span class="company-info-value"> {{ companyStore.currentCompany.listings?.length }} openings</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="search-filter-wrapper">
            <div class="search-wrapper">
                <img :src="searchImg" class="search-img" alt="magnifyglass"/>
            <input type="text" class="search-input" placeholder="search listings by company"}}/>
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
import employeesnum from '../assets/employeesnum.png';
import briefcase from '../assets/briefcase.png';
import searchImg from '../assets/searchImg.png';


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
    font-size: 40px;
}
.company-info {
    display: flex;
    flex-direction: column;
}
.company-key-info {
    display: flex;
    gap: 30px;
    flex-direction: row;
}
.company-industry-value {
    font-size: 16px;
    padding: 6px 10px;
    color: #f7fafc;
    border: 1px solid #f7fafc;
    border-radius: 18px;
}
.company-info-field {
    display: flex;
    align-items: center;
    flex-direction: row;
    gap: 6px;
}
.employees-num-img {
    height: 24px;
}
.company-info-value {
    font-size: 16px;
    color: #f7fafc;
}
.search-filter-wrapper {
    margin-left: 18px;
    margin-top: 32px;
    width: 50%;

}
.search-wrapper {
    position: relative;
    display: flex;
    align-items: center;

}
.search-img {
    position: absolute;
    padding-left: 12px;
    height: 16px;
    width: 16px;
}
.search-input {
    display: flex;
    width: 50%;
    height: 45px;
    font-size: 15px;
    border-top-left-radius: 30px;
    border-bottom-left-radius: 30px;
    padding-left: 34px;
}
</style>
