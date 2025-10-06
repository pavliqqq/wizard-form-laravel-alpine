@extends('layout')

@section('content')
    <div class="max-w-7xl mx-auto mt-10 mb-10 px-4 sm:px-6 lg:px-8">
        <div class="bg-white shadow rounded p-4 sm:p-6">
            <h2 class="text-lg sm:text-xl text-center font-semibold mb-4">
                All Members
            </h2>

            <div class="overflow-x-auto" x-data="membersTable" @file-selected="handleFile($event.detail)">
                <div x-data="{ headers: tableHeaders() }">
                    <x-form.ui.baseTable>
                        <template x-for="member in members" :key="member.id">
                            <tbody
                                x-data="baseTableRowEdit({formData: editForm})"
                                @form-edited="handleForm($event.detail)"
                                @update-member="updateMember($event.detail)"
                                @cancel-edit="clearEditMemberData()"
                                @edit-member="changeMember($event.detail)"
                                @remove-member="deleteMember($event.detail)"
                                @toggle-visibility-member="toggleVisibility($event.detail)">
                            <template x-if="isEdit(member.id)">
                                <x-form.ui.baseTableRowEdit></x-form.ui.baseTableRowEdit>
                            </template>
                            <template x-if="!isEdit(member.id)">
                                <x-form.ui.baseTableRow></x-form.ui.baseTableRow>
                            </template>
                            </tbody>
                        </template>
                    </x-form.ui.baseTable>
                </div>
            </div>
        </div>
    </div>
@endsection
