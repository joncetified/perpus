/* =========================================
   GLOBAL HELPER & VARIABLES
   ========================================= */

// --- VARIABEL MODAL ---
let modal, modalForm, modalTitle, methodContainer;
let inputBookId, inputJumlah, inputTanggal; // Data Masuk
let bookModal, bookForm, bookTitle, bookMethod; // Data Buku
let inpB_Judul, inpB_Penulis, inpB_Penerbit, inpB_Tahun, inpB_Stok, inpB_Kategori; // Input Buku
let loanModal, loanForm, loanTitle, loanMethod; // Peminjaman
let inpL_Book, inpL_User, inpL_Pinjam, inpL_Kembali, inpL_Status; // Input Peminjaman
let userModal, userForm, userTitle, userMethod; // User
let inpU_Name, inpU_Email, inpU_Password, inpU_Level, passHint; // Input User

// --- VARIABEL LAPORAN & PAGINATION ---
let currentPage = 1;
const rowsPerPage = 5; // JUMLAH BARIS PER HALAMAN (Ganti angka ini sesuka hati)
let filteredRows = []; // Penampung data hasil filter

// Fungsi Tampilkan Pesan
function showModal(message, isSuccess = false) {
    const popupModal = document.getElementById("popupModal");
    const modalText = document.getElementById("modalText");
    if (popupModal && modalText) {
        modalText.innerText = message;
        popupModal.style.display = "flex";

        // Auto close after 3 seconds for success messages
        if (isSuccess) {
            setTimeout(() => {
                popupModal.style.display = "none";
            }, 3000);
        }
    }
}

// --- GLOBAL MODAL LOGIC (New Design) ---
window.closeGlobalModal = function () {
    const modal = document.getElementById('globalModal');
    if (modal) {
        modal.classList.remove('active');
        setTimeout(() => { modal.style.display = 'none'; }, 200);
    }
}

// Close modal on outside click
window.addEventListener('click', function (event) {
    const modal = document.getElementById('globalModal');
    if (event.target == modal) {
        closeGlobalModal();
    }
});

// Unified Confirmation Function
window.showConfirmation = function (title, message, btnText, btnColorClass, callbackOrUrl) {
    const modal = document.getElementById('globalModal');
    const titleEl = document.getElementById('globalModalTitle');
    const msgEl = document.getElementById('globalModalMessage');
    const btnEl = document.getElementById('globalConfirmBtn');

    if (!modal) return;

    if (titleEl) titleEl.innerText = title;
    if (msgEl) msgEl.innerHTML = message;

    if (btnEl) {
        btnEl.innerText = btnText;
        // Reset classes and add specific ones
        btnEl.className = 'btn-modal ' + (btnColorClass || 'btn-modal-confirm');

        // Handle Callback or URL
        btnEl.onclick = null; // Clear previous click handlers
        btnEl.removeAttribute('href');

        if (typeof callbackOrUrl === 'function') {
            btnEl.onclick = function (e) {
                e.preventDefault();
                callbackOrUrl();
                closeGlobalModal();
            };
        } else if (typeof callbackOrUrl === 'string') {
            btnEl.href = callbackOrUrl;
            btnEl.onclick = function () {
                // Allow default link behavior
                setTimeout(closeGlobalModal, 100);
            };
        }
    }

    modal.style.display = 'flex';
    setTimeout(() => { modal.classList.add('active'); }, 10);
}

// 1. Delete Confirmation
window.confirmDelete = function (url, itemName) {
    showConfirmation(
        'Konfirmasi Hapus',
        `Apakah Anda yakin ingin menghapus <strong>${itemName}</strong>?`,
        'Hapus',
        'btn-modal-confirm',
        url
    );
}

// 2. Reset Password Confirmation
window.confirmReset = function (url, userName) {
    showConfirmation(
        'Konfirmasi Reset Password',
        `Reset password user <strong>${userName}</strong> menjadi default (12345678)?`,
        'Reset Password',
        'btn-primary-custom', // Use blue/primary for reset
        url
    );
}

// 3. Edit Confirmation (Optional/If used)
window.confirmEdit = function (message, callback) {
    showConfirmation(
        'Konfirmasi Edit',
        message,
        'Lanjutkan',
        'btn-warning-custom',
        callback
    );
}

// Helper function to safely get element
function getElement(id) {
    return document.getElementById(id);
}

