<template>
    <div class="p-6 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-600 mt-3">
        <form @submit.prevent="addressFormSubmit">
            <div>
                <label for="country" class="form-label mb-2">{{ $t("Country/region") }}</label>
                <select id="country" v-model="formData.country_id" class="form-input">
                    <option value="" disabled>{{ $t("Select country") }}</option>
                    <option v-for="country in countryOptions" :key="country.id" :value="String(country.id)">
                        {{ country.emoji || "" }} {{ country.name }}
                    </option>
                </select>
            </div>

            <div class="mt-6">
                <label for="name" class="form-label mb-2">{{ $t("Full name (First and Last name)") }}</label>
                <input id="name" v-model="formData.name" class="form-input" :placeholder="$t('Full name')" />
                <span v-if="errors.name" class="text-red-500 text-sm">{{ errors.name[0] }}</span>
            </div>

            <div class="mt-6">
                <label for="phone" class="form-label mb-2">{{ $t("Mobile number") }} <small class="text-red-500">*</small></label>
                <div class="phone-field">
                    <select v-model="formData.phone_country_code" class="phone-code" aria-label="Country calling code">
                        <option v-for="country in countryOptions" :key="country.id" :value="country.phone_code">
                            {{ country.emoji || "" }} +{{ String(country.phone_code || "").replace(/^\+/, "") }}
                        </option>
                    </select>
                    <input id="phone" v-model="formData.phone" type="tel" class="phone-number" :maxlength="masterStore.phoneMaxLength"
                        :placeholder="$t('555340753')" @input="formData.phone = formData.phone.replace(/[^\d]/g, '')" />
                </div>
                <p class="mt-1 text-xs text-slate-500">{{ $t("May be used to assist delivery") }}</p>
                <span v-if="errors.phone" class="text-red-500 text-sm">{{ errors.phone[0] }}</span>
            </div>

            <div class="mt-6">
                <label for="street" class="form-label mb-2">{{ $t("Street name") }} <small class="text-red-500">*</small></label>
                <input id="street" v-model="formData.street_name" class="form-input" :placeholder="$t('e.g. Omar Ibn Al Khattab Street')" />
                <span v-if="errors.address_line" class="text-red-500 text-sm">{{ errors.address_line[0] }}</span>
            </div>

            <div class="mt-6">
                <label for="building" class="form-label mb-2">{{ $t("Building name/no") }}</label>
                <input id="building" v-model="formData.building_name" class="form-input" :placeholder="$t('e.g. Princess Tower')" />
            </div>
            <div class="mt-6">
                <label for="city" class="form-label mb-2">{{ $t("City") }}</label>
                <input id="city" v-model="formData.city" class="form-input" :placeholder="$t('City')" />
            </div>
            <div class="mt-6">
                <label for="district" class="form-label mb-2">{{ $t("Area/district") }}</label>
                <input id="district" v-model="formData.district" class="form-input" :placeholder="$t('Area or district')" />
            </div>
            <div class="mt-6">
                <label for="landmark" class="form-label mb-2">{{ $t("Nearest landmark") }}</label>
                <input id="landmark" v-model="formData.landmark" class="form-input" :placeholder="$t('e.g. Galleria Mall')" />
            </div>

            <div class="mt-6">
                <label for="instructions" class="form-label mb-2">{{ $t("Add delivery instructions") }}</label>
                <textarea id="instructions" v-model="formData.delivery_instructions" rows="3" class="form-input"
                    :placeholder="$t('Delivery instructions')"></textarea>
            </div>

            <fieldset class="mt-6">
                <legend class="form-label">{{ $t("Address type") }}</legend>
                <div class="mt-2 flex flex-wrap gap-5">
                    <label v-for="type in ['home', 'office']" :key="type" class="flex items-center gap-2">
                        <input v-model="formData.address_type" type="radio" name="address_type" :value="type" />
                        {{ type === 'home' ? $t("Home (7am-9pm, all days)") : $t("Office (9am-6pm, weekdays)") }}
                    </label>
                </div>
            </fieldset>

            <label class="mt-5 flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
                <input v-model="formData.is_default" type="checkbox" class="h-4 w-4" />
                {{ $t("Use as my default address") }}
            </label>

            <button type="submit" class="mt-6 rounded-full bg-yellow-300 px-8 py-3 font-semibold text-slate-950 hover:bg-yellow-400">
                {{ $t("Use this address") }}
            </button>
        </form>
    </div>
