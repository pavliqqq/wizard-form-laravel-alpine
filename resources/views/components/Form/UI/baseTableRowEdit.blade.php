<tr class="border-b bg-white hover:bg-gray-50 text-sm">
    <th class="hidden" x-text="member.id"></th>
    <td class="p-3 break-words max-w-[80px]" x-data="fileInput({ name: 'photo', inputClass: 'absolute inset-0 opacity-0' })">
        <label class="block w-10 relative">
            <img
                :src="editPhotoPreview || `/storage/${member.photo}`"
                alt="photo"
                class="h-10 w-10 object-cover rounded-full"
                :title="$store.errorStore.errors[snakeCaseName]"
            />
            <input :name="name"
                   :type="type"
                   :class=inputClass
                   :accept="accept"
                   @change="fileChange($event)"
            >
        </label>
        <template x-if="$store.errorStore.errors[snakeCaseName]">
            <div x-data="error({ errorName: snakeCaseName, errors: $store.errorStore.errors })">
                <div x-text="error" :class="errorClass"></div>
            </div>
        </template>
    </td>
    <td x-data="input({ name: 'fullName', type: 'text', placeholder: 'Full Name' })"
        class="p-3 break-words max-w-[150px]">
        <input :name="name"
               x-model="formData[name]"
               :class=inputClass
               :type="type"
               :placeholder="placeholder"
        >
        <template x-if="$store.errorStore.errors[snakeCaseName]">
            <div x-data="error({ errorName: snakeCaseName, errors: $store.errorStore.errors })">
                <div x-text="error" :class="errorClass"></div>
            </div>
        </template>
    </td>
    <td x-data="input({ name: 'reportSubject', type: 'text', placeholder: 'Report Subject' })"
        class="p-3 break-words max-w-[180px]">
        <input :name="name"
               x-model="formData[name]"
               :class=inputClass
               :type="type"
               :placeholder="placeholder"
        >
        <template x-if="$store.errorStore.errors[snakeCaseName]">
            <div x-data="error({ errorName: snakeCaseName, errors: $store.errorStore.errors })">
                <div x-text="error" :class="errorClass"></div>
            </div>
        </template>
    </td>
    <td x-data="input({ name: 'email', type: 'email', placeholder: 'Email' })" class="p-3 break-words max-w-[200px]">
        <input :name="name"
               x-model="formData[name]"
               :class=inputClass
               :type="type"
               :placeholder="placeholder"
        >
        <template x-if="$store.errorStore.errors[snakeCaseName]">
            <div x-data="error({ errorName: snakeCaseName, errors: $store.errorStore.errors })">
                <div x-text="error" :class="errorClass"></div>
            </div>
        </template>
    </td>
    <td class="p-3 whitespace-nowrap">
        <button
            class="inline-block bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 text-sm"
            @click="$dispatch('update-member', member.id)"
        >
            Update
        </button>
    </td>
    <td class="p-3 whitespace-nowrap">
        <button
            class="ml-2 text-sm text-gray-500 hover:underline"
            @click="$dispatch('cancel-edit')"
        >
            Cancel
        </button>
    </td>
</tr>
