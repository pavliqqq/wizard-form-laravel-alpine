document.addEventListener('alpine:init', () => {
    Alpine.data('error', ({errorName = '', errors = {}, errorClass = ''}) => ({
        errorName,
        error: errors[errorName],
        errorClass: errorClass || 'text-red-600 text-sm mt-1 truncate',
        init() {
            this.$watch(
                () => Alpine.store('errorStore').errors[this.errorName],
                (newError) => {
                    this.error = newError;
                }
            );
        },
    }));
});
