<template>
<div class="calender-container">
    <div class="calender-grid">
       <div class="weekdays">
           <div v-for="day in weekdays"> {{ day }}</div>
       </div>
    </div>

</div>
</template>
<script setup>
import { ref, reactive, computed, watch } from 'vue';

const today = new Date
const currentMonth = ref(today.getMonth());
const currentYear = ref(today.getFullYear());
const weekdays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thur', 'Fri', 'Sat'];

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
    border-radius: 12px;
    border: 1px solid #0000ff;
}
.weekdays {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    text-align: center;
    font-weight: bold;
    margin-bottom: 10px;
    color: #000000;
}
</style>
