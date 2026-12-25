<template>
    <div class="p-6 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-600 mt-3">
        <form>
            <div>
                <label for="country" class="form-label mb-2">{{ $t("Country/region") }}</label>
                <select id="country" v-model="guestAddressStore.country_id" class="form-input">
                    <option value="" disabled>{{ $t("Select country") }}</option>
                    <option v-for="country in countryOptions" :key="country.id" :value="String(country.id)">
                        {{ country.emoji || "" }} {{ country.name }}
                    </option>
                </select>
            </div>

            <div class="mt-6">
                <label for="name" class="form-label mb-2">{{ $t("Full name (First and Last name)") }}</label>
                <input id="name" v-model="guestAddressStore.name" :placeholder="$t('Full name')" class="form-input"
                    :class="guestAddressStore.errors?.name ? 'border-red-500' : 'border-slate-200 dark:border-slate-600'" />
                <span v-if="guestAddressStore.errors?.name" class="text-red-500 text-sm">{{ guestAddressStore.errors.name[0] }}</span>
            </div>

            <div class="mt-6">
                <label for="phone" class="form-label mb-2">{{ $t("Mobile number") }} <small class="text-red-500">*</small></label>
                <div class="phone-field">
                    <select v-model="guestAddressStore.phone_country_code" class="phone-code" aria-label="Country calling code">
                        <option v-for="country in countryOptions" :key="country.id" :value="country.phone_code">
                            {{ country.emoji || "" }} +{{ String(country.phone_code || "").replace(/^\+/, "") }}
                        </option>
                    </select>
                    <input id="phone" v-model="guestAddressStore.phone" type="tel" :placeholder="$t('555340753')" class="phone-number"
                        :maxlength="masterStore.phoneMaxLength" @input="guestAddressStore.phone = guestAddressStore.phone.replace(/[^\d]/g, '')" />
                </div>
                <p class="mt-1 text-xs text-slate-500">{{ $t("May be used to assist delivery") }}</p>
                <span v-if="guestAddressStore.errors?.phone" class="text-red-500 text-sm">{{ guestAddressStore.errors.phone[0] }}</span>
            </div>

            <div class="mt-6">
                <label for="street" class="form-label mb-2">{{ $t("Street name") }} <small class="text-red-500">*</small></label>
                <input id="street" v-model="guestAddressStore.street_name" :placeholder="$t('e.g. Omar Ibn Al Khattab Street')" class="form-input" />
                <span v-if="guestAddressStore.errors?.address_line" class="text-red-500 text-sm">{{ guestAddressStore.errors.address_line[0] }}</span>
            </div>

            <div class="mt-6">
                <div>
                    <label for="building" class="form-label mb-2">{{ $t("Building name/no") }}</label>
                    <input id="building" v-model="guestAddressStore.building_name" :placeholder="$t('e.g. Princess Tower')" class="form-input" />
                </div>
                <div class="mt-6">
                    <label for="city" class="form-label mb-2">{{ $t("City") }}</label>
                    <input id="city" v-model="guestAddressStore.city" :placeholder="$t('City')" class="form-input" />
                </div>
                <div class="mt-6">
                    <label for="district" class="form-label mb-2">{{ $t("Area/district") }}</label>
                    <input id="district" v-model="guestAddressStore.district" :placeholder="$t('Area or district')" class="form-input" />
                </div>
                <div class="mt-6">
                    <label for="landmark" class="form-label mb-2">{{ $t("Nearest landmark") }}</label>
                    <input id="landmark" v-model="guestAddressStore.landmark" :placeholder="$t('e.g. Galleria Mall')" class="form-input" />
                </div>
            </div>

            <div class="mt-6">
                <label for="instructions" class="form-label mb-2">{{ $t("Add delivery instructions") }}</label>
                <textarea id="instructions" v-model="guestAddressStore.delivery_instructions" rows="3" class="form-input"
                    :placeholder="$t('Delivery instructions')"></textarea>
            </div>

            <fieldset class="mt-6">
                <legend class="form-label">{{ $t("Address type") }}</legend>
                <div class="mt-2 flex flex-wrap gap-5">
                    <label class="flex items-center gap-2">
                        <input v-model="guestAddressStore.address_type" type="radio" name="address_type" value="home" />
                        {{ $t("Home (7am-9pm, all days)") }}
                    </label>
                    <label class="flex items-center gap-2">
                        <input v-model="guestAddressStore.address_type" type="radio" name="address_type" value="office" />
                        {{ $t("Office (9am-6pm, weekdays)") }}
                    </label>
                </div>
            </fieldset>

            <label class="mt-5 flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
                <input v-model="guestAddressStore.is_default" type="checkbox" class="h-4 w-4" />
                {{ $t("Use as my default address") }}
            </label>
        </form>
    </div>
