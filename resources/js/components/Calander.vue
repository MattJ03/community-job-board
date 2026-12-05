<template>
<div class="calender-container"></div>
</template>
<script setup>
import { ref, reactive, computed, watch } from 'vue';

const today = new Date
const currentMonth = ref(today.getMonth());
const currentYear = ref(today.getFullYear());

</script>
<style scoped>
.calender-container {
    display: flex;
    margin: 40px auto;
    width: 80%;
    border: 1px solid #0000ff;
}
</style>
