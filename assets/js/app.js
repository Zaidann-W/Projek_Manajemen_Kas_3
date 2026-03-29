/**
 * KasKu - Main JavaScript
 * Handles: Chart.js, AJAX forms, search, filter, delete actions
 */

document.addEventListener('DOMContentLoaded', function () {
    initSidebarToggle();
    initChart();
    initForms();
    initDeleteButtons();
    initFilterButtons();
    initSearchInput();
    initTypeToggle();
    initCategoryForm();
});

/* ============================================
   Mobile Sidebar Toggle
   ============================================ */
function initSidebarToggle() {
    const hamburger = document.getElementById('hamburgerBtn');
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (!hamburger || !sidebar || !overlay) return;

    function openSidebar() {
        sidebar.classList.add('open');
        overlay.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
        document.body.style.overflow = '';
    }

    hamburger.addEventListener('click', function () {
        if (sidebar.classList.contains('open')) {
            closeSidebar();
        } else {
            openSidebar();
        }
    });

    overlay.addEventListener('click', closeSidebar);

    // Close sidebar when clicking nav links (mobile)
    sidebar.querySelectorAll('.nav-item').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth <= 768) {
                closeSidebar();
            }
        });
    });

    // Close on Escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && sidebar.classList.contains('open')) {
            closeSidebar();
        }
    });

    // Auto-close sidebar when resizing above mobile breakpoint
    window.addEventListener('resize', function () {
        if (window.innerWidth > 768) {
            closeSidebar();
        }
    });
}

/* ============================================
   Toast Notifications
   ============================================ */
function showToast(message, type = 'success') {
    // Remove existing toast
    const existing = document.querySelector('.toast');
    if (existing) existing.remove();

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.textContent = message;
    document.body.appendChild(toast);

    // Trigger animation
    requestAnimationFrame(() => {
        toast.classList.add('show');
    });

    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 400);
    }, 3000);
}

/* ============================================
   Chart.js - Arus Kas
   ============================================ */
function initChart() {
    const canvas = document.getElementById('arusKasChart');
    if (!canvas) return;

    fetch(BASE_URL + 'api/dashboard.php')
        .then(res => res.json())
        .then(data => {
            if (!data.success) return;

            const ctx = canvas.getContext('2d');

            // Create gradients
            const greenGradient = ctx.createLinearGradient(0, 0, 0, 300);
            greenGradient.addColorStop(0, 'rgba(0, 200, 83, 0.3)');
            greenGradient.addColorStop(1, 'rgba(0, 200, 83, 0.0)');

            const redGradient = ctx.createLinearGradient(0, 0, 0, 300);
            redGradient.addColorStop(0, 'rgba(255, 61, 61, 0.3)');
            redGradient.addColorStop(1, 'rgba(255, 61, 61, 0.0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [
                        {
                            label: 'Pemasukan',
                            data: data.pemasukan,
                            borderColor: '#00c853',
                            backgroundColor: greenGradient,
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 0,
                            pointHoverRadius: 6,
                            pointHoverBackgroundColor: '#00c853',
                            pointHoverBorderColor: '#fff',
                            pointHoverBorderWidth: 2,
                        },
                        {
                            label: 'Pengeluaran',
                            data: data.pengeluaran,
                            borderColor: '#ff3d3d',
                            backgroundColor: redGradient,
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 0,
                            pointHoverRadius: 6,
                            pointHoverBackgroundColor: '#ff3d3d',
                            pointHoverBorderColor: '#fff',
                            pointHoverBorderWidth: 2,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#1e1e1e',
                            titleColor: '#fff',
                            bodyColor: '#a0a0a0',
                            borderColor: '#333',
                            borderWidth: 1,
                            padding: 12,
                            displayColors: true,
                            callbacks: {
                                label: function (context) {
                                    return context.dataset.label + ': Rp ' + context.parsed.y.toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                color: 'rgba(255,255,255,0.05)',
                                drawBorder: false,
                            },
                            ticks: {
                                color: '#666',
                                font: { size: 11 }
                            }
                        },
                        y: {
                            grid: {
                                color: 'rgba(255,255,255,0.05)',
                                drawBorder: false,
                            },
                            ticks: {
                                color: '#666',
                                font: { size: 11 },
                                callback: function (val) {
                                    if (val >= 1000000) return 'Rp ' + (val / 1000000).toFixed(0) + 'jt';
                                    if (val >= 1000) return 'Rp ' + (val / 1000).toFixed(0) + 'rb';
                                    return 'Rp ' + val;
                                }
                            },
                            beginAtZero: true,
                        }
                    }
                }
            });
        })
        .catch(err => console.error('Chart error:', err));
}

