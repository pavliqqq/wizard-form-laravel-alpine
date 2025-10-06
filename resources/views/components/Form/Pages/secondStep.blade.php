<div class="max-w-2xl mx-auto mt-10 mb-10 p-6 bg-white shadow rounded" x-data="secondStepForm()"
     @file-selected="handleFile($event.detail)">
    <h2 class="text-xl text-center font-semibold mb-6">
        To participate in the conference, please fill out the form
    </h2>

    <div class="flex flex-col gap-4">
        <div x-data="input({ name: 'company', type: 'text', placeholder: 'company', autocomplete: 'on' })">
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

        <div x-data="input({ name: 'position', type: 'text', placeholder: 'position', autocomplete: 'on' })">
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

        <div x-data="textArea ({ name: 'aboutMe', placeholder: 'about me', autocomplete: 'on' })">
            <div class="flex flex-col">
            <textarea :name="name"
                      x-model="formData[name]"
                      :class=textAreaClass
                      :placeholder="placeholder"
                      :autocomplete="autocomplete"
            >
            </textarea>
            </div>
            <template x-if="$store.errorStore.errors[snakeCaseName]">
                <div x-data="error({ errorName: snakeCaseName, errors: $store.errorStore.errors })">
                    <div x-text="error" :class="errorClass"></div>
                </div>
            </template>
        </div>

        <div x-data="fileInput({ name: 'photo' })">
            <div class="flex flex-col">
                <input :name="name"
                       :type="type"
                       :class=inputClass
                       :accept="accept"
                       @change="fileChange($event)"
                >
            </div>
            <template x-if="$store.errorStore.errors[snakeCaseName]">
                <div x-data="error({ errorName: snakeCaseName, errors: $store.errorStore.errors })">
                    <div x-text="error" :class="errorClass"></div>
                </div>
            </template>
        </div>
    </div>

    <div class="flex justify-between pt-2">
        <button @click="step--"
                class="bg-gray-300 hover:bg-gray-400 text-black px-6 py-2 rounded transition-colors duration-200">
            Back
        </button>

        <button @click="submit"
                class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded transition-colors duration-200">
            Next
        </button>
    </div>
</div>
