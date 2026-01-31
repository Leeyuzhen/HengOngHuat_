/**
 * Admin Manage Products - modal open/edit/close (external JS)
 */
(function () {
    function openModal() {
        document.getElementById('modalTitle').textContent = 'New Package';
        document.querySelector('#productModal form').reset();
        document.getElementById('fId').value = '';
        document.getElementById('fImage').removeAttribute('required');
        document.getElementById('productModal').style.display = 'flex';
    }

    function editPkg(p) {
        document.getElementById('modalTitle').textContent = 'Edit Package';
        document.getElementById('fId').value = p.id;
        document.getElementById('fTitle').value = p.title;
        document.getElementById('fPrice').value = p.price;
        document.getElementById('fCulture').value = p.culture || '';
        document.getElementById('fVenue').value = p.venue || 'indoor';
        document.getElementById('fGuestSize').value = p.guest_size || p.guestSize || 'medium';
        document.getElementById('fFeatures').value = (Array.isArray(p.features) ? p.features : []).join('\n');
        document.getElementById('fImage').removeAttribute('required');
        document.getElementById('productModal').style.display = 'flex';
    }

    function closeModal() {
        document.getElementById('productModal').style.display = 'none';
    }

    window.openModal = openModal;
    window.closeModal = closeModal;
    window.editPkg = editPkg;
})();
