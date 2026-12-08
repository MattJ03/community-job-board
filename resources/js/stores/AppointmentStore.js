import { ref, reactive, computed } from 'vue';
import { defineStore } from 'pinia';

export const useAppointmentStore = defineStore('appointment', () => {
    const loading = ref(false);
    const error = ref('');
   const appointment = ref(null);
   const totalAppointments = ref([]);


});