// Helper function to safely set value
function setValue(element, value) {
    if (element) {
        element.value = value || "";
    }
}

/* =========================================
   1. LOGIC MODAL DATA MASUK (CRUD)
   ========================================= */
function initModalElements() {
    if (!modal) {
        modal = getElement('dataModal');
        modalForm = getElement('modalForm');
        modalTitle = getElement('modalTitle');
        methodContainer = getElement('methodInputContainer');
        inputBookId = getElement('inputBookId');
        inputJumlah = getElement('inputJumlah');
        inputTanggal = getElement('inputTanggal');
    }
}

window.openAddModal = function () {
    initModalElements();
    if (!modal) return;

    if (modalForm) {
        modalForm.reset();
        modalForm.action = "/datamasuk/store";
    }
    if (modalTitle) modalTitle.innerText = "Tambah Data Masuk";
    if (methodContainer) methodContainer.innerHTML = "";

    modal.style.display = 'flex';
}

window.openEditModal = function (button) {
    initModalElements();
    if (!modal) return;

    const id = button.getAttribute('data-id');

    setValue(inputBookId, button.getAttribute('data-book_id'));
    setValue(inputJumlah, button.getAttribute('data-jumlah'));
    setValue(inputTanggal, button.getAttribute('data-tanggal'));

    if (modalForm) modalForm.action = "/datamasuk/update/" + id;
    if (modalTitle) modalTitle.innerText = "Edit Data Masuk";
    if (methodContainer) methodContainer.innerHTML = '<input type="hidden" name="_method" value="PUT">';

    modal.style.display = 'flex';
}

window.closeModal = function () {
    initModalElements();
    if (modal) modal.style.display = 'none';
}

/* =========================================
   2. LOGIC MODAL DATA BUKU
   ========================================= */
function initBookElements() {
    if (!bookModal) {
        bookModal = getElement('bookModal');
        bookForm = getElement('bookModalForm');
        bookTitle = getElement('bookModalTitle');
        bookMethod = getElement('bookMethodContainer');
        inpB_Judul = getElement('bookJudul');
        inpB_Penulis = getElement('bookPenulis');
        inpB_Penerbit = getElement('bookPenerbit');
        inpB_Tahun = getElement('bookTahun');
        inpB_Stok = getElement('bookStok');
        inpB_Kategori = getElement('bookKategori');
    }
}

window.openAddBookModal = function () {
    initBookElements();
    if (!bookModal) return;

    if (bookForm) {
        bookForm.reset();
        bookForm.action = "/databuku/store";
    }
    if (bookTitle) bookTitle.innerText = "Tambah Buku Baru";
    if (bookMethod) bookMethod.innerHTML = "";

    bookModal.style.display = 'flex';
}

window.openEditBookModal = function (button) {
    if (!button) {
        return;
    }

    initBookElements();
    if (!bookModal) {
        return;
    }

    const id = button.getAttribute('data-id');

    setValue(inpB_Judul, button.getAttribute('data-judul'));
    setValue(inpB_Penulis, button.getAttribute('data-penulis'));
    setValue(inpB_Penerbit, button.getAttribute('data-penerbit'));
    setValue(inpB_Tahun, button.getAttribute('data-tahun'));
    setValue(inpB_Stok, button.getAttribute('data-stok'));
    setValue(inpB_Kategori, button.getAttribute('data-kategori_id'));

    if (bookForm) bookForm.action = "/databuku/update/" + id;
    if (bookTitle) bookTitle.innerText = "Edit Data Buku";
    if (bookMethod) bookMethod.innerHTML = "";

    bookModal.style.display = 'flex';
}

window.closeBookModal = function () {
    initBookElements();
    if (bookModal) bookModal.style.display = 'none';
}

// Setup bookForm submit listener and edit button listeners
document.addEventListener('DOMContentLoaded', function () {
    const bookFormEl = document.getElementById('bookModalForm');
    if (bookFormEl) {
        bookFormEl.addEventListener('submit', function (e) {
            // Form will submit normally to the action URL set by openEditBookModal or openAddBookModal
            // This ensures the form submits when you click Simpan button in the modal
        });
    }

    // Add click listeners to edit book buttons
    document.querySelectorAll('.btn-edit-book').forEach(button => {
        button.addEventListener('click', function () {
            const judul = this.getAttribute('data-judul');
            confirmEdit(`Edit buku ${judul}?`, () => {
                openEditBookModal(this);
            });
        });
    });

    // Add click listeners to edit user buttons
    document.querySelectorAll('.btn-edit-user').forEach(button => {
        button.addEventListener('click', function () {
            const name = this.getAttribute('data-name');
            confirmEdit(`Edit user ${name}?`, () => {
                openEditUserModal(this);
            });
        });
    });
});

