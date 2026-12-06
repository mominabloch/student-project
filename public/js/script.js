/**
 * Student Management System - Client-side JavaScript
 * 
 * Features:
 * 1. Auto-dismissing flash alert notifications
 * 2. Dynamic delete confirmation modal population
 * 3. Client-side instant table filtering
 * 4. Date of birth max-date restriction (must be in past)
 * 5. Double-submission prevention
 */

document.addEventListener('DOMContentLoaded', function () {
    
    // =========================================================================
    // 1. Auto-dismiss flash messages after 4 seconds
    // =========================================================================
    const autoDismissAlerts = document.querySelectorAll('.alert-dismissible');
    autoDismissAlerts.forEach(function (alert) {
        setTimeout(function () {
            // Check if bootstrap Alert component is available
            if (typeof bootstrap !== 'undefined' && bootstrap.Alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            } else {
                // Fallback fade out
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }
        }, 4000);
    });

    // =========================================================================
    // 2. Dynamic Delete Confirmation Modal Handler
    // =========================================================================
    const deleteModal = document.getElementById('deleteConfirmModal');
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function (event) {
            // Button that triggered the modal
            const button = event.relatedTarget;
            
            // Extract info from data-* attributes
            const studentId = button.getAttribute('data-student-id');
            const studentName = button.getAttribute('data-student-name');
            const deleteUrl = button.getAttribute('data-delete-url');

            // Update modal content
            const studentNameSpan = deleteModal.querySelector('#modalStudentName');
            const studentIdSpan = deleteModal.querySelector('#modalStudentId');
            const deleteForm = deleteModal.querySelector('#deleteStudentForm');

            if (studentNameSpan) studentNameSpan.textContent = studentName || 'Student';
            if (studentIdSpan) studentIdSpan.textContent = studentId ? `#${studentId}` : '';
            if (deleteForm) deleteForm.setAttribute('action', deleteUrl);
        });
    }

    // =========================================================================
    // 3. Date of Birth restriction: Cannot select future date
    // =========================================================================
    const dobInputs = document.querySelectorAll('input[type="date"][name="dob"]');
    if (dobInputs.length > 0) {
        const today = new Date().toISOString().split('T')[0];
        dobInputs.forEach(input => {
            input.setAttribute('max', today);
        });
    }

    // =========================================================================
    // 4. Client-side Instant Filter for Students Table (Quick Filter)
    // =========================================================================
    const quickFilterInput = document.getElementById('tableQuickFilter');
    if (quickFilterInput) {
        quickFilterInput.addEventListener('keyup', function () {
            const filterText = this.value.toLowerCase().trim();
            const tableRows = document.querySelectorAll('#studentsTable tbody tr');

            tableRows.forEach(function (row) {
                // Ignore the empty-state row if present
                if (row.classList.contains('no-records-row')) return;

                const rowContent = row.textContent.toLowerCase();
                if (rowContent.includes(filterText)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    // =========================================================================
    // 5. Prevent double form submissions
    // =========================================================================
    const forms = document.querySelectorAll('form:not(#deleteStudentForm)');
    forms.forEach(function (form) {
        form.addEventListener('submit', function () {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn && !submitBtn.disabled) {
                // Add a small delay so validation errors can still render
                setTimeout(() => {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Processing...';
                }, 50);
            }
        });
    });

});
