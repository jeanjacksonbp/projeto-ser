document.addEventListener("DOMContentLoaded", function() {
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('sidebarToggle');
    const toggleIcon = document.getElementById('sidebarToggleIcon');
    // Sidebar retrátil desktop
    if (toggleBtn && sidebar && toggleIcon) {
        toggleBtn.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            document.body.classList.toggle('sidebar-collapsed'); // <-- Adicione esta linha
            if (sidebar.classList.contains('collapsed')) {
                toggleIcon.classList.remove('fa-angle-left');
                toggleIcon.classList.add('fa-angle-right');
            } else {
                toggleIcon.classList.remove('fa-angle-right');
                toggleIcon.classList.add('fa-angle-left');
            }
        });
    }

    // Sidebar mobile
    const mobileToggle = document.getElementById('sidebarMobileToggle');
    const mobileDropdown = document.getElementById('mobileDropdownMenu');
    if (mobileToggle) {
        mobileToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            document.body.classList.toggle('sidebar-mobile-open');
        });
    }
    // Fecha sidebar mobile ao clicar fora
    document.addEventListener('click', function(e) {
        if (window.innerWidth <= 991 && document.body.classList.contains('sidebar-mobile-open')) {
            const sidebar = document.getElementById('sidebar');
            const mobileToggle = document.getElementById('sidebarMobileToggle');
            if (!sidebar.contains(e.target) && !mobileToggle.contains(e.target)) {
                document.body.classList.remove('sidebar-mobile-open');
            }
        }
    });

    // Dropdown mobile menu
    if (mobileToggle && mobileDropdown) {
        mobileToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            if (mobileDropdown.style.display === "none" || mobileDropdown.style.display === "") {
                mobileDropdown.style.display = "block";
            } else {
                mobileDropdown.style.display = "none";
            }
        });
        // Fecha ao clicar fora
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 991 && mobileDropdown.style.display === "block") {
                if (!mobileDropdown.contains(e.target) && e.target !== mobileToggle) {
                    mobileDropdown.style.display = "none";
                }
            }
        });
    }
});

function toggleSenha(id, btn) {
    const input = document.getElementById(id);
    const icon = btn.querySelector('i');
    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = "password";
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}