// Global Variables
let currentMonitorConversation = null;
let isLoadingMessages = false;

console.log('Dashboard Admin JS loaded successfully');

// ========== UTILITY FUNCTIONS ==========
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId + 'Modal');
    if (modal) {
        modal.style.display = 'none';
    }
}

function formatChatTime(timestamp) {
    if (!timestamp) return '';

    const date = new Date(timestamp);
    const now = new Date();
    const diff = (now - date) / 1000;

    if (diff < 60) return 'Baru saja';
    if (diff < 3600) return Math.floor(diff / 60) + ' menit lalu';
    if (diff < 86400) return Math.floor(diff / 3600) + ' jam lalu';
    if (diff < 604800) return Math.floor(diff / 86400) + ' hari lalu';

    return date.toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: date.getFullYear() !== now.getFullYear() ? 'numeric' : undefined
    });
}

// ========== MODAL FUNCTIONS ==========
function closeModal(modalType) {
    const modalIds = {
        'viewTiket': 'viewTiketModal',
        'replyTiket': 'replyTiketModal',
        'editStatus': 'editStatusModal',
        'viewReport': 'viewReportModal',
        'edit': 'editModal'
    };
    
    const modal = document.getElementById(modalIds[modalType]);
    if (modal) {
        modal.style.display = 'none';
    }
}

window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
    }
}

