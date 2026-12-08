import { ref, reactive, computed } from 'vue';
import { defineStore } from 'pinia';
import api from '../axios.js';

export const useAppointmentStore = defineStore('appointment', () => {
    const loading = ref(false);
    const error = ref('');
   const appointment = ref(null);
   const totalAppointments = ref([]);


  async function storeBooking(payload) {
       loading.value = true;
       try {
           const res = await api.post('bookAppointment', payload);
       } catch(err) {
           error.value = error.response?.data?.message || 'failed to store new appointment';
       } finally {
           loading.value = false;
       }
   }

   return {
      loading,
       error,
       appointment,
       totalAppointments,
       storeBooking,
   };
});
