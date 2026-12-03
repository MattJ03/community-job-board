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
            <input type="text" class="search-input" v-model="filters.search" placeholder="search..."/>
                <img :src="x" class="x-img" @click="clearFilters()" alt="x"/>
            </div>
            <div class="filter-wrapper">
                <img :src="location" class="location-img" alt="pinpoint"/>
                <select class="location-dropdown" v-model="filters.location">
                    <option v-for="county in counties"> {{ county }}</option>
                </select>
            </div>
            <button class="search-btn" @click="applyFilters()">Search</button>
            <button class="clear-filters" @click="clearFilters()">Clear</button>
            </div>
    </div>
        <div class="listing-row">
            <ListingCard
                v-for="listing in listingsStore.companyListings"
                :listing="listing"
                id="listing.id"
                />
            <h1 class="no-listings-text" v-if="listingsStore.companyListings <= 1">No listings for {{ companyStore.currentCompany.name }} for these filters. </h1>
        </div>
    </div>
</template>
<script setup>
import { ref, reactive, computed, onMounted } from 'vue';
import NavBar from "../components/NavBar.vue";
import ListingCard from "../components/ListingCard.vue";
import router from "../router/index.js";
import { useRoute } from "vue-router";
import { useCompanyAuthStore } from "../stores/CompanyAuthStore.js";
import { useListingStore } from "../stores/ListingStore.js";
import defaultLogo from '../assets/dafaultLogo.png';
import employeesnum from '../assets/employeesnum.png';
import briefcase from '../assets/briefcase.png';
import searchImg from '../assets/searchImg.png';
import location from '../assets/location.png';
import x from '../assets/x.png';

const loading = ref(false);
const error = ref('');
const companyStore = useCompanyAuthStore();
const listingsStore = useListingStore();
const route = useRoute();
let page = ref(1);
const counties = ['Fermanagh', 'Antrim', 'Tyrone', 'Londonderry', 'Armagh', 'Down'];

const filters = reactive({
    location: '',
    search: '',
});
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
    await listingsStore.getCompanyListings(route.params.companyId);

});

const applyFilters = async () => {
    try{
    await listingsStore.getCompanyListings(route.params.companyId, {
        location: filters.location || null,
        search: filters.search || null,
    });
        } catch(err) {
        error.value = error.response?.data?.message || 'failed to get filtered listings';
    }
    finally {
        loading.value = false;
    }
}

const clearFilters = async () => {
    filters.location = null;
    filters.search = null;
    await listingsStore.getCompanyListings(route.params.companyId);
}

const getMoreListings = async () => {

    if(loading.value) return;
    loading.value = true;
    try {
        await listingsStore.getAllListings({
            location: filters.location || null,
            search: filters.search || null,
            page: page.value,
        });
        page.value++;
    } catch(err) {
        error.value = err.response?.data?.message || 'failed to get more listings';
    }
    finally {
        loading.value = false;
    }
}


window.onscroll = () => {
    if(window.innerHeight + window.scrollY >= document.body.offsetHeight) {
        getMoreListings();
    }
}
</script>
<style scoped>
.container {
    display: flex;
    flex-direction: column;
    width: 100%;
}
.top-container {
    display: flex;
    flex-direction: column;
    background-color: #0F172A;
    height: 25%;
    width: 100%;
    padding-bottom: 20px;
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
    display: flex;
    flex-direction: row;
    margin-left: 18px;
    margin-top: 32px;
    width: 100%;

}
.search-wrapper {
    position: relative;
    display: flex;
    width: 15%;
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
    width: 100%;
    height: 45px;
    font-size: 15px;
    border: 1px solid #f7fafc;
    border-right: 1px solid #0F172A;
    border-top-left-radius: 30px;
    border-bottom-left-radius: 30px;
    padding-left: 34px;
    text-overflow: ellipsis;
    white-space: nowrap;

}
.filter-wrapper {
    position: relative;
    display: flex;
    align-items: center;
    width: 15%;
    flex-direction: row;
}
.location-img {
    position: absolute;
    left: 6px;
    height: 16px;
    width: 16px;
    padding-left: 6px;
    z-index: 2;
}
.location-dropdown {
    display: flex;
    align-items: center;
    height: 45px;
    padding-left: 34px;
    font-size: 14px;
    background-color: #f7fafc;
    border: none;
    z-index: 1;
    border-radius: 0px 30px 30px 0px;
    width: 100%;
    cursor: pointer;
}
.search-btn {
    height: 45px;
    margin-left: 12px;
    color: #f7fafc;
    font-size: 16px;
    border-radius: 30px;
    border: 1px solid #0000ff;
    background-color: #0000ff;
    padding: 8px 12px;

}
.search-btn:hover {
    background-color: #0000B3;
    cursor: pointer;
}
.clear-filters {
    height: 45px;
    margin-left: 12px;
    color: #f7fafc;
    font-size: 16px;
    border-radius: 30px;
    border: 1px solid #ff0038;
    background-color: #ff0038;
    padding: 8px 12px;
}
.clear-filters:hover {
    cursor: pointer;
    background-color: #B00020;
}
.listing-row {
    display: grid;
    width: 99%;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap: 50px;
    margin-top: 30px;
    padding-left: 12px;
    padding-right: 12px;
}
.no-listings-text {

}
.x-img {
    display: none;
}
@media(max-width: 900px) {
    .all-jobs-text {
        margin-left: 8px;
    }
    .company-details-header {
        gap: 6px;
        width: 96%;
        margin-left: 8px;
    }
    .img-wrapper {
        height: 60px;
        width: 70px;
        border-radius: 30px;
    }
    .company-img {
        height: 100%;
        width: 100%;
    }
    .company-key-info {
        gap: 4px;

    }
    .company-name {
        font-size: 26px;
    }
    .company-industry-value {
        font-size: 15px;
        padding: 4px 8px;

    }
    .company-info-value {
        font-size: 15px;
    }
    .employees-num-img {
        height: 18px;
    }
    .search-filter-wrapper {
        margin-left: 8px;
        width: 96%;
    }
    .search-wrapper {
        width: 40%;
    }
    .listing-row {
        gap: 16px;
        width: 96%;
        padding-left: 6px;
        padding-right: 6px;
    }
    .clear-filters {
        display: none;
    }
    .filter-wrapper {
        width: 40%;
    }
    .x-img {
        display: flex;
        position: absolute;
        height: 15px;
        right: 5px;
    }
    .x-img:hover {
        cursor: pointer;
    }
}

</style>
