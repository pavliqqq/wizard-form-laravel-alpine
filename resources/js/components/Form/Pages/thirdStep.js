document.addEventListener('alpine:init', () => {
    Alpine.data('thirdStepForm', () => ({
        count: null,
        facebookUrl: null,
        twitterUrl: null,
        init() {
            this.getFbTwUrl();
            this.count = localStorage.getItem('count');
        },

        startOver() {
            const adminKey = '_x_isAdmin';
            const adminValue = localStorage.getItem(adminKey);

            localStorage.clear();
            if (adminValue !== null) {
                localStorage.setItem(adminKey, adminValue);
            }
            window.location.reload();
        },

        async getFbTwUrl() {
            try {
                const res = await axios.get("/api/members/share");
                this.facebookUrl = res.data.facebookUrl;
                this.twitterUrl = res.data.twitterUrl;
            } catch (e) {
                console.error("Failed to load URLs", e);
            }
        },
    }))
})
