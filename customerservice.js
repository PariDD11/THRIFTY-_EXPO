// customerservice.js - Complete JavaScript for Customer Service System

// Data kategori layanan
const serviceCategories = {
    'tracking': {
        title: 'Pelacakan Pesanan',
        icon: 'fas fa-truck',
        hint: 'Sertakan nomor resi dan tanggal estimasi pengiriman',
        showUpload: false
    },
    'refund': {
        title: 'Pengembalian Dana',
        icon: 'fas fa-undo-alt',
        hint: 'Sertakan nomor pesanan dan alasan pengembalian dana',
        showUpload: true
    },
    'komplain': {
        title: 'Komplain Barang',
        icon: 'fas fa-exclamation-triangle',
        hint: 'Jelaskan kondisi barang dan sertakan foto/video sebagai bukti',
        showUpload: true
    },
    'verifikasi': {
        title: 'Verifikasi Pembayaran',
        icon: 'fas fa-credit-card',
        hint: 'Sertakan bukti transfer dan nomor pesanan',
        showUpload: true
    },
    'dompet': {
        title: 'Dompet Digital & PayLater',
        icon: 'fas fa-wallet',
        hint: 'Jelaskan masalah dengan dompet digital atau PayLater Anda',
        showUpload: false
    },
    'akun': {
        title: 'Pemulihan Akun',
        icon: 'fas fa-user-shield',
        hint: 'Sertakan email terdaftar dan informasi akun Anda',
        showUpload: false
    },
    'banding': {
        title: 'Banding Blokir Akun',
        icon: 'fas fa-ban',
        hint: 'Jelaskan alasan pengajuan banding dan kronologi kejadian',
        showUpload: true
    },
    'mediasi': {
        title: 'Penengah Konflik (Mediasi)',
        icon: 'fas fa-balance-scale',
        hint: 'Jelaskan perselisihan dengan penjual/pembeli dan lampirkan bukti chat',
        showUpload: true
    },
    'bukti': {
        title: 'Pemeriksa Bukti Klaim',
        icon: 'fas fa-file-video',
        hint: 'Upload video unboxing atau foto bukti untuk klaim Anda',
        showUpload: true
    },
    'livechat': {
        title: 'Live Chat Support',
        icon: 'fas fa-comments',
        hint: 'Jelaskan masalah Anda dan kami akan hubungkan dengan agen',
        showUpload: false
    },
    'general': {
        title: 'Pertanyaan Umum',
        icon: 'fas fa-question-circle',
        hint: 'Jelaskan pertanyaan atau masalah Anda',
        showUpload: false
    }
};

// Fungsi untuk membuka modal
function openModal(modalType) {
    const modalId = modalType + 'Modal';
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden'; // Prevent background scroll
    }
}

// Fungsi untuk menutup modal
function closeModal(modalType) {
    const modalId = modalType + 'Modal';
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = ''; // Restore scroll
        
        // Reset form jika menutup form tiket
        if (modalType === 'tiketForm') {
            document.getElementById('tiketForm').reset();
            document.getElementById('filePreview').innerHTML = '';
        }
    }
}

// Fungsi untuk membuka form tiket berdasarkan kategori
function openTicketForm(category) {
    const categoryData = serviceCategories[category];
    
    if (!categoryData) {
        console.error('Kategori tidak ditemukan:', category);
        return;
    }
    
    // Set judul dan icon
    document.getElementById('formTitle').innerHTML = 
        `<i class="${categoryData.icon}"></i> ${categoryData.title}`;
    
    // Set kategori (hidden field)
    document.getElementById('kategori').value = categoryData.title;
    
    // Set hint untuk textarea
    document.getElementById('pesanHint').textContent = categoryData.hint;
    
    // Show/hide upload section
    const uploadSection = document.getElementById('uploadSection');
    if (categoryData.showUpload) {
        uploadSection.style.display = 'block';
    } else {
        uploadSection.style.display = 'none';
    }
    
    // Set default prioritas berdasarkan kategori
    if (category === 'akun' || category === 'banding' || category === 'mediasi') {
        document.getElementById('p_sedang').checked = true;
    } else if (category === 'komplain' || category === 'bukti') {
        document.getElementById('p_tinggi').checked = true;
    } else {
        document.getElementById('p_rendah').checked = true;
    }
    
    // Reset form
    document.getElementById('subjek').value = '';
    document.getElementById('pesan').value = '';
    document.getElementById('filePreview').innerHTML = '';
    
    // Buka modal
    openModal('tiketForm');
}

