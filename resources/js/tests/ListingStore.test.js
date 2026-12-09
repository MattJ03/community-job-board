import { describe, expect, test, vi, beforeEach } from 'vitest';
import { setActivePinia, createPinia } from "pinia";
import api from '../axios.js';
import { useListingStore } from "../stores/ListingStore.js";

vi.mock('../axios.js');
describe('getAllListings', () => {
    beforeEach(() => {
        setActivePinia(createPinia());
        vi.clearAllMocks();
    });

    test('store the listings it receives', async () => {
        api.get.mockResolvedValue({
            data: { listings: { data: [{id: 1}, {id: 2}, {id: 3} ]}},
        });
        const store = useListingStore();
        await store.getAllListings();
        expect(store.totalListings).toHaveLength(3);
    })

})
