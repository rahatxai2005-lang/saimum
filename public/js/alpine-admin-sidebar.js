document.addEventListener('alpine:init', () => {
    Alpine.data('adminSidebar', () => ({
        open: true,
        toggle() {
            this.open = !this.open;
        }
    }))
});
