document.addEventListener('alpine:init', () => {
    Alpine.data('adminLogin', () => ({
        formData: {
            email: '',
            password: '',
        },
        init() {
            this.$store.errorStore.clearErrors();
        },
        async login() {
            try {
                await axios.get("/sanctum/csrf-cookie");

                await axios.post("/api/login", this.formData);

                await Alpine.store('adminStore').checkUser();

                window.location.href = '/members';
            } catch (error) {
                if (error.response) {
                    if (error.response.status === 422) {
                        Alpine.store('errorStore').showErrors(error.response.data.errors);
                    }
                    if (error.response.status === 403) {
                        Alpine.store('errorStore').showErrors({email: [error.response.data.message]});
                    }
                }
            }
        }
    }))
});
