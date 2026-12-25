import axios from "axios";
import { defineStore } from "pinia";

export const useGuestAddress = defineStore("guestAddress", {
    state: () => ({
        name: null,
        email: null,
        phone: null,
        country_id: null,
        phone_country_code: null,
        street_name: null,
        building_name: null,
        city: null,
        district: null,
        landmark: null,
        delivery_instructions: null,
        area_id: null,
        thana_id: null,
        address_line: null,
        address_type: "home",
        is_default: false,
        latitude: null,
        longitude: null,
        errors: {}
    }),
    actions: {
        captureLocation() {
            return new Promise((resolve) => {
                if (this.latitude && this.longitude) return resolve();
                if (!navigator.geolocation) return resolve();
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        this.latitude = position.coords.latitude;
                        this.longitude = position.coords.longitude;
                        resolve();
                    },
                    () => resolve(),
                    { timeout: 5000 }
                );
            });
        },
        clearGuestAddress() {
            this.name = null;
            this.email = null;
            this.phone = null;
            this.country_id = null;
            this.phone_country_code = null;
            this.street_name = null;
            this.building_name = null;
            this.city = null;
            this.district = null;
            this.landmark = null;
            this.delivery_instructions = null;
            this.area_id = null;
            this.thana_id = null;
            this.address_line = null;
            this.address_type = "home";
            this.is_default = false;
            this.latitude = null;
            this.longitude = null;
            this.errors = {};
        },
    },

});
