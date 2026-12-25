<template>
    <TransitionRoot as="template" :show="authStore.showAddressModal">
        <Dialog as="div" class="relative z-50" @close="authStore.showAddressModal = false">
            <TransitionChild as="template" enter="ease-out duration-300" enter-from="opacity-0" enter-to="opacity-100"
                leave="ease-in duration-200" leave-from="opacity-100" leave-to="opacity-0">
                <div class="fixed inset-0 bg-slate-950/60" />
            </TransitionChild>

            <div class="fixed inset-0 overflow-y-auto">
                <div class="flex min-h-full items-end justify-center sm:items-center p-0 sm:p-4">
                    <TransitionChild as="template" enter="ease-out duration-300"
                        enter-from="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                        enter-to="opacity-100 translate-y-0 sm:scale-100" leave="ease-in duration-200"
                        leave-from="opacity-100" leave-to="opacity-0">
                        <DialogPanel
                            class="relative w-full sm:max-w-3xl max-h-[92vh] overflow-y-auto rounded-t-2xl sm:rounded-2xl bg-white dark:bg-slate-800 shadow-xl">
                            <div class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-5 py-4 sm:px-8">
                                <div>
                                    <h2 class="text-xl font-semibold text-slate-950 dark:text-white">{{ $t("Add an address") }}</h2>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $t("Enter a new shipping address") }}</p>
                                </div>
                                <button type="button" class="grid h-10 w-10 place-items-center rounded-xl border border-slate-300 dark:border-slate-600"
                                    @click="authStore.showAddressModal = false" :aria-label="$t('Close')">
                                    <XMarkIcon class="h-5 w-5" />
                                </button>
                            </div>

                            <form class="p-5 sm:p-8" @submit.prevent="addressFormSubmit">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                    <div class="sm:col-span-2">
                                        <label for="country" class="form-label">{{ $t("Country/region") }}</label>
                                        <select id="country" v-model="formData.country_id" class="form-input" required>
                                            <option value="" disabled>{{ $t("Select country") }}</option>
                                            <option v-for="country in countryOptions" :key="country.id" :value="String(country.id)">
                                                {{ country.emoji || "" }} {{ country.name }}
                                            </option>
                                        </select>
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label for="name" class="form-label">{{ $t("Full name (First and Last name)") }}</label>
                                        <input id="name" v-model="formData.name" class="form-input" :placeholder="$t('Full name')" />
                                        <span v-if="errors.name" class="text-red-500 text-sm">{{ errors.name[0] }}</span>
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label for="phone" class="form-label">{{ $t("Mobile number") }} <small class="text-red-500">*</small></label>
                                        <div class="phone-field">
                                            <select v-model="formData.phone_country_code" class="phone-code" aria-label="Country calling code">
                                                <option v-for="country in countryOptions" :key="country.id" :value="country.phone_code">
                                                    {{ country.emoji || "" }} +{{ String(country.phone_code || "").replace(/^\+/, "") }}
                                                </option>
                                            </select>
                                            <input id="phone" v-model="formData.phone" type="tel" class="phone-number" :maxlength="masterStore.phoneMaxLength"
                                                :placeholder="$t('Mobile number')" @input="formData.phone = formData.phone.replace(/[^\d]/g, '')" />
                                        </div>
                                        <p class="mt-1 text-xs text-slate-500">{{ $t("May be used to assist delivery") }}</p>
                                        <span v-if="errors.phone" class="text-red-500 text-sm">{{ errors.phone[0] }}</span>
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label for="street" class="form-label">{{ $t("Street name") }} <small class="text-red-500">*</small></label>
                                        <input id="street" v-model="formData.street_name" class="form-input" :placeholder="$t('e.g. Omar Ibn Al Khattab Street')" />
                                        <span v-if="errors.address_line" class="text-red-500 text-sm">{{ errors.address_line[0] }}</span>
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label for="building" class="form-label">{{ $t("Building name/no") }}</label>
                                        <input id="building" v-model="formData.building_name" class="form-input" :placeholder="$t('e.g. Princess Tower')" />
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label for="city" class="form-label">{{ $t("City") }} <small class="text-red-500">*</small></label>
                                        <input id="city" v-model="formData.city" class="form-input" :placeholder="$t('City')" />
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label for="district" class="form-label">{{ $t("Area/district") }}</label>
                                        <input id="district" v-model="formData.district" class="form-input" :placeholder="$t('Area or district')" />
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label for="landmark" class="form-label">{{ $t("Nearest landmark") }}</label>
                                        <input id="landmark" v-model="formData.landmark" class="form-input" :placeholder="$t('e.g. Galleria Mall')" />
                                    </div>
                                </div>

                                <div class="mt-6">
                                    <label for="instructions" class="form-label">{{ $t("Add delivery instructions") }}</label>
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
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>

