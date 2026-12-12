document.addEventListener('DOMContentLoaded', function () {
    // Toggle sidebar mobile
    const sidebar = document.getElementById('adminSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const toggleBtn = document.getElementById('sidebarToggleBtn');

    if (sidebar && toggleBtn) {
        const closeSidebar = function () {
            sidebar.classList.remove('show');
            if (backdrop) backdrop.classList.remove('show');
        };

        toggleBtn.addEventListener('click', function () {
            sidebar.classList.toggle('show');
            if (backdrop) backdrop.classList.toggle('show');
        });

        if (backdrop) {
            backdrop.addEventListener('click', closeSidebar);
        }
    }

    // Helper preview gambar sebelum upload
    function setupImagePreview(inputId, previewId, placeholderId, filenameId) {
        const imageInput = document.getElementById(inputId);
        const previewImg = document.getElementById(previewId);
        const previewPlaceholder = document.getElementById(placeholderId);
        const previewFilename = document.getElementById(filenameId);

        if (!imageInput || !previewImg) return;

        imageInput.addEventListener('change', function (event) {
            const file = event.target.files && event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                previewImg.src = e.target.result;
                previewImg.classList.remove('d-none');
                if (previewPlaceholder) {
                    previewPlaceholder.classList.add('d-none');
                }
                if (previewFilename) {
                    const sizeKb = (file.size / 1024).toFixed(1);
                    previewFilename.textContent = `${file.name} (${sizeKb} KB)`;
                    previewFilename.classList.remove('d-none');
                }
            };
            reader.readAsDataURL(file);
        });
    }

    setupImagePreview('gambar', 'gambarPreview', 'gambarPlaceholder', 'gambarFilename');
    setupImagePreview('avatar', 'avatarPreview', 'avatarPlaceholder', 'avatarFilename');

    // Toggle lihat/sembunyikan password pada form login
    const togglePasswordBtn = document.getElementById('togglePasswordBtn');
    const passwordInput = document.getElementById('password');
    if (togglePasswordBtn && passwordInput) {
        togglePasswordBtn.addEventListener('click', function () {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            const icon = togglePasswordBtn.querySelector('i');
            if (icon) {
                icon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
            }
        });
    }
});