// ========== FILTER FUNCTIONS ==========
function filterTiket() {
    const filterStatus = document.getElementById('filterStatus').value;
    const filterKategori = document.getElementById('filterKategori').value;
    const filterPrioritas = document.getElementById('filterPrioritas').value;
    const rows = document.querySelectorAll('#tiketTable tbody tr');
    
    rows.forEach(row => {
        const status = row.dataset.status;
        const kategori = row.dataset.kategori;
        const prioritas = row.dataset.prioritas;
        
        const statusMatch = !filterStatus || status === filterStatus;
        const kategoriMatch = !filterKategori || kategori === filterKategori;
        const prioritasMatch = !filterPrioritas || prioritas === filterPrioritas;
        
        if (statusMatch && kategoriMatch && prioritasMatch) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function filterLaporan() {
    const filterValue = document.getElementById('filterStatusLaporan').value;
    const rows = document.querySelectorAll('#laporanTable tbody tr');

    rows.forEach(row => {
        if (!filterValue || row.dataset.status === filterValue) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function filterUsers() {
    const searchInput = document.getElementById('userSearchInput').value.toLowerCase();
    const statusFilter = document.getElementById('userStatusFilter').value;
    const rows = document.querySelectorAll('#usersTable tbody tr');

    rows.forEach(row => {
        const nama = row.dataset.nama ? row.dataset.nama.toLowerCase() : '';
        const email = row.dataset.email ? row.dataset.email.toLowerCase() : '';
        const status = row.dataset.status;

        const searchMatch = !searchInput || nama.includes(searchInput) || email.includes(searchInput);
        const statusMatch = !statusFilter || status === statusFilter;

        if (searchMatch && statusMatch) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function filterProducts() {
    const searchInput = document.getElementById('productSearchInput').value.toLowerCase();
    const statusFilter = document.getElementById('productStatusFilter').value;
    const conditionFilter = document.getElementById('productConditionFilter').value;
    const rows = document.querySelectorAll('#productsTable tbody tr');

    rows.forEach(row => {
        const nama = row.dataset.nama ? row.dataset.nama.toLowerCase() : '';
        const status = row.dataset.status;
        const kondisi = row.dataset.kondisi;

        const searchMatch = !searchInput || nama.includes(searchInput);
        const statusMatch = !statusFilter || status === statusFilter;
        const conditionMatch = !conditionFilter || kondisi === conditionFilter;

        if (searchMatch && statusMatch && conditionMatch) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// ========== TIKET CS FUNCTIONS ==========
function viewTiketDetail(tiket) {
    const modal = document.getElementById('viewTiketModal');
    const content = document.getElementById('viewTiketContent');
    
    const statusColors = {
        'pending': '#f57c00',
        'progress': '#1976d2',
        'resolved': '#4caf50',
        'closed': '#757575'
    };
    
    const prioritasColors = {
        'rendah': '#4caf50',
        'sedang': '#ff9800',
        'tinggi': '#f44336'
    };
    
    content.innerHTML = `
        <div class="detail-grid">
            <div class="detail-card">
                <div class="detail-label">ID Tiket</div>
                <div class="detail-value">#${tiket.id}</div>
            </div>
            <div class="detail-card">
                <div class="detail-label">Status</div>
                <div class="detail-value" style="color: ${statusColors[tiket.status]}; font-weight: 600;">
                    ${tiket.status.toUpperCase()}
                </div>
            </div>
            <div class="detail-card">
                <div class="detail-label">Nama User</div>
                <div class="detail-value">${escapeHtml(tiket.nama)}</div>
            </div>
            <div class="detail-card">
                <div class="detail-label">Email User</div>
                <div class="detail-value">${escapeHtml(tiket.email)}</div>
            </div>
            <div class="detail-card">
                <div class="detail-label">User ID</div>
                <div class="detail-value">#${tiket.user_id}</div>
            </div>
            <div class="detail-card">
                <div class="detail-label">Prioritas</div>
                <div class="detail-value" style="color: ${prioritasColors[tiket.prioritas]}; font-weight: 600;">
                    ${tiket.prioritas.toUpperCase()}
                </div>
            </div>
            <div class="detail-card">
                <div class="detail-label">Tanggal Dibuat</div>
                <div class="detail-value">${new Date(tiket.created_at).toLocaleString('id-ID')}</div>
            </div>
            <div class="detail-card">
                <div class="detail-label">Terakhir Update</div>
                <div class="detail-value">${new Date(tiket.updated_at).toLocaleString('id-ID')}</div>
            </div>
        </div>
        
        <div class="detail-card" style="margin-top: 20px; width: 100%;">
            <div class="detail-label">Kategori Layanan</div>
            <div class="detail-value">${escapeHtml(tiket.kategori)}</div>
        </div>
        
        <div class="detail-card" style="margin-top: 20px; width: 100%;">
            <div class="detail-label">Subjek</div>
            <div class="detail-value" style="font-weight: 600;">
                ${escapeHtml(tiket.subjek)}
            </div>
        </div>
        
        <div class="detail-card" style="margin-top: 20px; width: 100%;">
            <div class="detail-label">Detail Permasalahan</div>
            <div class="detail-value" style="white-space: pre-wrap; line-height: 1.6;">
                ${escapeHtml(tiket.pesan)}
            </div>
        </div>
        
        <div style="margin-top: 25px; display: flex; gap: 10px;">
            <button onclick='closeModal("viewTiket"); openReplyModal(${JSON.stringify(tiket).replace(/'/g, "\\'")})'  class="btn-submit" style="flex: 1; background: var(--green);">
                <i class="fa fa-reply"></i> Balas Tiket
            </button>
            <button onclick='closeModal("viewTiket"); openEditStatusModal(${JSON.stringify(tiket).replace(/'/g, "\\'")})'  class="btn-submit" style="flex: 1; background: var(--purple);">
                <i class="fa fa-edit"></i> Update Status
            </button>
        </div>
    `;
    
    modal.style.display = 'block';
}

function openReplyModal(tiket) {
    const modal = document.getElementById('replyTiketModal');
    document.getElementById('reply_tiket_id').value = tiket.id;
    document.getElementById('reply_user_id').value = tiket.user_id;
    document.getElementById('reply_tiket_info').innerHTML = `
        <strong>#${tiket.id}</strong><br>
        <small style="color: #999;">${escapeHtml(tiket.subjek)}</small>
    `;
    document.getElementById('reply_user_info').innerHTML = `
        <strong>${escapeHtml(tiket.nama)}</strong><br>
        <small style="color: #999;">${escapeHtml(tiket.email)}</small>
    `;
    document.getElementById('reply_balasan').value = '';
    
    modal.style.display = 'block';
}

function openEditStatusModal(tiket) {
    const modal = document.getElementById('editStatusModal');
    document.getElementById('edit_tiket_id').value = tiket.id;
    document.getElementById('edit_tiket_info').innerHTML = `
        <strong>#${tiket.id}</strong><br>
        <small style="color: #999;">${escapeHtml(tiket.subjek)}</small>
    `;
    document.getElementById('edit_kategori').textContent = tiket.kategori;
    document.getElementById('edit_new_status').value = tiket.status;
    document.getElementById('edit_keterangan').value = '';
    
    modal.style.display = 'block';
}

// ========== LAPORAN FUNCTIONS ==========
function viewFullReport(laporan) {
    const modal = document.getElementById('viewReportModal');
    const content = document.getElementById('viewReportContent');

    const statusColors = {
        'pending': '#f57c00',
        'diproses': '#2196F3',
        'selesai': '#4CAF50'
    };

    const jenisIcons = {
        'produk': '🛍️',
        'penjual': '👤',
        'penipuan': '⚠️',
        'konten': '🚫',
        'pembayaran': '💳',
        'pengiriman': '📦',
        'bug': '🐛',
        'lainnya': '📋'
    };

    const laporanEscaped = JSON.stringify(laporan).replace(/"/g, '&quot;');

    content.innerHTML = `
        <div class="detail-grid">
            <div class="detail-card">
                <div class="detail-label">ID Laporan</div>
                <div class="detail-value">#${laporan.id}</div>
            </div>
            <div class="detail-card">
                <div class="detail-label">Status</div>
                <div class="detail-value">
                    <span style="color: ${statusColors[laporan.status]}; font-weight: 600;">
                        ${laporan.status.toUpperCase()}
                    </span>
                </div>
            </div>
            <div class="detail-card">
                <div class="detail-label">Nama User</div>
                <div class="detail-value">${escapeHtml(laporan.nama)}</div>
            </div>
            <div class="detail-card">
                <div class="detail-label">Email User</div>
                <div class="detail-value">${escapeHtml(laporan.email)}</div>
            </div>
            <div class="detail-card">
                <div class="detail-label">User ID</div>
                <div class="detail-value">#${laporan.user_id}</div>
            </div>
            <div class="detail-card">
                <div class="detail-label">Waktu Laporan</div>
                <div class="detail-value">${new Date(laporan.created_at).toLocaleString('id-ID')}</div>
            </div>
        </div>
        
        <div class="detail-card" style="margin-top: 20px; width: 100%;">
            <div class="detail-label">Jenis Laporan</div>
            <div class="detail-value">${jenisIcons[laporan.jenis_laporan] || '📋'} ${escapeHtml(laporan.jenis_laporan)}</div>
        </div>
        
        <div class="detail-card" style="margin-top: 20px; width: 100%;">
            <div class="detail-label">Detail Laporan</div>
            <div class="detail-value" style="white-space: pre-wrap; line-height: 1.6;">
                ${escapeHtml(laporan.detail_laporan)}
            </div>
        </div>
        
        <div style="margin-top: 25px; padding: 15px; background: #fff3e0; border-left: 4px solid #ff9800; border-radius: 8px;">
            <strong style="color: #f57c00;"><i class="fa fa-lightbulb"></i> Tindakan Cepat:</strong><br>
            <button onclick='closeModal("viewReport"); openEditModal(${laporanEscaped})' style="margin-top: 10px; padding: 10px 20px; background: var(--blue); color: white; border: none; border-radius: 6px; cursor: pointer;">
                <i class="fa fa-edit"></i> Edit Status Laporan
            </button>
        </div>
    `;

    modal.style.display = 'block';
}

function openEditModal(laporan) {
    const modal = document.getElementById('editModal');
    document.getElementById('edit_laporan_id').value = laporan.id;
    document.getElementById('edit_user_info').innerHTML = `
        <strong>${escapeHtml(laporan.nama)}</strong><br>
        <small style="color: #999;">ID: ${laporan.user_id} | ${escapeHtml(laporan.email)}</small>
    `;
    document.getElementById('edit_jenis_laporan').textContent = laporan.jenis_laporan;
    document.getElementById('edit_status').value = laporan.status;
    document.getElementById('edit_keterangan_laporan').value = '';

    modal.style.display = 'block';
}

// ========== USER MANAGEMENT FUNCTIONS ==========
function viewUserDetail(user) {
    // Create a simple modal for user details
    const modal = document.createElement('div');
    modal.className = 'modal';
    modal.style.display = 'block';
    modal.innerHTML = `
        <div class="modal-content" style="max-width: 600px;">
            <div class="modal-header">
                <h3><i class="fas fa-user"></i> Detail User</h3>
                <span class="close" onclick="this.closest('.modal').remove()">&times;</span>
            </div>
            <div class="modal-body">
                <div class="detail-grid">
                    <div class="detail-card">
                        <div class="detail-label">ID User</div>
                        <div class="detail-value">#${user.user_id}</div>
                    </div>
                    <div class="detail-card">
                        <div class="detail-label">Nama</div>
                        <div class="detail-value">${escapeHtml(user.nama)}</div>
                    </div>
                    <div class="detail-card">
                        <div class="detail-label">Email</div>
                        <div class="detail-value">${escapeHtml(user.email)}</div>
                    </div>
                    <div class="detail-card">
                        <div class="detail-label">No. HP</div>
                        <div class="detail-value">${escapeHtml(user.no_hp || '-')}</div>
                    </div>
                    <div class="detail-card">
                        <div class="detail-label">Status Verifikasi</div>
                        <div class="detail-value">
                            <span style="color: ${user.status_verifikasi == 1 ? 'var(--green)' : 'var(--orange)'}; font-weight: 600;">
                                ${user.status_verifikasi == 1 ? 'Terverifikasi' : 'Belum Terverifikasi'}
                            </span>
                        </div>
                    </div>
                    <div class="detail-card" style="width: 100%;">
                        <div class="detail-label">Alamat</div>
                        <div class="detail-value">${escapeHtml(user.alamat || '-')}</div>
                    </div>
                </div>
                <div style="margin-top: 25px; display: flex; gap: 10px;">
                    <button onclick='editUser(${JSON.stringify(user).replace(/'/g, "\\'")})' class="btn-submit" style="flex: 1; background: var(--blue);">
                        <i class="fa fa-edit"></i> Edit User
                    </button>
                    <button onclick="this.closest('.modal').remove()" class="btn-submit" style="flex: 1; background: var(--gray);">
                        <i class="fa fa-times"></i> Tutup
                    </button>
                </div>
            </div>
        </div>
    `;
    document.body.appendChild(modal);
}

function editUser(user) {
    // Create edit modal
    const modal = document.createElement('div');
    modal.className = 'modal';
    modal.style.display = 'block';
    modal.innerHTML = `
        <div class="modal-content" style="max-width: 600px;">
            <div class="modal-header">
                <h3><i class="fas fa-edit"></i> Edit User</h3>
                <span class="close" onclick="this.closest('.modal').remove()">&times;</span>
            </div>
            <div class="modal-body">
                <form id="editUserForm">
                    <input type="hidden" name="user_id" value="${user.user_id}">
                    <div class="form-group">
                        <label for="edit_nama">Nama:</label>
                        <input type="text" id="edit_nama" name="nama" value="${escapeHtml(user.nama)}" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_email">Email:</label>
                        <input type="email" id="edit_email" name="email" value="${escapeHtml(user.email)}" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_no_hp">No. HP:</label>
                        <input type="text" id="edit_no_hp" name="no_hp" value="${escapeHtml(user.no_hp || '')}">
                    </div>
                    <div class="form-group">
                        <label for="edit_alamat">Alamat:</label>
                        <textarea id="edit_alamat" name="alamat">${escapeHtml(user.alamat || '')}</textarea>
                    </div>
                    <div class="form-group">
                        <label for="edit_status_verifikasi">Status Verifikasi:</label>
                        <select id="edit_status_verifikasi" name="status_verifikasi">
                            <option value="0" ${user.status_verifikasi == 0 ? 'selected' : ''}>Belum Terverifikasi</option>
                            <option value="1" ${user.status_verifikasi == 1 ? 'selected' : ''}>Terverifikasi</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-submit">
                        <i class="fa fa-save"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    `;
    document.body.appendChild(modal);

    // Handle form submission
    document.getElementById('editUserForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch('admin_edit_user.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('✅ User berhasil diupdate!');
                location.reload();
            } else {
                alert('❌ Gagal update user: ' + data.message);
            }
        })
        .catch(error => {
            alert('❌ Terjadi kesalahan!');
            console.error('Error:', error);
        });
    });
}

function deleteUser(userId, userName) {
    if (confirm(`⚠️ PERHATIAN!\n\nHapus user "${userName}"?\n\nTindakan ini tidak dapat dibatalkan!`)) {
        fetch('admin_delete_user.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `user_id=${userId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('✅ User berhasil dihapus!');
                location.reload();
            } else {
                alert('❌ Gagal menghapus user: ' + data.message);
            }
        })
        .catch(error => {
            alert('❌ Terjadi kesalahan!');
            console.error('Error:', error);
        });
    }
}

function viewUserDetailFromRow(button) {
    console.log('viewUserDetailFromRow called');
    try {
        const row = button.closest('tr');
        console.log('Row found:', row);
        if (!row) {
            console.error('No row found for button');
            alert('Error: Row not found');
            return;
        }

        if (!row.dataset.user) {
            console.error('No data-user attribute found on row');
            alert('Error: No user data found');
            return;
        }

        console.log('Raw data-user:', row.dataset.user);
        const userData = JSON.parse(atob(row.dataset.user));
        console.log('User data parsed:', userData);

        // Redirect to view user page
        window.location.href = `view_user.php?id=${userData.user_id}`;
    } catch (error) {
        console.error('Error in viewUserDetailFromRow:', error);
        alert('Error: ' + error.message);
    }
}

function editUserFromRow(button) {
    console.log('editUserFromRow called');
    try {
        const row = button.closest('tr');
        console.log('Row found:', row);
        if (!row) {
            console.error('No row found for button');
            alert('Error: Row not found');
            return;
        }

        if (!row.dataset.user) {
            console.error('No data-user attribute found on row');
            alert('Error: No user data found');
            return;
        }

        console.log('Raw data-user:', row.dataset.user);
        const userData = JSON.parse(atob(row.dataset.user));
        console.log('User data parsed:', userData);

        // Redirect to edit user page
        window.location.href = `edit_user.php?id=${userData.user_id}`;
    } catch (error) {
        console.error('Error in editUserFromRow:', error);
        alert('Error: ' + error.message);
    }
}

function viewUserDetail(user) {
    const modal = document.createElement('div');
    modal.className = 'modal';
    modal.style.display = 'block';
    modal.innerHTML = `
        <div class="modal-content" style="max-width: 600px;">
            <div class="modal-header">
                <h3><i class="fas fa-user"></i> Detail User</h3>
                <span class="close" onclick="this.closest('.modal').remove()">&times;</span>
            </div>
            <div class="modal-body">
                <div class="detail-grid">
                    <div class="detail-card">
                        <div class="detail-label">ID User</div>
                        <div class="detail-value">#${user.user_id}</div>
                    </div>
                    <div class="detail-card">
                        <div class="detail-label">Nama Lengkap</div>
                        <div class="detail-value">${escapeHtml(user.nama)}</div>
                    </div>
                    <div class="detail-card">
                        <div class="detail-label">Email</div>
                        <div class="detail-value">${escapeHtml(user.email)}</div>
                    </div>
                    <div class="detail-card">
                        <div class="detail-label">No. HP</div>
                        <div class="detail-value">${escapeHtml(user.no_hp || '-')}</div>
                    </div>
                    <div class="detail-card">
                        <div class="detail-label">Status Verifikasi</div>
                        <div class="detail-value">
                            <span style="color: ${user.status_verifikasi == 1 ? 'var(--green)' : 'var(--orange)'}; font-weight: 600;">
                                ${user.status_verifikasi == 1 ? 'Terverifikasi' : 'Belum Terverifikasi'}
                            </span>
                        </div>
                    </div>
                    <div class="detail-card">
                        <div class="detail-label">Tanggal Daftar</div>
                        <div class="detail-value">${new Date(user.user_id ? '2025-01-01' : '2025-01-01').toLocaleDateString('id-ID')}</div>
                    </div>
                </div>

                ${user.alamat ? `
                <div class="detail-card" style="margin-top: 20px; width: 100%;">
                    <div class="detail-label">Alamat</div>
                    <div class="detail-value" style="white-space: pre-wrap; line-height: 1.6;">
                        ${escapeHtml(user.alamat)}
                    </div>
                </div>
                ` : ''}

                <div style="margin-top: 25px; display: flex; gap: 10px;">
                    <button onclick='editUserFromRow(this)' class="btn-submit" style="flex: 1; background: var(--blue);">
                        <i class="fa fa-edit"></i> Edit User
                    </button>
                    <button onclick="this.closest('.modal').remove()" class="btn-submit" style="flex: 1; background: var(--gray);">
                        <i class="fa fa-times"></i> Tutup
                    </button>
                </div>
            </div>
        </div>
    `;
    document.body.appendChild(modal);
}

function editUser(user) {
    const modal = document.createElement('div');
    modal.className = 'modal';
    modal.style.display = 'block';
    modal.innerHTML = `
        <div class="modal-content" style="max-width: 500px;">
            <div class="modal-header">
                <h3><i class="fas fa-edit"></i> Edit User</h3>
                <span class="close" onclick="this.closest('.modal').remove()">&times;</span>
            </div>
            <div class="modal-body">
                <form id="editUserForm">
                    <input type="hidden" name="user_id" value="${user.user_id}">
                    <div class="form-group">
                        <label for="edit_nama">Nama Lengkap:</label>
                        <input type="text" id="edit_nama" name="nama" value="${escapeHtml(user.nama)}" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_email">Email:</label>
                        <input type="email" id="edit_email" name="email" value="${escapeHtml(user.email)}" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_no_hp">No. HP:</label>
                        <input type="text" id="edit_no_hp" name="no_hp" value="${escapeHtml(user.no_hp || '')}">
                    </div>
                    <div class="form-group">
                        <label for="edit_status_verifikasi">Status Verifikasi:</label>
                        <select id="edit_status_verifikasi" name="status_verifikasi">
                            <option value="0" ${user.status_verifikasi == 0 ? 'selected' : ''}>Belum Terverifikasi</option>
                            <option value="1" ${user.status_verifikasi == 1 ? 'selected' : ''}>Terverifikasi</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="edit_alamat">Alamat:</label>
                        <textarea id="edit_alamat" name="alamat">${escapeHtml(user.alamat || '')}</textarea>
                    </div>
                    <button type="submit" class="btn-submit">
                        <i class="fa fa-save"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    `;
    document.body.appendChild(modal);

    // Handle form submission
    document.getElementById('editUserForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch('admin_edit_user.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('✅ User berhasil diupdate!');
                location.reload();
            } else {
                alert('❌ Gagal update user: ' + data.message);
            }
        })
        .catch(error => {
            alert('❌ Terjadi kesalahan!');
            console.error('Error:', error);
        });
    });
}

function viewUserDetailFromRow(button) {
    console.log('viewUserDetailFromRow called');
    const row = button.closest('tr');
    console.log('Row found:', row);
    const userData = JSON.parse(row.dataset.user);
    console.log('User data:', userData);
    viewUserDetail(userData);
}

function editUserFromRow(button) {
    const row = button.closest('tr');
    const userData = JSON.parse(row.dataset.user);
    editUser(userData);
}

// ========== PRODUCT MANAGEMENT FUNCTIONS ==========
function viewProductDetail(product) {
    const modal = document.createElement('div');
    modal.className = 'modal';
    modal.style.display = 'block';
    modal.innerHTML = `
        <div class="modal-content" style="max-width: 700px;">
            <div class="modal-header">
                <h3><i class="fas fa-box"></i> Detail Produk</h3>
                <span class="close" onclick="this.closest('.modal').remove()">&times;</span>
            </div>
            <div class="modal-body">
                <div class="detail-grid">
                    <div class="detail-card">
                        <div class="detail-label">ID Produk</div>
                        <div class="detail-value">#${product.product_id}</div>
                    </div>
                    <div class="detail-card">
                        <div class="detail-label">Nama Produk</div>
                        <div class="detail-value">${escapeHtml(product.nama_produk)}</div>
                    </div>
                    <div class="detail-card">
                        <div class="detail-label">Harga</div>
                        <div class="detail-value">Rp ${Number(product.harga).toLocaleString('id-ID')}</div>
                    </div>
                    <div class="detail-card">
                        <div class="detail-label">Kondisi</div>
                        <div class="detail-value">
                            <span style="color: ${product.kondisi == 'baru' ? 'var(--green)' : 'var(--orange)'}; font-weight: 600;">
                                ${product.kondisi == 'baru' ? 'Baru' : 'Bekas'}
                            </span>
                        </div>
                    </div>
                    <div class="detail-card">
                        <div class="detail-label">Status</div>
                        <div class="detail-value">
                            <span style="color: ${product.status == 'aktif' ? 'var(--green)' : product.status == 'terjual' ? 'var(--blue)' : 'var(--red)'}; font-weight: 600;">
                                ${product.status.charAt(0).toUpperCase() + product.status.slice(1)}
                            </span>
                        </div>
                    </div>
                    <div class="detail-card">
                        <div class="detail-label">Kategori</div>
                        <div class="detail-value">${escapeHtml(product.nama_kategori || 'Uncategorized')}</div>
                    </div>
                    <div class="detail-card">
                        <div class="detail-label">Penjual</div>
                        <div class="detail-value">${escapeHtml(product.nama_penjual || 'Unknown')}</div>
                    </div>
                    <div class="detail-card">
                        <div class="detail-label">Tanggal Upload</div>
                        <div class="detail-value">${new Date(product.tanggal_upload).toLocaleDateString('id-ID')}</div>
                    </div>
                </div>

                ${product.deskripsi ? `
                <div class="detail-card" style="margin-top: 20px; width: 100%;">
                    <div class="detail-label">Deskripsi</div>
                    <div class="detail-value" style="white-space: pre-wrap; line-height: 1.6;">
                        ${escapeHtml(product.deskripsi)}
                    </div>
                </div>
                ` : ''}

                ${product.image ? `
                <div class="detail-card" style="margin-top: 20px; width: 100%;">
                    <div class="detail-label">Gambar Produk</div>
                    <div class="detail-value">
                        <img src="${escapeHtml(product.image)}" alt="Product Image" style="max-width: 200px; max-height: 200px; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                ` : ''}

                <div style="margin-top: 25px; display: flex; gap: 10px;">
                    <button onclick='editProduct(${JSON.stringify(product).replace(/'/g, "\\'")})' class="btn-submit" style="flex: 1; background: var(--blue);">
                        <i class="fa fa-edit"></i> Edit Produk
                    </button>
                    <button onclick="this.closest('.modal').remove()" class="btn-submit" style="flex: 1; background: var(--gray);">
                        <i class="fa fa-times"></i> Tutup
                    </button>
                </div>
            </div>
        </div>
    `;
    document.body.appendChild(modal);
}

function editProduct(product) {
    const modal = document.createElement('div');
    modal.className = 'modal';
    modal.style.display = 'block';
    modal.innerHTML = `
        <div class="modal-content" style="max-width: 600px;">
            <div class="modal-header">
                <h3><i class="fas fa-edit"></i> Edit Produk</h3>
                <span class="close" onclick="this.closest('.modal').remove()">&times;</span>
            </div>
            <div class="modal-body">
                <form id="editProductForm">
                    <input type="hidden" name="product_id" value="${product.product_id}">
                    <div class="form-group">
                        <label for="edit_nama_produk">Nama Produk:</label>
                        <input type="text" id="edit_nama_produk" name="nama_produk" value="${escapeHtml(product.nama_produk)}" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_harga">Harga:</label>
                        <input type="number" id="edit_harga" name="harga" value="${product.harga}" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_kondisi">Kondisi:</label>
                        <select id="edit_kondisi" name="kondisi">
                            <option value="baru" ${product.kondisi == 'baru' ? 'selected' : ''}>Baru</option>
                            <option value="bekas" ${product.kondisi == 'bekas' ? 'selected' : ''}>Bekas</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="edit_status">Status:</label>
                        <select id="edit_status" name="status">
                            <option value="aktif" ${product.status == 'aktif' ? 'selected' : ''}>Aktif</option>
                            <option value="terjual" ${product.status == 'terjual' ? 'selected' : ''}>Terjual</option>
                            <option value="nonaktif" ${product.status == 'nonaktif' ? 'selected' : ''}>Nonaktif</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="edit_deskripsi">Deskripsi:</label>
                        <textarea id="edit_deskripsi" name="deskripsi">${escapeHtml(product.deskripsi || '')}</textarea>
                    </div>
                    <button type="submit" class="btn-submit">
                        <i class="fa fa-save"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    `;
    document.body.appendChild(modal);

    // Handle form submission
    document.getElementById('editProductForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch('admin_edit_product.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('✅ Produk berhasil diupdate!');
                location.reload();
            } else {
                alert('❌ Gagal update produk: ' + data.message);
            }
        })
        .catch(error => {
            alert('❌ Terjadi kesalahan!');
            console.error('Error:', error);
        });
    });
}

function viewProductDetailFromRow(button) {
    console.log('viewProductDetailFromRow called');
    try {
        const row = button.closest('tr');
        console.log('Row found:', row);
        if (!row) {
            console.error('No row found for button');
            alert('Error: Row not found');
            return;
        }

        if (!row.dataset.product) {
            console.error('No data-product attribute found on row');
            alert('Error: No product data found');
            return;
        }

        console.log('Raw data-product:', row.dataset.product);
        const productData = JSON.parse(atob(row.dataset.product));
        console.log('Product data parsed:', productData);

        // Redirect to view product page
        window.location.href = `view_product.php?id=${productData.product_id}`;
    } catch (error) {
        console.error('Error in viewProductDetailFromRow:', error);
        alert('Error: ' + error.message);
    }
}

function editProductFromRow(button) {
    console.log('editProductFromRow called');
    try {
        const row = button.closest('tr');
        console.log('Row found:', row);
        if (!row) {
            console.error('No row found for button');
            alert('Error: Row not found');
            return;
        }

        if (!row.dataset.product) {
            console.error('No data-product attribute found on row');
            alert('Error: No product data found');
            return;
        }

        console.log('Raw data-product:', row.dataset.product);
        const productData = JSON.parse(atob(row.dataset.product));
        console.log('Product data parsed:', productData);

        // Redirect to edit product page
        window.location.href = `edit_product.php?id=${productData.product_id}`;
    } catch (error) {
        console.error('Error in editProductFromRow:', error);
        alert('Error: ' + error.message);
    }
}

function deleteProduct(productId, productName) {
    if (confirm(`⚠️ PERHATIAN!\n\nHapus produk "${productName}"?\n\nTindakan ini tidak dapat dibatalkan!`)) {
        fetch('admin_delete_product.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `product_id=${productId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('✅ Produk berhasil dihapus!');
                location.reload();
            } else {
                alert('❌ Gagal menghapus produk: ' + data.message);
            }
        })
        .catch(error => {
            alert('❌ Terjadi kesalahan!');
            console.error('Error:', error);
        });
    }
}

