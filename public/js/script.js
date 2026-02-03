// Custom Confirmation Modal Logic (Delete & Restore)

function showModal(url, title, message, buttonText, buttonClass) {
    const modal = document.getElementById('customDeleteModal');
    const modalTitle = modal.querySelector('.modal-title');
    const modalBody = modal.querySelector('.modal-body p');
    const confirmBtn = document.getElementById('confirmDeleteBtn');

    if (modal && confirmBtn) {
        // Update Content
        if (modalTitle) modalTitle.innerText = title;
        if (modalBody) modalBody.innerHTML = message;

        // Update Button
        confirmBtn.innerText = buttonText;
        confirmBtn.className = `btn-modal ${buttonClass}`; // Reset classes
        confirmBtn.setAttribute('href', url);

        // Show Modal
        modal.style.display = 'flex';
        setTimeout(() => {
            modal.classList.add('active');
        }, 10);
    }
}

function showDeleteModal(deleteUrl) {
    showModal(
        deleteUrl,
        'Konfirmasi Hapus Permanen',
        '<strong>PERINGATAN:</strong> Data yang dihapus tidak dapat dikembalikan lagi. Apakah Anda yakin ingin melanjutkan penghapusan secara permanen?',
        'Delete Permanently',
        'btn-modal-confirm'
    );
}

function showRestoreModal(restoreUrl) {
    showModal(
        restoreUrl,
        'Konfirmasi Restore',
        'Apakah Anda yakin ingin mengembalikan data ini?',
        'Restore Data',
        'btn-success-custom' // We might need to add this class to style/css or reuse existing
    );
}

function closeDeleteModal() {
    const modal = document.getElementById('customDeleteModal');
    if (modal) {
        modal.classList.remove('active');
        setTimeout(() => {
            modal.style.display = 'none';
        }, 300);
    }
}

// Close modal when clicking outside
window.onclick = function (event) {
    const modal = document.getElementById('customDeleteModal');
    if (event.target == modal) {
        closeDeleteModal();
    }
}
