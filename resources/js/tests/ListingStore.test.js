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

describe('showListing', () => {
    beforeEach(() => {
        setActivePinia(createPinia());
        vi.clearAllMocks();
    });

    test('show method sets the value of listing to fetched listing', async () => {
       const myListing = {id: 1, title: 'manager', requirements: 'Masters'};
       const id = 1;

       api.get.mockResolvedValue({
           data: { listing: myListing }
       });
       const store = useListingStore();
       await store.showListing(1);
       expect(store.listing).toEqual(myListing);
    });

    test('error throw when no id provided to show method', async () => {
        const myListing = {id: 1, title: 'manager', requirements: 'Masters'};

        api.get.mockResolvedValue({
            data: { listing: myListing },
        });
        const store = useListingStore();
        await store.showListing();
        expect(store.error).toBeNull();
    });

    test('error when trying to show listing which does not exist', async () => {
        const id = 999;
        api.get.mockRejectedValueOnce(new Error('Not Found'));

        const store = useListingStore();
        await store.showListing(id);

        expect(store.error).toBe('failed to fetch listing');
    });
})

