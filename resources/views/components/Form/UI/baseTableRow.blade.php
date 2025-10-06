<tr class="border-b text-sm">
    <th class="hidden" x-text="member.id"></th>
    <td class="p-3">
        <img
            :src="`/storage/${member.photo}`"
            :alt="member.full_name"
            class="h-10 w-10 object-cover rounded-full"
        />
    </td>
    <td class="p-3 break-words max-w-[200px]" x-text="member.full_name"></td>
    <td class="p-3 break-words max-w-[200px]" x-text="member.report_subject"></td>
    <td class="p-3 whitespace-nowrap">
        <a
            :href="`https://mail.google.com/mail/?view=cm&fs=1&to=${member.email}`"
            target="_blank"
            class="text-blue-600 hover:underline"
            x-text="member.email"
        >
        </a>
    </td>
    <template x-data x-if="$store.adminStore.isAdmin">
        <td class="p-3 whitespace-nowrap">
            <button
                @click="$dispatch('edit-member', member)"
                class="underline text-orange-600"
            >
                Edit
            </button>
        </td>
    </template>
    <template x-data x-if="$store.adminStore.isAdmin">
        <td class="p-3 whitespace-nowrap">
            <button
                @click="$dispatch('remove-member', member.id)"
                class="underline text-red-600"
            >
                Delete
            </button>
        </td>
    </template>
    <template x-data x-if="$store.adminStore.isAdmin">
        <td class="p-3 whitespace-nowrap">
            <button
                @click="$dispatch('toggle-visibility-member', member)"
                :class="member.visibility ? 'text-green-600' : 'text-gray-400'"
                class="underline"
            >
                <span x-text="member.visibility ? 'Visible' : 'Hidden'"></span>
            </button>
        </td>
    </template>
</tr>
