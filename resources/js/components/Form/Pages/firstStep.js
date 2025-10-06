import {createFormData} from './../../../helpers/request.js';
import {camelToSnakeObj} from './../../../helpers/caseConverter.js';

document.addEventListener('alpine:init', () => {
    Alpine.data('firstStepForm', () => ({
        formData: {
            firstName: '',
            lastName: '',
            birthdate: '',
            reportSubject: '',
            country: '',
            phone: '',
            email: ''
        },
        originalEmail: '',
        memberId: null,
        countries: [],
        init() {
            const savedData = localStorage.getItem("firstStep");
            if (savedData) {
                const parsed = JSON.parse(savedData);
                Object.assign(this.formData, parsed);
            }

            this.getCountries();
            this.$store.errorStore.clearErrors();
        },
        async getCountries() {
            try {
                const res = await axios.get("api/countries");
                this.countries = res.data.countries.map((item) => item.code);
            } catch (e) {
                console.error("Failed to load countries", e);
            }
        },
        action() {
            this.originalEmail = localStorage.getItem("email");

            if (this.originalEmail === this.formData.email) {
                this.updateMember();
            } else this.createMember();
        },
        async updateMember() {
            this.memberId = localStorage.getItem("id");

            const data = {
                ...this.formData,
                id: this.memberId,
            };
            const formData = createFormData(data);
            formData.append("_method", "patch")
            try {
                await axios.post(`/api/members/${this.memberId}`, formData);
                this.step++;
            } catch (error) {
                if (error.response && error.response.status === 422) {
                    Alpine.store('errorStore').showErrors(error.response.data.errors);
                }
            }
        },
        async createMember() {
            localStorage.setItem("firstStep", JSON.stringify(this.formData));

            const value = camelToSnakeObj(this.formData);
            try {
                const res = await axios.post("/api/members", value);

                localStorage.setItem("id", res.data.id);
                localStorage.setItem("email", res.data.email);
                this.step++;
            } catch (error) {
                if (error.response && error.response.status === 422) {
                    Alpine.store('errorStore').showErrors(error.response.data.errors);
                }
            }
        },
    }))
})
