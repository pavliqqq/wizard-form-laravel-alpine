import {camelToSnake} from "../../../helpers/caseConverter.js";

document.addEventListener('alpine:init', () => {
    Alpine.data('fileInput', ({name = '', maxSizeKb = '500', accept = 'image/*', inputClass = ''}) => ({
        name,
        snakeCaseName: camelToSnake(name),
        type: 'file',
        maxSizeKb,
        accept,
        inputClass: inputClass || 'border p-2 rounded w-full outline-none focus-within:border-gray-800 focus:border-gray-800',

        fileChange(event) {
            const file = event.target.files[0];

            if (!file) return;

            this.$dispatch('file-selected', {
                name: this.name,
                file: file
            });
        }
    }));
});
