<template>
<div class="calender-container">

        <div class="month-nav">
            <button class="prev-month-btn" @click="getPrevMonth()">Prev</button>
            <span class="month-year"> {{ monthName }} - {{ currentYear}}</span>
            <button class="next-month-btn" @click="getNextMonth()">Next</button>
        </div>
       <div class="weekdays">
           <div v-for="day in weekdays"> {{ day }}</div>
       </div>
        <div class="calender-grid">
            <div v-for="(date, index) in daysInMonth"
                 :key="index"
                 class="day-cell"
                 @click="selectDate(date)"
                 :class="{ disabled: isBeforeToday(date) }"
                 > {{ date ? date.getDate() : '' }} </div>
        </div>
</div>
    <div class="modal-overlay" v-if="showTimeSlotModal" @click.self="closeTimeSLotModal()">
    <div class="slot-modal" v-if="showTimeSlotModal">
        <div class="modal-headers">
        <span class="modal-header">Available times</span>
        <span class="modal-subheader"> {{ useFormattedDate().formatDate(selectedDate) }}</span>
        </div>
        <div class="available-slots">
            <div v-for="slot in allPossibleSlots"
                 :key="slot"
                 @click="selectTime(slot)"
            class="time-slot"
            :class="{ active: bookingTime === slot,  disabled: isBeforeCurrentTime(slot) }"
            >
                {{ slot }}
            </div>
        </div>
        <div class="details-of-meeting">
            <div class="field">
                <span class="meeting-details-question">Purpose of meeting</span>
            <input type="text" class="purpose-text" v-model="purpose" maxlength="150"/>
            </div>
            <div class="field">
                <span class="meeting-details-question">Any information we should know before the appointment?</span>
                <textarea class="meeting-notes" v-model="notes"></textarea>
            </div>
            <div class="btn-wrapper">
            <button class="submit-btn" @click="confirmBooking()">Submit</button>
            </div>
        </div>
    </div>
    </div>
</template>
<script setup>
import { ref, reactive, computed, watch } from 'vue';
import { useFormattedDate } from "../composobles/useFormattedDate.js";
import { useAuthStore } from "../stores/AuthStore.js";
import {storeToRefs} from "pinia";
import { useAppointmentStore } from "../stores/AppointmentStore.js";


const loading = ref(false);
const error = ref(null);
const authStore = useAuthStore();
const appointmentStore = useAppointmentStore();
const selectedDate = ref(null);
const showTimeSlotModal = ref(false);
const bookingTime = ref('');
const today = new Date;
const currentMonth = ref(today.getMonth());
const currentYear = ref(today.getFullYear());
const weekdays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thur', 'Fri', 'Sat'];
const { user } = storeToRefs(authStore);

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

function isBeforeToday(dateDay) {
    const target = new Date(dateDay);
    target.setHours(0, 0, 0, 0);

    const today = new Date();
    today.setHours(0, 0, 0, 0);

    return target < today;
}

function isBeforeCurrentTime(selectedTime) {
    if (!selectedDate.value) return false;

    const [hours, minutes] = selectedTime.split(':').map(Number);

    const slotDate = new Date(selectedDate.value);
    slotDate.setHours(hours, minutes, 0, 0);

    return slotDate < new Date();
}

const purpose = ref('');
const notes = ref('');

