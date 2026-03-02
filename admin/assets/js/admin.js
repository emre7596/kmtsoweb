// Admin Panel JavaScript

// Confirm delete
function confirmDelete(message = 'Bu öğeyi silmek istediğinize emin misiniz?') {
    return confirm(message);
}

// Image preview
function previewImage(input, previewId) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById(previewId).src = e.target.result;
            document.getElementById(previewId).style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Toggle sidebar on mobile
function toggleSidebar() {
    document.querySelector('.admin-sidebar').classList.toggle('active');
}

// Auto-hide alerts
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
});

// Toggle nav group (accordion)
function toggleNavGroup(header) {
    const navGroup = header.closest('.nav-group');
    navGroup.classList.toggle('expanded');
    
    // Save state to localStorage
    const groupName = header.querySelector('span').textContent.trim();
    const isExpanded = navGroup.classList.contains('expanded');
    localStorage.setItem('navGroup_' + groupName, isExpanded ? 'expanded' : 'collapsed');
}

// Restore nav group state from localStorage
document.addEventListener('DOMContentLoaded', function() {
    const navGroups = document.querySelectorAll('.nav-group');
    navGroups.forEach(group => {
        const header = group.querySelector('.nav-group-header');
        if (header) {
            const groupName = header.querySelector('span').textContent.trim();
            const savedState = localStorage.getItem('navGroup_' + groupName);
            
            // If no saved state and group has active item, expand it
            if (!savedState) {
                const hasActive = group.querySelector('.nav-item.active');
                if (hasActive) {
                    group.classList.add('expanded');
                }
            } else if (savedState === 'expanded') {
                group.classList.add('expanded');
            }
        }
    });
});



