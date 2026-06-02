import Alpine from 'alpinejs';
import axios from 'axios';

window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    const i18n = window.appTranslations || {};
    const labels = {
        edit: i18n.edit || 'Edit',
        delete: i18n.delete || 'Delete',
        cancel: i18n.cancel || 'Cancel',
        cancelAppointment: i18n.cancel_appointment || 'Cancel appointment',
        noResults: i18n.appointments_not_found || 'No appointments found.',
        loadError: i18n.appointments_load_error || 'Unable to load appointments. Please try again.',
        deleteConfirmationTemplate: i18n.delete_confirmation || 'Are you sure you want to delete this appointment #:id?',
    };
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const searchInput = document.getElementById('search');
    const searchBtn = document.getElementById('searchBtn');
    const tableBody = document.getElementById('table-body');
    const quickAddDialog = document.getElementById('quickAddDialog');
    const openQuickAddDialog = document.getElementById('openQuickAddDialog');
    const closeQuickAddDialog = document.getElementById('closeQuickAddDialog');
    const deleteDialog = document.getElementById('deleteAppointmentDialog');
    const closeDeleteDialog = document.getElementById('closeDeleteDialog');
    const deleteAppointmentForm = document.getElementById('deleteAppointmentForm');
    const deleteDialogText = document.getElementById('deleteDialogText');

    if (!searchInput || !tableBody) return;

    let debounceTimeout = null;

    function renderAppointments(appointments) {
        if (!appointments.length) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center">${labels.noResults}</td>
                </tr>
            `;
            return;
        }

        tableBody.innerHTML = appointments.map(appointment => `
            <tr>
                <td>${appointment.id}</td>
                <td>${appointment.user?.name ?? ''}</td>
                <td>${appointment.service?.name ?? ''}</td>
                <td>${appointment.appointment_date}</td>
                <td>${appointment.status}</td>
                <td>
                    <a href="/appointments/${appointment.id}/edit" class="btn btn-warning btn-sm">${labels.edit}</a>
                    <form action="/appointments/${appointment.id}/cancel" method="POST" class="d-inline">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="_method" value="PATCH">
                        <button
                            type="submit"
                            class="btn btn-secondary btn-sm"
                            title="${labels.cancelAppointment}"
                            ${appointment.status === 'cancelled' ? 'disabled' : ''}
                        >
                            ${labels.cancel}
                        </button>
                    </form>
                    <button type="button" class="btn btn-danger btn-sm js-open-delete-dialog" data-appointment-id="${appointment.id}">
                        ${labels.delete}
                    </button>
                </td>
            </tr>
        `).join('');

        bindDeleteDialogButtons();
    }

    function bindDeleteDialogButtons() {
        document.querySelectorAll('.js-open-delete-dialog').forEach((button) => {
            button.onclick = () => {
                const appointmentId = button.dataset.appointmentId;
                if (!deleteAppointmentForm || !deleteDialog || !deleteDialogText) return;

                deleteAppointmentForm.action = `/appointments/${appointmentId}`;
                deleteDialogText.textContent = labels.deleteConfirmationTemplate.replace(':id', appointmentId);
                deleteDialog.showModal();
            };
        });
    }

    function performSearch() {
        axios.get('/search-appointments', {
            params: {
                search: searchInput.value.trim()
            }
        })
        .then(response => {
            renderAppointments(response.data);
        })
        .catch(() => {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center text-danger">${labels.loadError}</td>
                </tr>
            `;
        });
    }

    searchInput.addEventListener('keyup', () => {
        clearTimeout(debounceTimeout);
        debounceTimeout = setTimeout(performSearch, 250);
    });

    if (searchBtn) {
        searchBtn.addEventListener('click', performSearch);
    }

    bindDeleteDialogButtons();

    if (openQuickAddDialog && quickAddDialog) {
        openQuickAddDialog.onclick = () => quickAddDialog.showModal();
    }

    if (closeQuickAddDialog && quickAddDialog) {
        closeQuickAddDialog.onclick = () => quickAddDialog.close();
    }

    if (closeDeleteDialog && deleteDialog) {
        closeDeleteDialog.onclick = () => deleteDialog.close();
    }

    if (quickAddDialog) {
        quickAddDialog.addEventListener('click', (event) => {
            const rect = quickAddDialog.getBoundingClientRect();
            const isOutside = (
                event.clientX < rect.left ||
                event.clientX > rect.right ||
                event.clientY < rect.top ||
                event.clientY > rect.bottom
            );
            if (isOutside) quickAddDialog.close();
        });
    }

    if (deleteDialog) {
        deleteDialog.addEventListener('click', (event) => {
            const rect = deleteDialog.getBoundingClientRect();
            const isOutside = (
                event.clientX < rect.left ||
                event.clientX > rect.right ||
                event.clientY < rect.top ||
                event.clientY > rect.bottom
            );
            if (isOutside) deleteDialog.close();
        });
    }

});