const allPossibleSlots = computed(() => {
   if(!selectedDate.value) return [];
    const slots = [];

    for(let hour = 9; hour < 19; hour++) {
        for(let min = 0; min < 60; min += 30) {
            const hours = hour.toString().padStart(2, '0');
            const minutes = min.toString().padStart(2, '0');
            slots.push(`${hours}:${minutes}`);

        }
    }
    return slots;
});
watch(showTimeSlotModal, () => {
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
function selectDate(day) {

    if(isBeforeToday(day)) {
        return;
    }
    selectedDate.value = day;
    showTimeSlotModal.value = !showTimeSlotModal.value;
}

function selectTime(time){
    if(isBeforeCurrentTime(time)) {
        return;
    }
    bookingTime.value = time;
}
setTimeout(() => {
    console.log(selectedDate.value);
}, 10000);

async function confirmBooking() {
    if(!bookingTime.value) {
        alert('select a booking tine');
    }
    const [h, m] = bookingTime.value.split(':').map(Number);

    const year = selectedDate.value.getFullYear();
    const month = selectedDate.value.getMonth();
    const day = selectedDate.value.getDate();


    const startsAt = new Date(Date.UTC(year, month, day, h, m, 0));
    const endsAt = new Date(Date.UTC(year, month, day, h, m + 60, 0));

    const payload = {
        purpose: purpose.value,
        starts_at: startsAt.toISOString(),
        ends_at: endsAt.toISOString(),
        notes: notes.value,
    };
    await appointmentStore.storeBooking(payload);
  closeTimeSLotModal();
}

function closeTimeSLotModal() {
    showTimeSlotModal.value = false;
    selectedDate.value = null;
    bookingTime.value = null;
    purpose.value = null;
    notes.value = null;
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
    padding-bottom: 30px;
}
.month-nav {
    display: flex;
    flex-direction: row;
    padding-top: 12px;
    gap: 10px;
}
.prev-month-btn {
    background-color: #0000ff;
    color: #f7fafc;
    font-size: 15px;
    padding: 8px 18px;
    border: 1px solid #0000B3;
    border-radius: 8px;
}
.prev-month-btn:hover {
    cursor: pointer;
    background-color: #0000B3;
}
.next-month-btn {
    background-color: #0000ff;
    color: #f7fafc;
    font-size: 15px;
    padding: 8px 18px;
    border: 1px solid #0000B3;
    border-radius: 8px;
}
.next-month-btn:hover {
    background-color: #0000B3;
    cursor: pointer;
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
    margin-top: 20px;
    color: #f7fafc;
}
.calender-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    margin-top: 6px;
    gap: 8px;
}
.day-cell {
    aspect-ratio: 3 / 3;
    min-height: 55px;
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
.day-cell.disabled {
    background-color: #65676b;
    cursor: not-allowed;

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
    height: auto;
    width: 40%;
    background-color: #f7fafc;
    border-radius: 10px;
    min-height: 500px;
}
.modal-headers {
    margin-left: 18px;
    display: flex;
    gap: 5px;
    flex-direction: column;
    margin-top: 22px;
}
.modal-header {
    font-size: 24px;
    color: #0F172A;
}
.modal-subheader {
    color: #A9B4C7;
    font-size: 18px;
}
.available-slots {
    display: flex;
    flex-direction: row;
    flex-wrap: wrap;
    width: 85%;
    margin-left: auto;
    margin-right: auto;
    gap: 12px;
    height: auto;
    margin-top: 30px;
}
.time-slot {
    font-size: 20px;

    border: 1px solid #0000B3;
    padding: 10px 32px;
    border-radius: 14px;
}
.time-slot:hover {
    background-color: #0000ff;
    color: #f7fafc;
    transition: 0.2s;
    cursor: pointer;
}
.time-slot.active {
    background-color: #0000B3;
    color: #f7fafc;
}
.time-slot.disabled {
    background-color: #65676b;
}
.details-of-meeting {
    display: flex;
    flex-direction: column;
    width: 85%;
    gap: 12px;
    margin-left: auto;
    margin-right: auto;
    margin-top: 50px;
}
.field {
    display: flex;
    flex-direction: column;
    gap: 3px;
}
.meeting-details-question {
    font-size: 18px;
}
.purpose-text {
    border: 1px solid #0000ff;
    min-height: 44px;
    border-radius: 8px;
    padding-left: 8px;
    font-size: 15px;
}
.meeting-notes {
    height: 100px;
    border-radius: 8px;
    border: 1px solid #0000ff;
    padding-left: 6px;
}
.btn-wrapper {
    display: flex;
    justify-content: right;
    margin-top: 20px;
    padding-bottom: 20px;
}
.submit-btn {
    height: 50px;
    padding: 0 20px;
    background-color: #0000ff;
    border-radius: 30px;
    border: 1px solid #0000ff;
    color: #f7fafc;
    font-size: 16px;
}
.submit-btn:hover {
    background-color: #0000B3;
    cursor: pointer;
}

</style>
