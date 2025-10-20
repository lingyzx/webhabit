// Dark Mode Toggle
document.addEventListener('DOMContentLoaded', function() {
    const themeToggle = document.getElementById('themeToggle');
    const htmlElement = document.documentElement;
    
    // Load saved theme atau default light
    const savedTheme = localStorage.getItem('theme') || 'light';
    htmlElement.setAttribute('data-theme', savedTheme);
    updateThemeIcon(savedTheme);
    
    // Toggle theme
    if (themeToggle) {
        themeToggle.addEventListener('click', function() {
            const currentTheme = htmlElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            
            htmlElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
            
            // Save ke database jika user login
            saveThemePreference(newTheme);
        });
    }
    
    function updateThemeIcon(theme) {
        if (themeToggle) {
            themeToggle.textContent = theme === 'light' ? '🌙' : '☀️';
        }
    }
    
    function saveThemePreference(theme) {
        // Opsional: simpan ke database via AJAX
        fetch('../api/save_theme.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'theme=' + theme
        }).catch(err => console.log('Theme preference not saved to DB'));
    }
});

// Filter Habits by Category
function filterHabits(category) {
    const habitCards = document.querySelectorAll('.habit-card');
    const filterButtons = document.querySelectorAll('.filter-btn');
    
    // Update active button
    filterButtons.forEach(btn => {
        btn.classList.remove('active');
        if (btn.getAttribute('data-category') === category) {
            btn.classList.add('active');
        }
    });
    
    // Filter cards
    habitCards.forEach(card => {
        if (category === 'semua' || card.getAttribute('data-category') === category) {
            card.style.display = 'block';
            card.style.animation = 'fadeInUp 0.5s ease';
        } else {
            card.style.display = 'none';
        }
    });
}

// Toggle Progress Checkbox
function toggleProgress(habitId, checkbox) {
    const today = new Date().toISOString().split('T')[0];
    const status = checkbox.checked ? 'selesai' : 'belum';
    
    // Show loading state
    checkbox.disabled = true;
    
    // Send AJAX request
    fetch('../api/save_progress.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `habit_id=${habitId}&tanggal=${today}&status=${status}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success feedback
            showNotification('Progress berhasil disimpan!', 'success');
            
            // Update stats if on dashboard
            if (typeof updateStats === 'function') {
                updateStats();
            }
        } else {
            // Revert checkbox
            checkbox.checked = !checkbox.checked;
            showNotification('Gagal menyimpan progress', 'error');
        }
    })
    .catch(error => {
        checkbox.checked = !checkbox.checked;
        showNotification('Terjadi kesalahan', 'error');
    })
    .finally(() => {
        checkbox.disabled = false;
    });
}

// Show Notification
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 1.5rem;
        background: ${type === 'success' ? '#68D391' : '#FC8181'};
        color: white;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        z-index: 9999;
        animation: slideInRight 0.3s ease;
        font-weight: 500;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Add CSS animations for notifications
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Confirm Delete
function confirmDelete(habitId, habitName) {
    if (confirm(`Apakah kamu yakin ingin menghapus kebiasaan "${habitName}"?\n\nSemua progress yang terkait akan ikut terhapus.`)) {
        window.location.href = `delete_habit.php?id=${habitId}`;
    }
}

// Form Validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return true;
    
    const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            isValid = false;
            input.style.borderColor = '#FC8181';
            input.addEventListener('input', function() {
                this.style.borderColor = '';
            }, { once: true });
        }
    });
    
    if (!isValid) {
        showNotification('Mohon lengkapi semua field yang wajib diisi', 'error');
    }
    
    return isValid;
}

// Update Stats (for dashboard)
function updateStats() {
    fetch('../api/get_stats.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update stat cards
                const totalHabitsEl = document.getElementById('totalHabits');
                const todayCompleteEl = document.getElementById('todayComplete');
                const consistencyEl = document.getElementById('consistency');
                
                if (totalHabitsEl) totalHabitsEl.textContent = data.total_habits;
                if (todayCompleteEl) todayCompleteEl.textContent = data.today_complete;
                if (consistencyEl) consistencyEl.textContent = data.consistency + '%';
            }
        })
        .catch(error => console.error('Error updating stats:', error));
}

// Auto-hide alerts
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.animation = 'slideUp 0.3s ease';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
});

// Add slideUp animation
const slideUpStyle = document.createElement('style');
slideUpStyle.textContent = `
    @keyframes slideUp {
        from {
            opacity: 1;
            transform: translateY(0);
        }
        to {
            opacity: 0;
            transform: translateY(-20px);
        }
    }
`;
document.head.appendChild(slideUpStyle);