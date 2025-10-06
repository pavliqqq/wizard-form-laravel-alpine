<div class="max-w-2xl mx-auto mt-10 mb-10 p-6 bg-white shadow rounded" x-data="firstStepForm()">
    <h2 class="text-xl text-center font-semibold mb-6">
        To participate in the conference, please fill out the form
    </h2>

    <div class="flex flex-col gap-4">
        <div x-data="input({ name: 'firstName', type: 'text', placeholder: 'first name', autocomplete: 'on' })">
            <div class="flex flex-col">
                <input :name="name"
                       x-model="formData[name]"
                       :class=inputClass
                       :type="type"
                       :placeholder="placeholder"
                       :autocomplete="autocomplete"
                >
            </div>
            <template x-if="$store.errorStore.errors[snakeCaseName]">
                <div x-data="error({ errorName: snakeCaseName, errors: $store.errorStore.errors })">
                    <div x-text="error" :class="errorClass"></div>
                </div>
            </template>
        </div>

        <div x-data="input({ name: 'lastName', type: 'text', placeholder: 'last name', autocomplete: 'on' })">
            <div class="flex flex-col">
                <input :name="name"
                       x-model="formData[name]"
                       :class=inputClass
                       :type="type"
                       :placeholder="placeholder"
                       :autocomplete="autocomplete"
                >
            </div>
            <template x-if="$store.errorStore.errors[snakeCaseName]">
                <div x-data="error({ errorName: snakeCaseName, errors: $store.errorStore.errors })">
                    <div x-text="error" :class="errorClass"></div>
                </div>
            </template>
        </div>

        <div x-data="input({ name: 'birthdate', type: 'date', placeholder: 'birthdate', autocomplete: 'on' })">
            <div class="flex flex-col">
                <input :name="name"
                       x-model="formData[name]"
                       :class=inputClass
                       :type="type"
                       :max="max()"
                       :placeholder="placeholder"
                       :autocomplete="autocomplete"
                >
            </div>
            <template x-if="$store.errorStore.errors[snakeCaseName]">
                <div x-data="error({ errorName: snakeCaseName, errors: $store.errorStore.errors })">
                    <div x-text="error" :class="errorClass"></div>
                </div>
            </template>
        </div>

        <div x-data="input({ name: 'reportSubject', type: 'text', placeholder: 'report subject', autocomplete: 'on' })">
            <div class="flex flex-col">
                <input :name="name"
                       x-model="formData[name]"
                       :class=inputClass
                       :type="type"
                       :placeholder="placeholder"
                       :autocomplete="autocomplete"
                >
            </div>
            <template x-if="$store.errorStore.errors[snakeCaseName]">
                <div x-data="error({ errorName: snakeCaseName, errors: $store.errorStore.errors })">
                    <div x-text="error" :class="errorClass"></div>
                </div>
            </template>
        </div>

        <div
            x-data="countryPhoneInput({ name: 'phone', country: formData['country'], countries: countries, autocomplete: 'on'})"
            @country-selected="formData['country'] = $event.detail">
            <div class="flex flex-col">
                <input id="phoneInput"
                       :name="name"
                       x-model="formData[name]"
                       :class=countryPhoneInputClass
                       :type="type"
                       :autocomplete="autocomplete"
                >
            </div>
            <template x-if="$store.errorStore.errors[snakeCaseName]">
                <div x-data="error({ errorName: snakeCaseName, errors: $store.errorStore.errors })">
                    <div x-text="error" :class="errorClass"></div>
                </div>
            </template>
        </div>

        <div x-data="input({ name: 'email', type: 'email', placeholder: 'email', autocomplete: 'on' })">
            <div class="flex flex-col">
                <input :name="name"
                       x-model="formData[name]"
                       :class=inputClass
                       :type="type"
                       :placeholder="placeholder"
                       :autocomplete="autocomplete"
                >
            </div>
            <template x-if="$store.errorStore.errors[snakeCaseName]">
                <div x-data="error({ errorName: snakeCaseName, errors: $store.errorStore.errors })">
                    <div x-text="error" :class="errorClass"></div>
                </div>
            </template>
        </div>
    </div>

    <div class="text-right pt-6">
        <button @click="action"
                class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded transition-colors duration-200">
            Next
        </button>
    </div>
</div>
