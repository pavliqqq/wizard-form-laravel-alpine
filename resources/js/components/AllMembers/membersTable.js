import {createFormData} from './../../helpers/request.js';

document.addEventListener('alpine:init', () => {
    Alpine.data('membersTable', () => ({
        members: [],
        editMemberId: null,
        editPhoto: null,
        editPhotoPreview: null,
        editForm: {
            fullName: '',
            reportSubject: '',
            email: ''
        },
        init() {
            this.getMembers();

            this.$watch('editPhoto', (file) => {
                if (this.editPhotoPreview) URL.revokeObjectURL(this.editPhotoPreview);
                this.editPhotoPreview = file ? URL.createObjectURL(file) : null;
            })

            this.$store.adminStore.checkUser();
            this.$store.errorStore.clearErrors();
        },
        handleFile(detail) {
            this['editPhoto'] = detail.file;
        },
        handleForm(detail) {
            this.editForm.fullName = detail.fullName;
            this.editForm.reportSubject = detail.reportSubject;
            this.editForm.email = detail.email;
        },
        tableHeaders: () => {
            const defaultHeaders = ['Photo', 'Full Name', 'Report Subject', 'Email']

            if (Alpine.store('adminStore').isAdmin) {
                return [...defaultHeaders, "Edit", "Delete", "Visible"];
            }

            return defaultHeaders;
        },
        isEdit(id) {
            return this.editMemberId === id;
        },
        resetPhoto() {
            this.editPhoto = null;
            this.editPhotoPreview = null;
        },
        changeMember(member) {
            this.editMemberId = member.id;
            this.editForm.fullName = member.full_name;
            this.editForm.reportSubject = member.report_subject;
            this.editForm.email = member.email;

            this.resetPhoto();

            this.$store.errorStore.clearErrors();
        },
        clearEditMemberData() {
            this.editMemberId = null;
            this.editForm.fullName = null;
            this.editForm.reportSubject = null;
            this.editForm.email = null;

            this.resetPhoto();
        },
        async getMembers() {
            try {
                let res;
                if(Alpine.store('adminStore').isAdmin){
                    res = await axios.get("/api/members");
                } else {
                    res = await axios.get("/api/members?filter[visibility]=true");
                }
                this.members = res.data.members;
            } catch (e) {
                console.error("Failed to load members ", e);
            }
        },
        async updateMember(id) {
            const data = {
                full_name: this.editForm.fullName,
                reportSubject: this.editForm.reportSubject,
                email: this.editForm.email,
                photo: this.editPhoto,
            };

            const formData = createFormData(data);
            formData.append("_method", "patch");

            try {
                await axios.post(`api/admin/members/${id}`, formData);
                this.clearEditMemberData();
                await this.getMembers();
            } catch (error) {
                if (error.response && error.response.status === 422) {
                    Alpine.store('errorStore').showErrors(error.response.data.errors);
                }
            }
        },
        async toggleVisibility(member) {
            try {
                const res = await axios.post(
                    `api/admin/members/toggle/${member.id}`,
                    null,
                );
                member.visibility = res.data.visible;
            } catch (error) {
                console.error("Failed to toggle visibility:", error);
            }
        },
        async deleteMember(id) {
            try {
                await axios.delete(`api/admin/members/${id}`);
                await this.getMembers();
            } catch (e) {
                console.error("Failed to delete member", e);
            }
        }
    }))
});
