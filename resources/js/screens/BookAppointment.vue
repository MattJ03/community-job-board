<template>
<NavBar></NavBar>
    <h2 class="book-appointment-header">Book Appointment</h2>
<calander></calander>
</template>
<script setup>
import { ref, reactive, onMounted } from 'vue';
import Calander from "../components/Calander.vue";
import NavBar from "../components/NavBar.vue";
</script>
<style scoped>
.book-appointment-header {
    margin-left: 100px;
}
</style>
