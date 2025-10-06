@extends('layout')

@section('content')
    <div class="max-w-7xl mx-auto mt-10 mb-10 px-4 sm:px-6 lg:px-8" x-data="adminLogin">
        <div class="bg-white shadow rounded p-4 sm:p-6 max-w-md mx-auto">
            <h2 class="text-lg sm:text-xl text-center font-semibold mb-4">
                Login
            </h2>

            <form @submit.prevent="login" class="flex flex-col space-y-4">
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

                <div x-data="input({ name: 'password', type: 'password', placeholder: 'password' })">
                    <div class="flex flex-col">
                        <input :name="name"
                               x-model="formData[name]"
                               :class=inputClass
                               :type="type"
                               :placeholder="placeholder"
                        >
                    </div>
                    <template x-if="$store.errorStore.errors[snakeCaseName]">
                        <div x-data="error({ errorName: snakeCaseName, errors: $store.errorStore.errors })">
                            <div x-text="error" :class="errorClass"></div>
                        </div>
                    </template>
                </div>

                <div class="text-right pt-6">
                    <button
                        type="submit"
                        class="w-full sm:w-auto bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded text-sm sm:text-base"
                    >
                        Login
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
