// DOM Ready
document.addEventListener('DOMContentLoaded', function() {
    // ---- Theme Toggle ----
    const themeToggle = document.getElementById('themeToggle');
    const body = document.body;
    
    if (themeToggle) {
        // Check saved theme
        if (localStorage.getItem('theme') === 'dark') {
            body.classList.add('dark-mode');
            themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
        }
        
        themeToggle.addEventListener('click', function() {
            body.classList.toggle('dark-mode');
            if (body.classList.contains('dark-mode')) {
                localStorage.setItem('theme', 'dark');
                this.innerHTML = '<i class="fas fa-sun"></i>';
            } else {
                localStorage.setItem('theme', 'light');
                this.innerHTML = '<i class="fas fa-moon"></i>';
            }
        });
    }
    
    // ---- Login Modal ----
    const loginLink = document.getElementById('loginLink');
    const loginModal = document.getElementById('loginModal');
    
    if (loginLink && loginModal) {
        loginLink.addEventListener('click', function(e) {
            e.preventDefault();
            loginModal.classList.add('show');
            document.body.style.overflow = 'hidden';
        });
    }
    
    // ---- Add Post Modal ----
    const addPostBtn = document.getElementById('addPostBtn');
    const addModal = document.getElementById('addPostModal');
    const closeBtns = document.querySelectorAll('.close-modal');
    
    if (addPostBtn && addModal) {
        addPostBtn.addEventListener('click', function() {
            addModal.classList.add('show');
            document.body.style.overflow = 'hidden';
        });
    }
    
    // Close buttons for all modals
    closeBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const modal = this.closest('.modal');
            if (modal) {
                modal.classList.remove('show');
                document.body.style.overflow = '';
            }
        });
    });
    
    // Close modal on outside click
    window.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal')) {
            e.target.classList.remove('show');
            document.body.style.overflow = '';
        }
    });
    
    // ---- Filter System ----
    const filterBtns = document.querySelectorAll('.filter-btn');
    const posts = document.querySelectorAll('.post-item');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const filter = this.dataset.filter;
            
            posts.forEach(post => {
                if (filter === 'all' || post.dataset.category === filter) {
                    post.style.display = 'block';
                } else {
                    post.style.display = 'none';
                }
            });
        });
    });
    
    // ---- Post Detail Popup ----
    const detailModal = document.getElementById('postDetailModal');
    const detailContent = document.getElementById('postDetailContent');
    
    if (detailModal && detailContent) {
        posts.forEach(post => {
            post.addEventListener('click', function(e) {
                // Ignore click on delete button
                if (e.target.closest('.delete-btn')) return;
                
                const img = this.querySelector('img');
                const category = this.dataset.category;
                const caption = img.alt || 'No caption';
                
                // Get location and date from the post (if available)
                // For now, we'll use generic values
                detailContent.innerHTML = `
                    <div class="post-detail-content">
                        <img src="${img.src}" alt="${caption}" loading="lazy">
                        <div class="detail-info">
                            <p class="detail-category">🏷️ ${category}</p>
                            <p>${caption}</p>
                            <p class="detail-location"><i class="fas fa-map-marker-alt"></i> Nature</p>
                            <p class="detail-date">📅 ${new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })}</p>
                        </div>
                    </div>
                `;
                
                detailModal.classList.add('show');
                document.body.style.overflow = 'hidden';
            });
        });
    }
    
    // ---- Auto-hide messages ----
    setTimeout(() => {
        const messages = document.querySelectorAll('.success-message, .error-message');
        messages.forEach(msg => {
            msg.style.transition = 'opacity 0.5s';
            msg.style.opacity = '0';
            setTimeout(() => msg.remove(), 500);
        });
    }, 4000);
    
    // ---- Close modals with Escape key ----
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal.show').forEach(modal => {
                modal.classList.remove('show');
                document.body.style.overflow = '';
            });
        }
    });
    
    // ---- File input preview (optional) ----
    const fileInput = document.querySelector('input[type="file"]');
    if (fileInput) {
        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // You can add a preview here if you want
                };
                reader.readAsDataURL(file);
            }
        });
    }
});