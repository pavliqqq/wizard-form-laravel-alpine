import {camelToSnake} from "../../../helpers/caseConverter.js";

document.addEventListener('alpine:init', () => {
    Alpine.data('textArea', ({name = '', placeholder = '', textAreaClass = '', autocomplete = 'off'}) => ({
        name,
        snakeCaseName: camelToSnake(name),
        placeholder,
        autocomplete,
        textAreaClass: textAreaClass || 'border p-2 rounded w-full outline-none focus-within:border-gray-800 focus:border-gray-800',
    }));
});
