
import Alpine from 'alpinejs';

Alpine.data('kioskClock', () => {
    const timeFormat = new Intl.DateTimeFormat('en-PH', {
        timeZone: 'Asia/Manila',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: true,
    });

    const dateFormat = new Intl.DateTimeFormat('en-PH', {
        timeZone: 'Asia/Manila',
        dateStyle: 'full',
    });

    return {
        clock: '',
        date: '',
        clockTimer: null,
        visitStep: 1,

        init() {
            this.updateClock();
            this.clockTimer = setInterval(
                () => this.updateClock(), 1000
            );
        },

        destroy() {
            clearInterval(this.clockTimer);
        },

        updateClock() {
            const now = new Date();
            this.clock = timeFormat.format(now);
            this.date = dateFormat.format(now);
        },
    };
});

Alpine.data('studentCheckIn', () => ({
    studentId: '',
    message: '',
    loading: false,
    verified: false,
    student: null,
    visitToken: '',
    purpose: '',
    concernId: '',
    concernName: '',
    requiresDetails: false,
    details: '',
    successMessage: '',
    successTimer: null,

    get reviewing() {
        return this.purpose === 'computer' || (this.purpose === 'uconnect' && !!this.concernId);
    },

    get step() {
        if (this.successMessage) {
            return 3;
        }

        if (!this.verified) {
            return 1;
        }

        return this.reviewing ? 3 : 2;
    },

    async post(url, payload) {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': this.$root.dataset.csrf,
            },
            body: JSON.stringify(payload),
        });

        return { response, data: await response.json() };
    },

    async checkStudentId() {
        const idNumber = this.studentId.trim();

        if (!idNumber || this.loading) {
            return;
        }

        this.loading = true;
        this.message = '';
        this.successMessage = '';
        this.verified = false;
        this.student = null;

        try {
            const { response, data } = await this.post(this.$root.dataset.lookupUrl, {
                id_number: idNumber,
                location_slug: this.$root.dataset.locationSlug,
            });

            if (!response.ok || !data.success) {
                this.message = data.message ||
                    'Unable to verify Student ID.';
                return;
            }

            if (!data.student) {
                this.message =
                    'Student information was not returned.';
                return;
            }

            this.student = data.student;
            this.visitToken = data.visit_token;
            this.verified = true;

        } catch (error) {
            this.message =
                'Unable to connect to the verification service. Please try again.';
        } finally {
            this.loading = false;
        }
    },

    async confirmVisit() {
        if (this.loading || !this.reviewing) {
            return;
        }

        this.message = '';
        this.loading = true;

        try {
            const { response, data } = await this.post(this.$root.dataset.visitUrl, {
                visit_token: this.visitToken,
                purpose: this.purpose,
                concern_category_id: this.purpose === 'uconnect' ? this.concernId : null,
                details: this.purpose === 'uconnect' ? this.details : null,
            });

            if (response.status === 409) {
                this.resetStudent();
            }

            if (response.status !== 201) {
                this.message = data.message || 'Unable to record your visit. Please try again.';
                return;
            }

            this.resetStudent();
            this.successMessage = data.message || 'Visit recorded successfully.';
            this.$nextTick(() => this.$refs.checkInTitle.focus());
            this.successTimer = setTimeout(() => this.startNextVisit(), 3000);
        } catch {
            this.message = 'Unable to record your visit. Please try again.';
        } finally {
            this.loading = false;
        }
    },

    selectConcern({ concernId, concernName, requiresDetails }) {
        this.concernId = concernId;
        this.concernName = concernName;
        this.requiresDetails = requiresDetails === '1';
        this.$nextTick(() => {
            const target = this.requiresDetails ? this.$refs.visitDetails : this.$refs.confirmVisit;
            target?.focus();
        });
    },

    startNextVisit() {
        clearTimeout(this.successTimer);
        this.successTimer = null;
        this.successMessage = '';
        this.$nextTick(() => this.$refs.studentIdInput.focus());
    },

    destroy() {
        clearTimeout(this.successTimer);
    },

    selectPurpose(purpose) {
        this.message = '';
        this.purpose = purpose;
        this.concernId = '';
        this.concernName = '';
        this.requiresDetails = false;
        this.details = '';
    },

    resetStudent() {
        this.studentId = '';
        this.student = null;
        this.verified = false;
        this.visitToken = '';
        this.selectPurpose('');
    },
}));

Alpine.start();