/* ============================================
   Form Submissions (AJAX)
   ============================================ */
function initForms() {
    // Quick add form (Dashboard)
    const quickForm = document.getElementById('quickAddForm');
    if (quickForm) {
        quickForm.addEventListener('submit', function (e) {
            e.preventDefault();
            submitTransaction(this);
        });
    }

    // Transaksi form (merged pemasukan + pengeluaran page)
    const transaksiForm = document.getElementById('transaksiForm');
    if (transaksiForm) {
        transaksiForm.addEventListener('submit', function (e) {
            e.preventDefault();
            submitTransaction(this);
        });
    }

    // Profil form
    const profilForm = document.getElementById('profilForm');
    if (profilForm) {
        profilForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch(BASE_URL + 'api/pengaturan.php', {
                method: 'POST',
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    showToast(data.message, data.success ? 'success' : 'error');
                })
                .catch(() => showToast('Terjadi kesalahan', 'error'));
        });
    }
}

function submitTransaction(form) {
    const formData = new FormData(form);
    const btn = form.querySelector('button[type="submit"]');
    const originalText = btn.textContent;

    btn.disabled = true;
    btn.textContent = 'Menyimpan...';

    fetch(BASE_URL + 'api/transaksi.php', {
        method: 'POST',
        body: formData
    })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                setTimeout(() => location.reload(), 800);
            } else {
                showToast(data.message, 'error');
                btn.disabled = false;
                btn.textContent = originalText;
            }
        })
        .catch(() => {
            showToast('Terjadi kesalahan', 'error');
            btn.disabled = false;
            btn.textContent = originalText;
        });
}

/* ============================================
   Delete Buttons
   ============================================ */
/* ============================================
   Custom Confirm Modal
   ============================================ */
function showConfirm(message, onConfirm) {
    // Remove existing modal
    const existing = document.getElementById('confirmModal');
    if (existing) existing.remove();

    const modal = document.createElement('div');
    modal.id = 'confirmModal';
    modal.innerHTML = `
        <div class="confirm-overlay"></div>
        <div class="confirm-box">
            <div class="confirm-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h3>Konfirmasi</h3>
            <p>${message}</p>
            <div class="confirm-actions">
                <button class="confirm-btn confirm-cancel">Batal</button>
                <button class="confirm-btn confirm-delete">Hapus</button>
            </div>
        </div>
    `;
    document.body.appendChild(modal);

    // Animate in
    requestAnimationFrame(() => modal.classList.add('show'));

    const close = () => {
        modal.classList.remove('show');
        setTimeout(() => modal.remove(), 200);
    };

    modal.querySelector('.confirm-cancel').addEventListener('click', close);
    modal.querySelector('.confirm-overlay').addEventListener('click', close);
    modal.querySelector('.confirm-delete').addEventListener('click', () => {
        close();
        onConfirm();
    });

    // ESC to close
    const esc = (e) => {
        if (e.key === 'Escape') { close(); document.removeEventListener('keydown', esc); }
    };
    document.addEventListener('keydown', esc);
}

/* ============================================
   Delete Buttons
   ============================================ */
function initDeleteButtons() {
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            const row = this.closest('tr');

            showConfirm('Yakin ingin menghapus transaksi ini?', () => {
                fetch(BASE_URL + 'api/transaksi.php?id=' + id, {
                    method: 'DELETE'
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            showToast(data.message, 'success');
                            if (row) {
                                row.style.transition = 'opacity 0.3s, transform 0.3s';
                                row.style.opacity = '0';
                                row.style.transform = 'translateX(-20px)';
                                setTimeout(() => {
                                    row.remove();
                                    const tbody = document.querySelector('.data-table tbody');
                                    if (tbody && tbody.children.length === 0) {
                                        tbody.innerHTML = '<tr><td colspan="6" class="text-center">Belum ada data</td></tr>';
                                    }
                                }, 300);
                            }
                        } else {
                            showToast(data.message, 'error');
                        }
                    })
                    .catch(() => showToast('Terjadi kesalahan', 'error'));
            });
        });
    });
}

