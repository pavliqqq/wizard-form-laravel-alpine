document.addEventListener('alpine:init', () => {
    Alpine.store('errorStore',  {
        errors: Alpine.$persist({}),

        clearErrors () {
            Object.keys(this.errors).forEach((key) => {
                delete this.errors[key];
            });
        },

        showErrors (newErrors) {
            this.clearErrors();
            for (const [key, message] of Object.entries(newErrors)) {
                this.errors[key] = message[0];
            }
        }
    });
});
