<template>
<NavBar></NavBar>
    <div class="heading-info">
    <h2 class="book-appointment-header">Book Appointment</h2>
        <span class="sub-heading-appointment">Appointments last 1 hour, please cancel if you can no longer make your appointment</span>
    </div>
<calander></calander>
</template>
<script setup>
import { ref, reactive, onMounted } from 'vue';
import Calander from "../components/Calander.vue";
import NavBar from "../components/NavBar.vue";
</script>
<style scoped>
.heading-info {
    gap: 2px;
    margin-left: 70px;
}
.book-appointment-header {
    margin-bottom: 0;
}
.sub-heading-appointment {
    color: #A9B4C7;
}
</style>
