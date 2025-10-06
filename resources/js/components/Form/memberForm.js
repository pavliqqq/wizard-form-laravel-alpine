document.addEventListener('alpine:init', () => {
    Alpine.data('memberForm', () => ({
        step: 1,
        init() {
            const savedStep = parseInt(localStorage.getItem("currentStep"));
            if (!isNaN(savedStep) && savedStep > 0) {
                this.step = savedStep;
            }
        }
    }))
})
