document.addEventListener('alpine:init', () => {
    Alpine.data('baseTableRowEdit', ({formData = {} }) => ({
        formData,

        init() {
            this.$watch('formData', value => {
                this.$dispatch('form-edited', formData);
            });
        }
    }))
});
