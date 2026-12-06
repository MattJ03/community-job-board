<template>
<div class="calender-container"></div>
</template>
<script setup>
import { ref, reactive, computed, watch } from 'vue';

const today = new Date
const currentMonth = ref(today.getMonth());
const currentYear = ref(today.getFullYear());

function daysInMonth() {
    const days = [];
    const firstDay = new Date(currentYear.value, currentMonth.value, 1);
    const lastDay = new Date(currentYear.value, currentMonth.value + 1, 0);
    for(let i = 0; i < firstDay.getDay(); i++) days.push(null);
    for(let d = 1; d <= lastDay.getDay(); d++) {
        days.push(new Date(currentYear.value, currentMonth.value, d));
    }
}
function getNextMonth() {
    currentMonth.value++;
    if(currentMonth.value > 11) {
        currentMonth.value = 0;
        currentYear.value++;
    }
}

function getPrevMonth() {
    currentMonth.value--;
    if(currentMonth.value < 0) {
        currentMonth.value = 11;
        currentYear.value--;
    }

}
</script>
<style scoped>
.calender-container {
    display: flex;
    margin: 40px auto;
    width: 80%;
    border: 1px solid #0000ff;
}
</style>