</template>

<script setup>
import axios from "axios";
import { onMounted, ref, watch } from "vue";
import { useToast } from "vue-toastification";
import { useAuth } from "../stores/AuthStore";
import { useGuestAddress } from "../stores/GuestAddressStore";
import { useMaster } from "../stores/MasterStore";
import { useBasketStore } from "../stores/BasketStore";

const masterStore = useMaster();
const guestAddressStore = useGuestAddress();
const basketStore = useBasketStore();
const toast = useToast();
const authStore = useAuth();

const countryOptions = ref([]);

const getCountryOptions = () => {
    axios.get("/countries").then((response) => {
        countryOptions.value = response.data.data.countries || [];
        if (!guestAddressStore.country_id && countryOptions.value.length) {
            guestAddressStore.country_id = String(countryOptions.value[0].id);
            guestAddressStore.phone_country_code = countryOptions.value[0].phone_code || "";
        }
    });
};

const getAreaOptions = () => {
    axios.get("/areas", { headers: { Authorization: authStore.token } })
        .then((response) => {
            const areas = response.data.data.areas || [];
            if (!guestAddressStore.area_id && areas.length) {
                guestAddressStore.area_id = areas[0].id;
            }
        })
        .catch((error) => {
            toast.error(error.response?.data?.message || "Unable to load areas");
        });
};

const setCurrentLocation = () => {
    if (!navigator.geolocation) return;
    navigator.geolocation.getCurrentPosition(
        (position) => {
            guestAddressStore.latitude = position.coords.latitude;
            guestAddressStore.longitude = position.coords.longitude;
        },
        () => {
            guestAddressStore.latitude = 0;
            guestAddressStore.longitude = 0;
        },
    );
};

onMounted(() => {
    getAreaOptions();
    getCountryOptions();
    setCurrentLocation();
});

watch(
    () => guestAddressStore.country_id,
    (countryId) => {
        const country = countryOptions.value.find((item) => String(item.id) === String(countryId));
        if (country) guestAddressStore.phone_country_code = country.phone_code || "";
    },
);

watch(
    () => guestAddressStore.area_id,
    () => basketStore.fetchCheckoutProducts(null, guestAddressStore.area_id),
);
</script>

<style scoped>
.form-label { @apply block text-slate-700 dark:text-slate-300 text-sm font-medium; }
.form-input { @apply p-3 rounded-lg border border-slate-300 focus:border-primary w-full outline-none text-base bg-white dark:bg-slate-700 dark:border-slate-600 dark:text-white placeholder:text-slate-400; }
.phone-field { @apply grid w-full overflow-hidden rounded-lg border border-slate-300 bg-white dark:bg-slate-700 dark:border-slate-600; grid-template-columns: 6.5rem minmax(0, 1fr); }
.phone-code { @apply h-12 w-full min-w-0 border-0 border-r border-slate-300 bg-transparent px-2 outline-none dark:border-slate-600; }
.phone-number { @apply h-12 w-full min-w-0 border-0 bg-transparent px-3 outline-none dark:text-white; }
</style>
