<template>
    <NavBar></NavBar>
    <div class="container">
        <span class="all-jobs-text" @click="moveToHome()"> < All jobs</span>

    </div>
</template>
<script setup>
import { ref, reactive, computed, onMounted } from 'vue';
import NavBar from "../components/NavBar.vue";
import router from "../router/index.js";

const loading = ref(false);
const error = ref('');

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

</script>
<style scoped>
.container {
    display: flex;
    width: 100%;
}
.all-jobs-text {
    border-bottom: 1px solid #000000;
    margin-top: 24px;
    margin-left: 12px;
}
.all-jobs-text {
    cursor: pointer;
}
</style>
