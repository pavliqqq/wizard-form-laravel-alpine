import {camelToSnake} from './../../../helpers/caseConverter.js';

document.addEventListener('alpine:init', () => {
    Alpine.data('input', ({name = '', type = 'text', placeholder = '', inputClass = '', autocomplete = 'off'}) => ({
        name,
        snakeCaseName: camelToSnake(name),
        type,
        placeholder,
        max() {
            if (this.type !== 'date') return null;
            const today = new Date();
            today.setFullYear(today.getFullYear() - 16);
            return today.toISOString().split("T")[0];
        },
        inputClass: inputClass || 'border p-2 rounded w-full outline-none focus-within:border-gray-800 focus:border-gray-800',
        autocomplete,
    }));
});