// ========== CHAT MONITOR FUNCTIONS ==========
function loadChatConversations() {
    const listContainer = document.getElementById('chatConversationList');
    
    listContainer.innerHTML = `
        <div class="loading-state">
            <i class="fa fa-spinner fa-spin"></i>
            <p>Memuat daftar chat...</p>
        </div>
    `;
    
    fetch('admin_get_chat_conversations.php')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            console.log('Conversations data:', data);
            
            if (data.success && data.conversations && data.conversations.length > 0) {
                listContainer.innerHTML = '';

                data.conversations.forEach(conv => {
                    const lastTime = formatChatTime(conv.last_message_time);
                    const messageCount = conv.message_count || 0;
                    const preview = conv.last_message ?
                        (conv.last_message.length > 40 ? conv.last_message.substring(0, 40) + '...' : conv.last_message) :
                        'Belum ada pesan';

                    const convItem = document.createElement('div');
                    convItem.className = 'chat-conv-item';
                    convItem.setAttribute('data-user1', conv.user1_id);
                    convItem.setAttribute('data-user2', conv.user2_id);
                    
                    convItem.innerHTML = `
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="display: flex; flex-direction: column; align-items: center; gap: 4px;">
                                <div style="width: 35px; height: 35px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 14px;">
                                    ${conv.user1_name.charAt(0).toUpperCase()}
                                </div>
                                <i class="fa fa-exchange-alt" style="color: #999; font-size: 10px;"></i>
                                <div style="width: 35px; height: 35px; border-radius: 50%; background: linear-gradient(135deg, #764ba2 0%, #667eea 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 14px;">
                                    ${conv.user2_name.charAt(0).toUpperCase()}
                                </div>
                            </div>
                            <div style="flex: 1; min-width: 0;">
                                <div style="font-weight: 600; color: #333; margin-bottom: 4px; font-size: 14px;">
                                    ${escapeHtml(conv.user1_name)} ↔ ${escapeHtml(conv.user2_name)}
                                </div>
                                <div style="font-size: 12px; color: #666; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    ${escapeHtml(preview)}
                                </div>
                                <div style="display: flex; gap: 10px; margin-top: 6px;">
                                    <span style="font-size: 11px; color: #999;">
                                        <i class="fa fa-clock"></i> ${lastTime}
                                    </span>
                                    <span style="font-size: 11px; color: #999;">
                                        <i class="fa fa-comment"></i> ${messageCount} pesan
                                    </span>
                                </div>
                            </div>
                        </div>
                    `;
                    
                    convItem.addEventListener('click', function() {
                        loadConversationMessages(conv.user1_id, conv.user2_id, conv.user1_name, conv.user2_name);
                    });
                    
                    listContainer.appendChild(convItem);
                });
            } else {
                listContainer.innerHTML = `
                    <div class="empty-state">
                        <i class="fa fa-inbox"></i>
                        <p>Belum ada percakapan antar users</p>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error loading conversations:', error);
            listContainer.innerHTML = `
                <div class="empty-state">
                    <i class="fa fa-exclamation-circle"></i>
                    <p>Gagal memuat daftar chat</p>
                    <small style="color: #999;">${error.message}</small>
                </div>
            `;
        });
}

function loadConversationMessages(user1Id, user2Id, user1Name, user2Name) {
    if (isLoadingMessages) {
        console.log('Already loading messages, skipping...');
        return;
    }
    
    isLoadingMessages = true;
    console.log('Loading messages for:', user1Name, 'and', user2Name);

    currentMonitorConversation = { user1Id, user2Id, user1Name, user2Name };

    // Update header
    document.getElementById('chatParticipants').innerHTML = `
        <i class="fa fa-user"></i> ${escapeHtml(user1Name)} 
        <i class="fa fa-exchange-alt" style="font-size: 14px; margin: 0 8px;"></i> 
        <i class="fa fa-user"></i> ${escapeHtml(user2Name)}
    `;

    // Update active state
    document.querySelectorAll('.chat-conv-item').forEach(item => {
        item.style.background = 'white';
    });
    
    const clickedItem = document.querySelector(`[data-user1="${user1Id}"][data-user2="${user2Id}"]`);
    if (clickedItem) {
        clickedItem.style.background = '#f8f9fa';
    }

    document.getElementById('chatActionsBar').style.display = 'flex';

    const messagesContainer = document.getElementById('chatMessagesContainer');
    messagesContainer.innerHTML = `
        <div class="loading-state">
            <i class="fa fa-spinner fa-spin"></i>
            <p>Memuat pesan...</p>
        </div>
    `;

    fetch(`admin_get_conversation_messages.php?user1_id=${user1Id}&user2_id=${user2Id}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            console.log('Messages data:', data);
            
            if (data.success && data.messages && data.messages.length > 0) {
                messagesContainer.innerHTML = '';
                document.getElementById('chatMessageCount').textContent = `${data.messages.length} pesan`;

                data.messages.forEach(msg => {
                    const isUser1 = msg.sender_id == user1Id;
                    const senderName = isUser1 ? user1Name : user2Name;
                    const messageTime = formatChatTime(msg.created_at);
                    const readStatus = msg.is_read == 1 ?
                        '<i class="fa fa-check-double" style="color: #4CAF50;"></i>' :
                        '<i class="fa fa-check"></i>';

                    const messageDiv = document.createElement('div');
                    messageDiv.style.marginBottom = '20px';
                    messageDiv.style.animation = 'fadeIn 0.3s';
                    
                    messageDiv.innerHTML = `
                        <div style="display: flex; gap: 10px; ${isUser1 ? 'flex-direction: row-reverse;' : ''}">
                            <div style="width: 36px; height: 36px; border-radius: 50%; background: ${isUser1 ? 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)' : 'linear-gradient(135deg, #764ba2 0%, #667eea 100%)'}; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 14px; flex-shrink: 0;">
                                ${senderName.charAt(0).toUpperCase()}
                            </div>
                            <div style="max-width: 60%;">
                                <div style="font-size: 11px; font-weight: 600; margin-bottom: 4px; color: #666; ${isUser1 ? 'text-align: right;' : ''}">
                                    ${escapeHtml(senderName)}
                                </div>
                                <div style="padding: 12px 16px; border-radius: 16px; ${isUser1 ? 'background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-bottom-right-radius: 4px;' : 'background: white; color: #333; border: 1px solid #e0e0e0; border-bottom-left-radius: 4px;'}">
                                    ${escapeHtml(msg.pesan)}
                                </div>
                                <div style="font-size: 11px; margin-top: 4px; color: #999; display: flex; align-items: center; gap: 6px; ${isUser1 ? 'justify-content: flex-end;' : ''}">
                                    <i class="fa fa-clock"></i> ${messageTime}
                                    ${isUser1 ? readStatus : ''}
                                </div>
                            </div>
                        </div>
                    `;

                    messagesContainer.appendChild(messageDiv);
                });

                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            } else {
                messagesContainer.innerHTML = `
                    <div class="empty-state">
                        <i class="fa fa-comments"></i>
                        <p>Belum ada pesan dalam percakapan ini</p>
                    </div>
                `;
                document.getElementById('chatMessageCount').textContent = '0 pesan';
            }
        })
        .catch(error => {
            console.error('Error loading messages:', error);
            messagesContainer.innerHTML = `
                <div class="empty-state">
                    <i class="fa fa-exclamation-circle"></i>
                    <p>Gagal memuat pesan</p>
                    <small style="color: #999;">${error.message}</small>
                </div>
            `;
        })
        .finally(() => {
            isLoadingMessages = false;
            console.log('Loading complete');
        });
}

