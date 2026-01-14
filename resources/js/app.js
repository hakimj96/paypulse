import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

// PayPulse Alpine components
Alpine.data('dropdown', () => ({
    open: false,
    toggle() {
        this.open = !this.open;
    },
    close() {
        this.open = false;
    }
}));

Alpine.data('modal', () => ({
    show: false,
    open() {
        this.show = true;
    },
    close() {
        this.show = false;
    }
}));

Alpine.data('toast', () => ({
    toasts: [],
    add(message, type = 'success', timeout = 3000) {
        const id = Date.now();
        this.toasts.push({ id, message, type });
        setTimeout(() => {
            this.remove(id);
        }, timeout);
    },
    remove(id) {
        this.toasts = this.toasts.filter(t => t.id !== id);
    }
}));

// Real-time updates component
Alpine.data('realtime', (organizationId) => ({
    connected: false,
    notifications: [],

    init() {
        if (!window.Echo) {
            console.log('Echo not initialized - real-time updates disabled');
            return;
        }

        window.Echo.private(`organization.${organizationId}`)
            .listen('.monitor.checked', (e) => {
                this.handleMonitorChecked(e);
            })
            .listen('.incident.created', (e) => {
                this.handleIncidentCreated(e);
            })
            .listen('.incident.resolved', (e) => {
                this.handleIncidentResolved(e);
            });

        this.connected = true;
    },

    handleMonitorChecked(event) {
        // Dispatch custom event for components that need to update
        window.dispatchEvent(new CustomEvent('monitor-checked', { detail: event }));

        // Update any visible monitor status indicators
        this.updateMonitorStatus(event.monitor_id, event.status, event.response_time_ms);
    },

    handleIncidentCreated(event) {
        // Show notification
        this.showNotification({
            type: 'error',
            title: 'New Incident',
            message: `${event.monitor_name} is ${event.cause}`,
            url: `/incidents/${event.incident_id}`
        });

        // Dispatch custom event
        window.dispatchEvent(new CustomEvent('incident-created', { detail: event }));
    },

    handleIncidentResolved(event) {
        // Show notification
        this.showNotification({
            type: 'success',
            title: 'Incident Resolved',
            message: `${event.monitor_name} is back up`,
            url: `/incidents/${event.incident_id}`
        });

        // Dispatch custom event
        window.dispatchEvent(new CustomEvent('incident-resolved', { detail: event }));
    },

    updateMonitorStatus(monitorId, status, responseTime) {
        // Find and update monitor status badges on the page
        const statusEl = document.querySelector(`[data-monitor-status="${monitorId}"]`);
        if (statusEl) {
            statusEl.className = statusEl.className.replace(/bg-(green|red|yellow|gray)-\d+/g, '');
            const colorMap = {
                'up': 'bg-green-100 text-green-800',
                'down': 'bg-red-100 text-red-800',
                'degraded': 'bg-yellow-100 text-yellow-800'
            };
            statusEl.className += ` ${colorMap[status] || 'bg-gray-100 text-gray-800'}`;
            statusEl.textContent = status.charAt(0).toUpperCase() + status.slice(1);
        }

        // Update response time if displayed
        const responseEl = document.querySelector(`[data-monitor-response="${monitorId}"]`);
        if (responseEl && responseTime) {
            responseEl.textContent = `${responseTime}ms`;
        }
    },

    showNotification(notification) {
        const id = Date.now();
        this.notifications.push({ ...notification, id });

        // Auto-remove after 5 seconds
        setTimeout(() => {
            this.notifications = this.notifications.filter(n => n.id !== id);
        }, 5000);
    },

    dismissNotification(id) {
        this.notifications = this.notifications.filter(n => n.id !== id);
    }
}));

Alpine.data('globalSearch', () => ({
    open: false,
    query: '',
    results: [],
    loading: false,
    selectedIndex: 0,
    debounceTimer: null,

    init() {
        // Listen for keyboard shortcuts
        document.addEventListener('keydown', (e) => {
            // Cmd+K or Ctrl+K to open
            if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
                e.preventDefault();
                this.openSearch();
            }
            // Escape to close
            if (e.key === 'Escape' && this.open) {
                this.close();
            }
        });
    },

    openSearch() {
        this.open = true;
        this.query = '';
        this.results = [];
        this.selectedIndex = 0;
        this.$nextTick(() => {
            this.$refs.searchInput?.focus();
        });
    },

    close() {
        this.open = false;
        this.query = '';
        this.results = [];
    },

    search() {
        clearTimeout(this.debounceTimer);

        if (this.query.length < 2) {
            this.results = [];
            return;
        }

        this.debounceTimer = setTimeout(async () => {
            this.loading = true;
            try {
                const response = await fetch(`/search?q=${encodeURIComponent(this.query)}`);
                const data = await response.json();
                this.results = data.results || [];
                this.selectedIndex = 0;
            } catch (error) {
                console.error('Search error:', error);
                this.results = [];
            } finally {
                this.loading = false;
            }
        }, 300);
    },

    navigate(direction) {
        if (this.results.length === 0) return;

        if (direction === 'down') {
            this.selectedIndex = (this.selectedIndex + 1) % this.results.length;
        } else {
            this.selectedIndex = (this.selectedIndex - 1 + this.results.length) % this.results.length;
        }
    },

    selectResult() {
        if (this.results.length > 0 && this.results[this.selectedIndex]) {
            window.location.href = this.results[this.selectedIndex].url;
        }
    },

    getIcon(type) {
        const icons = {
            monitor: `<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25" />
            </svg>`,
            incident: `<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
            </svg>`,
            status_page: `<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
            </svg>`
        };
        return icons[type] || icons.monitor;
    }
}));

Alpine.start();
