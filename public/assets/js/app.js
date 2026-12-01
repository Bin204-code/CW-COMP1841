/**
 * Greenwich Student Q&A Platform - Main Application JavaScript (app.js)
 * Gom tất cả xử lý JavaScript tùy chỉnh của dự án vào 1 file duy nhất.
 */

document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    // 1. Kiểm tra hợp lệ Form (Bootstrap Form Validation)
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

    // 2. Xác nhận khi thực hiện xóa (Confirm Delete Alert)
    const deleteButtons = document.querySelectorAll('.btn-confirm-delete');
    deleteButtons.forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            if (!confirm('Bạn có chắc chắn muốn xóa mục này không? Hành động này không thể hoàn tác.')) {
                e.preventDefault();
            }
        });
    });

    // 3. Tự động ẩn thông báo Flash Message sau 4 giây
    const alertElements = document.querySelectorAll('.alert-dismissible');
    alertElements.forEach(function (alert) {
        setTimeout(function () {
            if (typeof bootstrap !== 'undefined' && bootstrap.Alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        }, 4000);
    });
});
