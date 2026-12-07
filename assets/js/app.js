// Japan Surplus - Main JS

// Flash messages auto-hide
document.addEventListener('DOMContentLoaded', function () {
    const alerts = document.querySelectorAll('.auto-dismiss');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 4000);
    });

    // Admin sidebar toggle on mobile
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('adminSidebar');
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function () {
            sidebar.classList.toggle('show');
        });
    }
});

// Cart quantity update helper
function updateCartQty(itemId, qty) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'cart.php';

    const idInput = document.createElement('input');
    idInput.name = 'item_id';
    idInput.value = itemId;

    const qtyInput = document.createElement('input');
    qtyInput.name = 'qty';
    qtyInput.value = qty;

    const actionInput = document.createElement('input');
    actionInput.name = 'action';
    actionInput.value = 'update';

    form.appendChild(idInput);
    form.appendChild(qtyInput);
    form.appendChild(actionInput);
    document.body.appendChild(form);
    form.submit();
}

// Confirm delete
function confirmDelete(msg) {
    return confirm(msg || 'Are you sure you want to delete this item?');
}

// Image preview on upload
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    if (!preview) return;
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
