import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('visitLogDetails', () => ({
    visit: null,
    student: null,
    studentMessage: '',
    error: '',
    loading: false,
    request: null,

    async openVisit(url) {
        this.request?.abort();
        const request = new AbortController();
        this.request = request;
        this.visit = null;
        this.student = null;
        this.studentMessage = '';
        this.error = '';
        this.loading = true;
        this.$dispatch('open-modal', 'visit-details');

        try {
            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
                signal: request.signal,
            });

            if (!response.ok) {
                throw new Error('Visit details are unavailable.');
            }

            const data = await response.json();
            if (!request.signal.aborted) {
                this.visit = data.visit;
                this.student = data.student;
                this.studentMessage = data.student_message;
            }
        } catch {
            if (!request.signal.aborted) {
                this.error = 'Unable to load the visit details. Please try again.';
            }
        } finally {
            if (!request.signal.aborted) {
                this.loading = false;
            }
        }
    },

    destroy() {
        this.request?.abort();
    },
}));

Alpine.start();