/* =========================================
   3. LOGIC MODAL DATA PEMINJAMAN
   ========================================= */
function initLoanElements() {
    if (!loanModal) {
        loanModal = getElement('loanModal');
        loanForm = getElement('loanModalForm');
        loanTitle = getElement('loanModalTitle');
        loanMethod = getElement('loanMethodContainer');
        inpL_Book = getElement('loanBookId');
        inpL_User = getElement('loanUserId');
        inpL_Pinjam = getElement('loanTglPinjam');
        inpL_Kembali = getElement('loanTglKembali');
        inpL_Status = getElement('loanStatus');
    }
}

window.openAddLoanModal = function () {
    initLoanElements();
    if (!loanModal) return;

    if (loanForm) {
        loanForm.reset();
        loanForm.action = "/peminjaman/store";
    }
    if (loanTitle) loanTitle.innerText = "Tambah Peminjaman";
    if (loanMethod) loanMethod.innerHTML = "";

    loanModal.style.display = 'flex';
}

window.openEditLoanModal = function (button) {
    initLoanElements();
    if (!loanModal) return;

    const id = button.getAttribute('data-id');

    setValue(inpL_Book, button.getAttribute('data-book_id'));
    setValue(inpL_User, button.getAttribute('data-user_id'));
    setValue(inpL_Pinjam, button.getAttribute('data-tanggal_pinjam'));
    setValue(inpL_Kembali, button.getAttribute('data-tanggal_kembali'));
    setValue(inpL_Status, button.getAttribute('data-status'));

    if (loanForm) loanForm.action = "/peminjaman/update"; // route expects POST to /peminjaman/update
    if (loanTitle) loanTitle.innerText = "Edit Peminjaman";
    // Include the id as a hidden input; do NOT add _method here (route accepts POST)
    if (loanMethod) loanMethod.innerHTML = '<input type="hidden" name="id" value="' + id + '">';

    loanModal.style.display = 'flex';
}

window.closeLoanModal = function () {
    initLoanElements();
    if (loanModal) loanModal.style.display = 'none';
}

/* =========================================
   4. LOGIC MODAL DATA USER
   ========================================= */
function initUserElements() {
    if (!userModal) {
        userModal = getElement('userModal');
        userForm = getElement('userModalForm');
        userTitle = getElement('userModalTitle');
        userMethod = getElement('userMethodContainer');
        inpU_Name = getElement('userName');
        inpU_Email = getElement('userEmail');
        inpU_Password = getElement('userPassword');
        inpU_Level = getElement('userLevel');
        inpU_JenisKelamin = getElement('userJenisKelamin');
        passHint = getElement('passwordHint');
    }
}

window.openAddUserModal = function () {
    initUserElements();
    if (!userModal) return;

    if (userForm) {
        userForm.reset();
        userForm.action = "/datauser/store";
    }
    if (userTitle) userTitle.innerText = "Tambah User Baru";
    if (userMethod) userMethod.innerHTML = "";
    if (inpU_Password) inpU_Password.required = true;
    if (passHint) passHint.style.display = 'none';

    userModal.style.display = 'flex';
}

window.openEditUserModal = function (button) {
    initUserElements();
    if (!userModal) return;

    const id = button.getAttribute('data-id');

    setValue(inpU_Name, button.getAttribute('data-name'));
    setValue(inpU_Email, button.getAttribute('data-email'));
    setValue(inpU_JenisKelamin, button.getAttribute('data-jenis_kelamin'));
    setValue(inpU_Level, button.getAttribute('data-level_id'));

    if (inpU_Password) {
        inpU_Password.value = "";
        inpU_Password.required = false;
    }
    if (passHint) passHint.style.display = 'block';
    if (userForm) userForm.action = "/datauser/update/" + id;
    if (userTitle) userTitle.innerText = "Edit Data User";
    if (userMethod) userMethod.innerHTML = "";

    userModal.style.display = 'flex';
}

window.closeUserModal = function () {
    initUserElements();
    if (userModal) userModal.style.display = 'none';
}

