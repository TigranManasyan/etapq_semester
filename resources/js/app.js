import $ from 'jquery';
import 'bootstrap';
import Swal from 'sweetalert2';
import './echo';
import './notifications';

window.$ = window.jQuery = $;
window.Swal = Swal;

// Configure default AJAX with CSRF + JSON.
const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
$.ajaxSetup({
    headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
});

// Shared toast helper.
window.toast = function (message, icon = 'success') {
    Swal.fire({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2500,
        timerProgressBar: true,
        icon,
        title: message,
    });
};

// Intercept delete forms to show SweetAlert confirm before submitting.
document.addEventListener('submit', function (e) {
    const form = e.target;
    if (! form.classList.contains('js-delete')) return;
    if (form.dataset.confirmed === '1') return;

    e.preventDefault();
    Swal.fire({
        title: 'Համոզված եք, որ ցանկում եք ջնջել?',
        text: 'Ջնջման դեպքում այն հնարավոր չի վերականգնել',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Այո, ջնջել',
        confirmButtonColor: '#dc3545',
    }).then(function (res) {
        if (res.isConfirmed) {
            form.dataset.confirmed = '1';
            form.submit();
        }
    });
});

// Display flashed status as a toast on load.
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.alert.alert-success').forEach(function (el) {
        // Already rendered inline; nothing extra needed.
    });
});