/* ============================================
   Filter Buttons (Riwayat)
   ============================================ */
function initFilterButtons() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    if (!filterBtns.length) return;

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            // Update active state
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const filter = this.dataset.filter;
            const rows = document.querySelectorAll('#riwayatTable tbody tr');

            rows.forEach(row => {
                const type = row.dataset.type;
                if (!type) return; // skip empty rows

                if (filter === 'semua') {
                    row.style.display = '';
                } else {
                    row.style.display = type === filter ? '' : 'none';
                }
            });
        });
    });
}

/* ============================================
   Search Input (Riwayat)
   ============================================ */
function initSearchInput() {
    const searchInput = document.getElementById('searchInput');
    if (!searchInput) return;

    searchInput.addEventListener('input', function () {
        searchTransactions();
    });

    searchInput.addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            searchTransactions();
        }
    });
}

function searchTransactions() {
    const input = document.getElementById('searchInput');
    if (!input) return;

    const query = input.value.toLowerCase().trim();
    const rows = document.querySelectorAll('#riwayatTable tbody tr');

    rows.forEach(row => {
        if (!row.dataset.type) return; // skip empty state row
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(query) ? '' : 'none';
    });
}

/* ============================================
   Type Toggle (Dashboard Quick Add)
   ============================================ */
function initTypeToggle() {
    const toggleBtns = document.querySelectorAll('.type-toggle .toggle-btn[data-type]');
    if (!toggleBtns.length) return;

    toggleBtns.forEach(btn => {
        if (btn.tagName === 'A') return; // skip link buttons

        btn.addEventListener('click', function () {
            const type = this.dataset.type;
            const form = this.closest('form');
            if (!form) return;

            // Update active state
            const siblings = this.parentElement.querySelectorAll('.toggle-btn');
            siblings.forEach(s => {
                s.classList.remove('active');
                s.classList.remove('btn-danger-toggle');
            });
            this.classList.add('active');
            if (type === 'pengeluaran') {
                this.classList.add('btn-danger-toggle');
            }

            // Update hidden type input
            const typeInput = form.querySelector('input[name="tipe"]');
            if (typeInput) typeInput.value = type;

            // Update submit button text
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                if (type === 'pemasukan') {
                    submitBtn.textContent = '+ Tambah Pemasukan';
                    submitBtn.className = 'btn btn-primary btn-full';
                } else {
                    submitBtn.textContent = '- Tambah Pengeluaran';
                    submitBtn.className = 'btn btn-danger btn-full';
                }
            }

            // Toggle category options visibility
            const kategoriSelect = form.querySelector('select[name="kategori_id"]');
            if (kategoriSelect) {
                const options = kategoriSelect.querySelectorAll('option[data-type]');
                options.forEach(opt => {
                    opt.style.display = opt.dataset.type === type ? '' : 'none';
                });
                // Reset selection
                kategoriSelect.value = '';
            }
        });
    });
}

/* ============================================
   Category Management (Pengaturan)
   ============================================ */
function initCategoryForm() {
    // Add category
    const addForm = document.getElementById('addCategoryForm');
    if (addForm) {
        addForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch(BASE_URL + 'api/kategori.php', {
                method: 'POST',
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        setTimeout(() => location.reload(), 800);
                    } else {
                        showToast(data.message, 'error');
                    }
                })
                .catch(() => showToast('Terjadi kesalahan', 'error'));
        });
    }

    // Delete category
    document.querySelectorAll('.btn-delete-cat').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            if (!confirm('Yakin ingin menghapus kategori ini?')) return;

            fetch(BASE_URL + 'api/kategori.php?id=' + id, {
                method: 'DELETE'
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        const item = this.closest('.category-item');
                        if (item) {
                            item.style.transition = 'opacity 0.3s';
                            item.style.opacity = '0';
                            setTimeout(() => item.remove(), 300);
                        }
                    } else {
                        showToast(data.message, 'error');
                    }
                })
                .catch(() => showToast('Terjadi kesalahan', 'error'));
        });
    });
}