/* =========================================
   5. LOGIC FILTER, PRINT, EXCEL & PAGINATION (THE KING'S REQUEST) 
   ========================================= */

// Fungsi untuk menyiapkan Pagination di HTML
function setupPaginationHTML() {
    const table = getElement('tableLaporan');
    if (!table) return;

    // Cek apakah pagination container sudah ada, kalau belum buat baru
    let pagContainer = getElement('paginationContainer');
    if (!pagContainer) {
        pagContainer = document.createElement('div');
        pagContainer.id = 'paginationContainer';
        pagContainer.style.cssText = "display: flex; justify-content: center; align-items: center; gap: 10px; margin-top: 20px;";

        // Insert setelah tabel
        if (table.parentElement) {
            table.parentElement.appendChild(pagContainer);
        }
    }

    // Simpan semua baris tabel ke variabel global saat pertama kali load
    const tbody = table.getElementsByTagName('tbody')[0];
    if (tbody) {
        const rows = tbody.getElementsByTagName('tr');
        // Ubah HTMLCollection jadi Array biar enak diolah
        filteredRows = Array.from(rows);
    }
}

function renderTablePartition() {
    const table = getElement('tableLaporan');
    if (!table) return;

    const tbody = table.getElementsByTagName('tbody')[0];
    if (!tbody) return;

    const allRows = Array.from(tbody.getElementsByTagName('tr'));

    // Hide all rows first
    allRows.forEach(row => row.style.display = 'none');

    // Calculate which rows to show
    const startIndex = (currentPage - 1) * rowsPerPage;
    const endIndex = startIndex + rowsPerPage;
    const rowsToShow = filteredRows.slice(startIndex, endIndex);

    // Show only the rows for current page
    rowsToShow.forEach(row => {
        row.style.display = '';
    });

    renderPaginationControls();
}

function renderPaginationControls() {
    const pagContainer = getElement('paginationContainer');
    if (!pagContainer) return;

    const totalPages = Math.ceil(filteredRows.length / rowsPerPage);

    // Jangan tampilkan pagination kalau data kosong atau cuma 1 halaman
    if (totalPages <= 1) {
        pagContainer.innerHTML = '';
        return;
    }

    let html = '';

    // Tombol Previous
    if (currentPage > 1) {
        html += `<button onclick="changePage(${currentPage - 1})" class="btn-custom" style="padding: 5px 10px; background: #374151; color: white; border: none; border-radius: 4px; cursor: pointer;">&laquo; Prev</button>`;
    }

    // Info Halaman
    html += `<span style="color: white; font-size: 0.9rem;">Page ${currentPage} of ${totalPages}</span>`;

    // Tombol Next
    if (currentPage < totalPages) {
        html += `<button onclick="changePage(${currentPage + 1})" class="btn-custom" style="padding: 5px 10px; background: #374151; color: white; border: none; border-radius: 4px; cursor: pointer;">Next &raquo;</button>`;
    }

    pagContainer.innerHTML = html;
}

