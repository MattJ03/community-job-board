<template>
<div class="calender-container">

        <div class="month-nav">
            <span class="month-year"> {{ monthName }} - {{ currentYear}}</span>
        </div>
       <div class="weekdays">
           <div v-for="day in weekdays"> {{ day }}</div>
       </div>
        <div class="calender-grid">
            <div v-for="(date, index) in daysInMonth"
                 :key="index"
                 class="day-cell"
                 > {{ date ? date.getDate() : '' }} </div>
        </div>
</div>
</template>
<script setup>
import { ref, reactive, computed, watch } from 'vue';

const today = new Date
const currentMonth = ref(today.getMonth());
const currentYear = ref(today.getFullYear());
const weekdays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thur', 'Fri', 'Sat'];

const daysInMonth = computed(() => {
    const days = [];
    const firstDay = new Date(currentYear.value, currentMonth.value, 1);
    const lastDay = new Date(currentYear.value, currentMonth.value + 1, 0);

    for (let i = 0; i < firstDay.getDay(); i++) days.push(null);
    for (let d = 1; d <= lastDay.getDate(); d++) {
        days.push(new Date(currentYear.value, currentMonth.value, d));
    }

    return days;
});

const monthName = computed(() => {
   return new Date(currentYear.value, currentMonth.value).toLocaleString('default', { month: 'long'})
});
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
    flex-direction: column;
    margin: 40px auto;
    width: 80%;
    padding: 10px 20px;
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
.calender-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 5px;
}
.day-cell {
    aspect-ratio: 1 / 1;
    background-color: #f0f0f0;
    display: flex;
    justify-content: flex-start;
    align-items: flex-start;
    padding: 10px;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.2s;

}
</style>