<script setup>
import { Dialog, DialogPanel, TransitionChild, TransitionRoot } from "@headlessui/vue";
import { XMarkIcon } from "@heroicons/vue/24/solid";
import { onMounted, ref, watch } from "vue";
import { useAuth } from "../stores/AuthStore";
import { useToast } from "vue-toastification";
import { useMaster } from "../stores/MasterStore";

const masterStore = useMaster();
const toast = useToast();
const authStore = useAuth();

const emptyForm = () => ({
    country_id: "",
    phone_country_code: "",
    name: "",
    phone: "",
    street_name: "",
    building_name: "",
    city: "",
    district: "",
    landmark: "",
    delivery_instructions: "",
    area_id: "",
    address_line: "",
    address_type: "home",
    is_default: false,
});

const formData = ref(emptyForm());
const errors = ref({});
const countryOptions = ref([]);
const areaOptions = ref([]);

const addressFormSubmit = () => {
    formData.value.address_line = formData.value.street_name;
    axios.post("/address/store", formData.value, { headers: { Authorization: authStore.token } })
        .then((response) => {
            toast.success(response.data.message);
            formData.value = emptyForm();
            authStore.fetchAddresses();
            authStore.showAddressModal = false;
            authStore.showChangeAddressModal = true;
        })
        .catch((error) => {
            errors.value = error.response?.data?.errors || {};
            toast.error(error.response?.data?.message || "Unable to save address");
        });
};

const getOptions = () => {
    axios.get("/countries").then((response) => {
        countryOptions.value = response.data.data.countries || [];
        if (!formData.value.country_id && countryOptions.value.length) {
            formData.value.country_id = String(countryOptions.value[0].id);
            formData.value.phone_country_code = countryOptions.value[0].phone_code || "";
        }
    });
    axios.get("/areas").then((response) => {
        areaOptions.value = response.data.data.areas || [];
        if (!formData.value.area_id && areaOptions.value.length) {
            formData.value.area_id = String(areaOptions.value[0].id);
        }
    });
};

onMounted(getOptions);

watch(() => formData.value.country_id, (countryId) => {
    const country = countryOptions.value.find((item) => String(item.id) === String(countryId));
    if (country) formData.value.phone_country_code = country.phone_code || "";
});
</script>

<style scoped>
.form-label { @apply block mb-2 text-slate-700 dark:text-slate-300 text-sm font-medium; }
.form-input { @apply p-3 rounded-lg border border-slate-300 focus:border-primary w-full outline-none text-base bg-white dark:bg-slate-700 dark:border-slate-600 dark:text-white placeholder:text-slate-400; }
.phone-field { @apply grid w-full overflow-hidden rounded-lg border border-slate-300 bg-white dark:bg-slate-700 dark:border-slate-600; grid-template-columns: 6.5rem minmax(0, 1fr); }
.phone-code { @apply h-12 w-full min-w-0 border-0 border-r border-slate-300 bg-transparent px-2 outline-none dark:border-slate-600; }
.phone-number { @apply h-12 w-full min-w-0 border-0 bg-transparent px-3 outline-none dark:text-white; }
</style>
