<table class="min-w-full border border-gray-300 rounded overflow-hidden table-auto" >
    <thead class="bg-gray-100">
    <tr>
        <template x-data x-for="header in headers">
            <th class="p-3 text-left border-b text-sm text-gray-700">
                <span x-text="header"></span>
            </th>
        </template>
    </tr>
    </thead>
    {{ $slot }}
</table>