function refreshChatList() {
    loadChatConversations();
}

function filterChatList() {
    const searchInput = document.getElementById('chatSearchInput').value.toLowerCase();
    const chatItems = document.querySelectorAll('.chat-conv-item');

    chatItems.forEach(item => {
        const text = item.textContent.toLowerCase();
        if (text.includes(searchInput)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

function exportChatHistory() {
    if (!currentMonitorConversation) return;

    const { user1Id, user2Id, user1Name, user2Name } = currentMonitorConversation;

    if (confirm(`Export chat antara ${user1Name} dan ${user2Name}?`)) {
        window.open(`admin_export_chat.php?user1_id=${user1Id}&user2_id=${user2Id}`, '_blank');
    }
}

function deleteChatHistory() {
    if (!currentMonitorConversation) return;

    const { user1Id, user2Id, user1Name, user2Name } = currentMonitorConversation;

    if (confirm(`⚠️ PERHATIAN!\n\nHapus semua chat antara ${user1Name} dan ${user2Name}?\n\nTindakan ini tidak dapat dibatalkan!`)) {
        fetch('admin_delete_chat.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `user1_id=${user1Id}&user2_id=${user2Id}`
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ Chat berhasil dihapus!');
                    loadChatConversations();
                    document.getElementById('chatMessagesContainer').innerHTML = `
                        <div class="empty-state">
                            <i class="fa fa-comments"></i>
                            <h3>Pilih Percakapan</h3>
                            <p>Klik salah satu percakapan di sebelah kiri untuk melihat chat</p>
                        </div>
                    `;
                    document.getElementById('chatActionsBar').style.display = 'none';
                    currentMonitorConversation = null;
                } else {
                    alert('❌ Gagal menghapus chat: ' + data.message);
                }
            })
            .catch(error => {
                alert('❌ Terjadi kesalahan!');
                console.error('Error:', error);
            });
    }
}

// ========== INITIALIZATION ==========
document.addEventListener('DOMContentLoaded', function () {
    console.log('Dashboard Admin JS loaded successfully');
});