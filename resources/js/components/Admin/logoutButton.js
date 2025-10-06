document.addEventListener('alpine:init', () => {
    Alpine.data('logoutButton', () => ({
        async logout() {
            try {
                await axios.get("/sanctum/csrf-cookie");

                await axios.post("/api/logout", null);

                Alpine.store('adminStore').reset();

                window.location.reload();
            } catch (e) {
                console.error("Logout failed: ", e);
            }
        }
    }))
})
