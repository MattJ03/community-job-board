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

    test('set the total listings value to be the length of the array', async () => {
        api.get.mockResolvedValue({
            data: { listings: { data: [{id: 1}, {id: 2}, {id: 3} ]}},
        });
        const store = useListingStore();
        await store.getAllListings();
        expect(store.totalListings).toHaveLength(3);
    });

    test('array is empty if no values', async () => {
       api.get.mockResolvedValue();
       const store = useListingStore();
       await store.getAllListings();
       expect(store.totalListings).toEqual([]);
    });
});

describe('storeListing', () => {
    beforeEach(() => {})
    setActivePinia(createPinia());
    vi.clearAllMocks();

    test('store listings sets listing value to that of the created value', async () => {
        const myListing = {id: 1, title: 'manager' };
        const payload = {title: 'manager'};

        api.post.mockResolvedValueOnce({
            data: { listing: myListing },
        });
        const store = useListingStore();
        await store.storeListing(payload);
        expect(api.post).toHaveBeenCalledWith('storeListing', payload);
        expect(store.listing).toEqual(myListing);
        expect(store.error).toBeNull();

    });

    test('if no values provided error is thrown', async () => {
        const payload = {};
        const store = useListingStore();
        await store.storeListing(payload);
        expect(api.post).toHaveBeenCalledWith('storeListing', payload);
        expect(store.error).toEqual('failed to store listing');
    });
});