// Fungsi Ganti Halaman (Dipanggil tombol Next/Prev)
window.changePage = function (page) {
    currentPage = page;
    renderTablePartition();

    // Scroll to table for better UX
    const table = getElement('tableLaporan');
    if (table) {
        table.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

// Fungsi Filter Utama (Tanggal) + Update Link Export
window.filterTableByDate = function () {
    const filterDateEl = getElement('filterDate');
    const filterFrom = getElement('filterFrom');
    const filterTo = getElement('filterTo');
    const table = getElement('tableLaporan');

    if (!table) return;

    // If this page has a single date picker (laporan masuk), prefer it.
    const singleDateVal = filterDateEl ? filterDateEl.value : '';
    const fromDateVal = filterFrom && !filterDateEl ? filterFrom.value : singleDateVal;
    const toDateVal = filterTo && !filterDateEl ? filterTo.value : singleDateVal;

    const tbody = table.getElementsByTagName('tbody')[0];
    if (!tbody) return;

    const allRows = Array.from(tbody.getElementsByTagName('tr'));

    // Update URL Export Buttons (pass date as both from/to when using single picker)
    updateExportLinks(fromDateVal, toDateVal);

    // Filter Logic
    const hasDate = allRows.some(row => row.getElementsByClassName('tgl-pinjam').length > 0);
    if (!hasDate) {
        filteredRows = allRows;
    } else if (!fromDateVal && !toDateVal) {
        // No filter applied
        filteredRows = allRows;
    } else if (filterDateEl) {
        // Single-date exact-match filtering
        filteredRows = allRows.filter(row => {
            const dateCell = row.getElementsByClassName('tgl-pinjam')[0];
            if (!dateCell) return false;
            const rowDateStr = dateCell.textContent.trim();

            // Normalize to YYYY-MM-DD when possible
            let normalized = rowDateStr;
            const d = new Date(rowDateStr);
            if (!isNaN(d)) {
                normalized = d.toISOString().slice(0, 10);
            } else {
                normalized = rowDateStr.slice(0, 10);
            }

            return normalized === singleDateVal;
        });
    } else {
        // Range filtering (for pages with two inputs)
        filteredRows = allRows.filter(row => {
            const dateCell = row.getElementsByClassName('tgl-pinjam')[0];
            if (!dateCell) return false;

            const rowDateStr = dateCell.textContent.trim();
            // Normalize
            let normalized = rowDateStr;
            const d = new Date(rowDateStr);
            if (!isNaN(d)) normalized = d.toISOString().slice(0, 10);

            if (fromDateVal && normalized < fromDateVal) return false;
            if (toDateVal && normalized > toDateVal) return false;
            return true;
        });
    }

    // Reset ke halaman 1 setiap kali filter berubah
    currentPage = 1;

    // Tampilkan pesan kosong jika tidak ada data
    const noDataMsg = getElement('noDataMessage');
    const pagContainer = getElement('paginationContainer');

    if (filteredRows.length === 0) {
        if (noDataMsg) noDataMsg.style.display = "block";
        table.style.display = "none";
        if (pagContainer) pagContainer.innerHTML = '';
    } else {
        if (noDataMsg) noDataMsg.style.display = "none";
        table.style.display = "table";
        renderTablePartition(); // Panggil fungsi pagination
    }
}

window.resetFilter = function () {
    const filterDate = getElement('filterDate');
    const filterFrom = getElement('filterFrom');
    const filterTo = getElement('filterTo');
    const table = getElement('tableLaporan');
    const noDataMsg = getElement('noDataMessage');

    // Clear whichever inputs exist on the page
    if (filterDate) filterDate.value = "";
    if (filterFrom) filterFrom.value = "";
    if (filterTo) filterTo.value = "";

    // Reset filteredRows ke semua baris lagi
    if (table) {
        const tbody = table.getElementsByTagName('tbody')[0];
        if (tbody) {
            filteredRows = Array.from(tbody.getElementsByTagName('tr'));
        }

        if (noDataMsg) noDataMsg.style.display = "none";
        table.style.display = "table";

        currentPage = 1;
        renderTablePartition();
        updateExportLinks("", "");
    }
}

function updateExportLinks(from, to) {
    const btnPrint = getElement('btnPrint');
    const btnPdf = getElement('btnPdf');
    const btnExcel = getElement('btnExcel');

    const updateLink = (btn) => {
        if (!btn) return;
        const baseUrl = btn.getAttribute('data-base-url');

        let params = [];
        if (from) params.push(`from=${from}`);
        if (to) params.push(`to=${to}`);

        if (params.length > 0) {
            btn.href = `${baseUrl}?${params.join('&')}`;
        } else {
            btn.href = baseUrl;
        }
    };

    updateLink(btnPrint);
    updateLink(btnPdf);
    updateLink(btnExcel);
}


/* =========================================
   6. EVENT LISTENERS (ON LOAD)
   ========================================= */

document.addEventListener('DOMContentLoaded', () => {

    // Init Semua Modal
    initModalElements();
    initBookElements();
    initLoanElements();
    initUserElements();

    // SETUP PAGINATION PERTAMA KALI
    setupPaginationHTML();
    renderTablePartition(); // Tampilkan halaman 1

    // Global Close Modal (click outside)
    window.onclick = function (event) {
        if (modal && event.target === modal) modal.style.display = 'none';
        if (bookModal && event.target === bookModal) bookModal.style.display = 'none';
        if (loanModal && event.target === loanModal) loanModal.style.display = 'none';
        if (userModal && event.target === userModal) userModal.style.display = 'none';
    }

    // Close modal with Escape key
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            if (modal && modal.style.display === 'flex') modal.style.display = 'none';
            if (bookModal && bookModal.style.display === 'flex') bookModal.style.display = 'none';
            if (loanModal && loanModal.style.display === 'flex') loanModal.style.display = 'none';
            if (userModal && userModal.style.display === 'flex') userModal.style.display = 'none';
        }
    });

    // Logic Login
    const loginBtn = getElement('loginBtn');
    const usernameInput = getElement('username');
    const passwordInput = getElement('password');
    const loginForm = getElement('login-form');
    const popupModal = getElement("popupModal");
    const closeModalBtn = getElement("closeModal");

    if (loginBtn) {
        loginBtn.addEventListener("click", function (e) {
            e.preventDefault();
            const username = usernameInput ? usernameInput.value.trim() : "";
            const pass = passwordInput ? passwordInput.value.trim() : "";

            if (!username || !pass) {
                showModal("Username dan Password jangan kosong");
                return;
            }

            if (loginForm) loginForm.submit();
        });
    }

    if (closeModalBtn && popupModal) {
        closeModalBtn.addEventListener("click", () => {
            popupModal.style.display = "none";
        });
    }

    // Logic Navbar Mobile
    const menuToggleBtn = getElement('menu-toggle-btn');
    const navMobile = getElement('nav-mobile');

    if (menuToggleBtn && navMobile) {
        menuToggleBtn.addEventListener('click', () => {
            const isHidden = navMobile.style.display === 'none' || navMobile.style.display === '';
            navMobile.style.display = isHidden ? 'block' : 'none';
        });
    }

    // Dropdown: toggle on click and close on outside click
    const dropdownButtons = document.querySelectorAll('.dropdown-btn');
    if (dropdownButtons.length > 0) {
        dropdownButtons.forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                const navItem = btn.closest('.nav-item');
                if (!navItem) return;
                const isOpen = navItem.classList.contains('open');
                // Close other open dropdowns
                document.querySelectorAll('.nav-item.open').forEach(el => {
                    if (el !== navItem) el.classList.remove('open');
                });
                // Toggle current
                if (isOpen) navItem.classList.remove('open');
                else navItem.classList.add('open');
            });
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function (e) {
            if (!e.target.closest('.nav-item')) {
                document.querySelectorAll('.nav-item.open').forEach(el => el.classList.remove('open'));
            }
        });

        // Close dropdown on Escape key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.nav-item.open').forEach(el => el.classList.remove('open'));
            }
        });
    }

    // Logic Konfirmasi Hapus (REMOVED: Native confirm replaced by Custom Modal)
    // const deleteButtons = document.querySelectorAll('.btn-delete'); ...

    // Filter on Enter key press (support single date input or range inputs)
    const filterDate = getElement('filterDate');
    const filterFrom = getElement('filterFrom');
    const filterTo = getElement('filterTo');

    if (filterDate) {
        filterDate.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                window.filterTableByDate();
            }
        });
    }

    if (filterFrom) {
        filterFrom.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                window.filterTableByDate();
            }
        });
    }


    if (filterTo) {
        filterTo.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                window.filterTableByDate();
            }
        });
    }

    // Escape listener for Zoom
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeAllZooms();
        }
    });
});