</template>

<script setup>
import axios from "axios";
import { onMounted, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useToast } from "vue-toastification";
import { useAuth } from "../stores/AuthStore";
import { useMaster } from "../stores/MasterStore";
import { useBasketStore } from "../stores/BasketStore";

const masterStore = useMaster();
const basketStore = useBasketStore();
const authStore = useAuth();
const toast = useToast();
const route = useRoute();
const router = useRouter();

const emptyForm = () => ({
    country_id: "",
    phone_country_code: "",
    name: "",
    phone: "",
    street_name: "",
    address_line: "",
    building_name: "",
    city: "",
    district: "",
    landmark: "",
    delivery_instructions: "",
    area_id: "",
    thana_id: "",
    address_type: "home",
    is_default: false,
    latitude: "",
    longitude: "",
});

const formData = ref(emptyForm());
const errors = ref({});
const countryOptions = ref([]);

const addressFormSubmit = () => {
    formData.value.address_line = formData.value.street_name;
    axios.post("/address/store", formData.value, { headers: { Authorization: authStore.token } })
        .then(() => {
            formData.value = emptyForm();
            authStore.fetchAddresses();
            toast.success("Address added successfully");
            if (route.name === "add-new-address") router.push({ name: "manage-address" });
        })
        .catch((error) => {
            errors.value = error.response?.data?.errors || {};
            toast.error(error.response?.data?.message || "Unable to save address");
        });
};

const getCountries = () => {
    axios.get("/countries").then((response) => {
        countryOptions.value = response.data.data.countries || [];
        if (!formData.value.country_id && countryOptions.value.length) {
            formData.value.country_id = String(countryOptions.value[0].id);
            formData.value.phone_country_code = countryOptions.value[0].phone_code || "";
        }
    });
};

const getDefaultArea = () => {
    axios.get("/areas", { headers: { Authorization: authStore.token } }).then((response) => {
        const areas = response.data.data.areas || [];
        if (areas.length) {
            formData.value.area_id = String(areas[0].id);
            basketStore.fetchCheckoutProducts(null, areas[0].id);
        }
    });
};

onMounted(() => {
    getCountries();
    getDefaultArea();
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            (position) => {
                formData.value.latitude = position.coords.latitude;
                formData.value.longitude = position.coords.longitude;
            },
            () => {},
        );
    }
});

watch(
    () => formData.value.country_id,
    (countryId) => {
        const country = countryOptions.value.find((item) => String(item.id) === String(countryId));
        if (country) formData.value.phone_country_code = country.phone_code || "";
    },
);
</script>

<style scoped>
.form-label { @apply block text-slate-700 dark:text-slate-300 text-sm font-medium; }
.form-input { @apply p-3 rounded-lg border border-slate-300 focus:border-primary w-full outline-none text-base bg-white dark:bg-slate-700 dark:border-slate-600 dark:text-white placeholder:text-slate-400; }
.phone-field { @apply grid w-full overflow-hidden rounded-lg border border-slate-300 bg-white dark:bg-slate-700 dark:border-slate-600; grid-template-columns: 6.5rem minmax(0, 1fr); }
.phone-code { @apply h-12 w-full min-w-0 border-0 border-r border-slate-300 bg-transparent px-2 outline-none dark:border-slate-600; }
.phone-number { @apply h-12 w-full min-w-0 border-0 bg-transparent px-3 outline-none dark:text-white; }
</style>
