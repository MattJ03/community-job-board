<template>
<div class="calender-container"></div>
</template>
<script setup>
import { ref, reactive, computed, watch } from 'vue';

const today = new Date
const currentMonth = ref(today.getMonth());
const currentYear = ref(today.getFullYear());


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
