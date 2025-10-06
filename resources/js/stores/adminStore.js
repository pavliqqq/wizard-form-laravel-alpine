document.addEventListener('alpine:init', () => {
    Alpine.store('adminStore',  {
            isAdmin: Alpine.$persist(false),

            async checkUser() {
                try {
                    await axios.get("/sanctum/csrf-cookie");

                    const res = await axios.get("/api/me");

                    this.isAdmin = res.data.role === "admin";
                } catch (e) {
                    console.error("Failed to load user info ", e);
                }
            },
            reset() {
                this.isAdmin = false;
            }
    });
});