// Toggle FAQ item
function toggleFaq(element) {
    element.classList.toggle('active');
}

// Handle file selection
let selectedFile = null;

function handleFileSelect(event) {
    const file = event.target.files[0];
    if (!file) return;
    
    const maxSize = 5 * 1024 * 1024; // 5MB
    const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'video/mp4'];
    
    // Validasi ukuran
    if (file.size > maxSize) {
        alert('❌ Ukuran file maksimal 5MB!');
        event.target.value = '';
        return;
    }
    
    // Validasi tipe
    if (!allowedTypes.includes(file.type)) {
        alert('❌ Format file tidak didukung! Gunakan JPG, PNG, atau MP4');
        event.target.value = '';
        return;
    }
    
    selectedFile = file;
    
    // Preview file
    const preview = document.getElementById('filePreview');
    const fileIcon = file.type.startsWith('image/') ? 'fa-image' : 'fa-video';
    
    preview.innerHTML = `
        <div class="file-preview">
            <i class="fas ${fileIcon}"></i>
            <span class="file-name">${file.name}</span>
            <button type="button" class="remove-file" onclick="removeFile()">
                <i class="fas fa-times"></i> Hapus
            </button>
        </div>
    `;
}

// Remove selected file
function removeFile() {
    selectedFile = null;
    document.getElementById('fileInput').value = '';
    document.getElementById('filePreview').innerHTML = '';
}

// Validasi form sebelum submit
function validateForm() {
    const subjek = document.getElementById('subjek').value.trim();
    const pesan = document.getElementById('pesan').value.trim();
    const kategori = document.getElementById('kategori').value.trim();
    
    if (!kategori) {
        alert('❌ Kategori tidak boleh kosong!');
        return false;
    }
    
    if (!subjek || subjek.length < 10) {
        alert('❌ Subjek minimal 10 karakter!');
        document.getElementById('subjek').focus();
        return false;
    }
    
    if (!pesan || pesan.length < 20) {
        alert('❌ Detail permasalahan minimal 20 karakter!');
        document.getElementById('pesan').focus();
        return false;
    }
    
    // Disable tombol submit dan ubah teks
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
    
    return true;
}

// Close modal saat klik di luar modal content
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        const modals = ['chatbot', 'livechat', 'faq', 'tiketForm'];
        modals.forEach(modal => {
            if (event.target.id === modal + 'Modal') {
                closeModal(modal);
            }
        });
    }
}

// Keyboard shortcut: ESC untuk close modal
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const activeModal = document.querySelector('.modal.active');
        if (activeModal) {
            const modalType = activeModal.id.replace('Modal', '');
            closeModal(modalType);
        }
    }
});

// Auto-hide alert after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-20px)';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
});

// Character counter untuk textarea (optional enhancement)
const pesanTextarea = document.getElementById('pesan');
if (pesanTextarea) {
    pesanTextarea.addEventListener('input', function() {
        const length = this.value.length;
        const hint = document.getElementById('pesanHint');
        if (length < 20) {
            hint.style.color = '#dc3545';
            hint.textContent = `Minimal 20 karakter (${length}/20)`;
        } else {
            hint.style.color = '#28a745';
            hint.textContent = `${length} karakter - Baik! Jelaskan lebih detail jika perlu`;
        }
    });
}

console.log('✅ Customer Service System Loaded Successfully!');