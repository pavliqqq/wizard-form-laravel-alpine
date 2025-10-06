import {createFormData} from './../../../helpers/request.js';

document.addEventListener('alpine:init', () => {
    Alpine.data('secondStepForm', () => ({
        formData: {
            id: '',
            company: '',
            position: '',
            aboutMe: '',
            photo: null
        },
        init() {
            const savedData = localStorage.getItem("secondStep");
            if (savedData) {
                const parsed = JSON.parse(savedData);
                Object.assign(this.formData, parsed);
            }
            this.formData.id = localStorage.getItem("id");

            this.$store.errorStore.clearErrors();
        },
        async submit() {
            localStorage.setItem("secondStep", JSON.stringify(this.formData));

            const formData = createFormData(this.formData);
            formData.append("_method", "patch");

            try {
                const res = await axios.post(`/api/members/${this.formData.id}`, formData);
                if (res) {
                    localStorage.setItem("count", res.data.count);
                    this.step++;
                }
            } catch (error) {
                if (error.response && error.response.status === 422) {
                    Alpine.store('errorStore').showErrors(error.response.data.errors);
                }
            }
        },
        handleFile(detail) {
            const name = detail.name;
            this.formData[name] = detail.file;
        }
    }))
})