/* =========================================
   7. TABLE ZOOM FEATURE
   ========================================= */
window.toggleZoom = function (containerId) {
    const container = document.getElementById(containerId);
    if (!container) return;

    // Check if already zoomed
    if (container.classList.contains('fullscreen-zoom')) {
        closeAllZooms();
    } else {
        // Enter Zoom
        container.classList.add('fullscreen-zoom');

        // Inject Close Button if not exists
        let closeBtn = document.getElementById('zoomCloseBtn');
        if (!closeBtn) {
            closeBtn = document.createElement('button');
            closeBtn.id = 'zoomCloseBtn';
            closeBtn.className = 'btn-close-zoom';
            closeBtn.innerHTML = '&times;';
            closeBtn.onclick = closeAllZooms;
            document.body.appendChild(closeBtn);
        }
        closeBtn.style.display = 'flex';

        // Disable body scroll
        document.body.style.overflow = 'hidden';
    }
}

window.closeAllZooms = function () {
    const zoomed = document.querySelectorAll('.fullscreen-zoom');
    zoomed.forEach(el => el.classList.remove('fullscreen-zoom'));

    const closeBtn = document.getElementById('zoomCloseBtn');
    if (closeBtn) closeBtn.style.display = 'none';

    document.body.style.overflow = '';
}
