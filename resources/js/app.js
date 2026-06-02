import './bootstrap';

// SweetAlert Session Alert Handler
document.addEventListener('DOMContentLoaded', () => {
    const body = document.body;
    if (body) {
        const successMessage = body.getAttribute('data-success');
        if (successMessage && typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Berhasil!',
                text: successMessage,
                icon: 'success',
                confirmButtonColor: '#ec4899',
                background: '#ffffff',
                customClass: {
                    popup: 'rounded-2xl border border-pink-50 shadow-xl',
                    confirmButton: 'rounded-xl px-5 py-2.5 font-medium text-white'
                }
            });
        }
    }
});

// Global Function to Confirm Book Deletion (using SweetAlert2)
window.confirmDelete = function(id, title) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Hapus Buku?',
            html: `Apakah Anda yakin ingin menghapus buku <strong class="text-pink-600">"${title}"</strong>?<br>Tindakan ini tidak dapat dibatalkan.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            background: '#ffffff',
            customClass: {
                popup: 'rounded-2xl border border-pink-50 shadow-xl',
                confirmButton: 'rounded-xl px-5 py-2.5 font-medium text-white',
                cancelButton: 'rounded-xl px-5 py-2.5 font-medium text-white'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('delete-form-' + id);
                if (form) {
                    form.submit();
                }
            }
        });
    }
};

// Global Function to Preview Image Upload
window.previewImage = function(event) {
    const input = event.target;
    const reader = new FileReader();
    
    reader.onload = function(){
        const dataURL = reader.result;
        const img = document.getElementById('cover-preview-img');
        const placeholder = document.getElementById('cover-placeholder');
        const previewWrapper = document.getElementById('cover-preview-wrapper');
        
        if (img) {
            img.src = dataURL;
            img.classList.remove('hidden');
        }
        if (placeholder) {
            placeholder.classList.add('hidden');
        }
        if (previewWrapper) {
            previewWrapper.classList.remove('border-dashed');
            previewWrapper.classList.add('border-solid', 'border-pink-100');
        }
    };
    
    if (input.files && input.files[0]) {
        reader.readAsDataURL(input.files[0]);
    }
};
