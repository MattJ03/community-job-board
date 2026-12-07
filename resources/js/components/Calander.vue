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
                 @click="selectDate(date)"
                 > {{ date ? date.getDate() : '' }} </div>
        </div>
</div>
    <div class="modal-overlay" v-if="showTimeSlotModal">
    <div class="slot-modal" v-if="showTimeSlotModal">
        <span class="modal-header">Available times</span>
        <span class="modal-subheader"> {{ selectedDate }}</span>
    </div>
    </div>
</template>
<script setup>
import { ref, reactive, computed, watch } from 'vue';

const loading = ref(false);
const error = ref(null);
const selectedDate = ref(null);
const showTimeSlotModal = ref(false);
const bookingTime = ref('');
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

const allPossibleSlots = computed(() => {
   if(!selectedDate.value) return [];
    const slots = [];

    for(let hour = 9; hour < 17; hour++) {
        for(let min = 0; min < 30; min += 30) {
            const hours = hour.toString().padStart(2, '0');
            const minutes = min.toString().padStart(2, '0');
            slots.push(`${hours}:${minutes}`);

        }
    }
    return slots;
});
watch(showTimeSlotModal, () => {
    console.log(showTimeSlotModal.value);
    console.log(selectedDate.value);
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
function selectDate(date) {
    selectedDate.value = date;
    showTimeSlotModal.value = !showTimeSlotModal.value;
}
</script>
<style scoped>
.calender-container {
    display: flex;
    flex-direction: column;
    margin: 20px auto;
    width: 75%;
    padding: 10px 20px;
    border-radius: 12px;
    background-color: #1A2540;
    border: 1px solid #0000ff;
}
.month-year {
    color: #f7fafc;
    font-size: 20px;
}
.weekdays {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    text-align: center;
    font-weight: bold;
    margin-bottom: 10px;
    color: #f7fafc;
}
.calender-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    margin-top: 6px;
    gap: 8px;
}
.day-cell {
    aspect-ratio: 4 / 4;
    min-height: 56px;
    background-color: #f7fafc;
    display: flex;
    justify-content: flex-start;
    align-items: flex-start;
    padding: 10px;
    font-size: 18px;
    border-radius: 6px;
    cursor: pointer;
    color: #000000;
    transition: background 0.2s;
}
.day-cell:hover {
    background-color: #334155;

}
.modal-overlay {
    top: 0;
    left: 0;
    position: fixed;
    background-color: rgba(0,0,0,0.6);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    width: 100vw;
    overflow: hidden;
    z-index: 65;
}
.slot-modal {
    display: flex;
    flex-direction: column;
    width: 45%;
    background-color: #0F172A;
    border-radius: 10px;
    color: #f7fafc;
    height: 500px;
}
.modal-header {
    margin-left: 12px;
    margin-top: 22px;
    font-size: 24px;
}
</style>
