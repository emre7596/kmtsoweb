// Main JavaScript File
document.addEventListener('DOMContentLoaded', async function() {
    // Header scroll effect
    const header = document.querySelector('.header');
    const headerWrapper = document.querySelector('.header-wrapper');
    if (header && header.classList.contains('header-absolute')) {
        const topBarHeight = document.querySelector('.top-bar')?.offsetHeight || 0;
        const subNavHeight = document.querySelector('.sub-nav-bar')?.offsetHeight || 0;
        const totalTopHeight = topBarHeight + subNavHeight;
        
        window.addEventListener('scroll', () => {
            if (window.scrollY > totalTopHeight) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    }
    
    // Mobile menu toggle
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const navMenu = document.getElementById('mainNavMenu');
    
    if (mobileMenuToggle && navMenu) {
        mobileMenuToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!navMenu.contains(e.target) && !mobileMenuToggle.contains(e.target)) {
                navMenu.classList.remove('active');
            }
        });
    }
    
    // Mega Menu Category Switching
    const categories = document.querySelectorAll('.mega-menu-category');
    const panels = document.querySelectorAll('.mega-menu-panel');
    
    if (categories.length > 0 && panels.length > 0) {
        categories.forEach(category => {
            category.addEventListener('mouseenter', function() {
                const categoryId = this.getAttribute('data-category-id');
                
                // Remove active class from all
                categories.forEach(c => c.classList.remove('active'));
                panels.forEach(p => p.classList.remove('active'));
                
                // Add active class to current
                this.classList.add('active');
                const panel = document.querySelector(`.mega-menu-panel[data-panel-id="${categoryId}"]`);
                if (panel) {
                    panel.classList.add('active');
                }
            });
        });
    }
    
    // Mega Menu Hover/Click Events
    const navItems = document.querySelectorAll('.has-submenu');
    const megaMenus = document.querySelectorAll('.mega-menu');
    const megaMenuCloseBtns = document.querySelectorAll('.mega-menu-close');
    
    navItems.forEach((navItem, index) => {
        const megaMenu = navItem.querySelector('.mega-menu');
        const navLink = navItem.querySelector('.has-submenu-link');
        
        if (megaMenu && navLink) {
            // Show mega menu on hover
            navItem.addEventListener('mouseenter', () => {
                megaMenu.classList.add('active');
            });
            
            // Hide mega menu when mouse leaves
            navItem.addEventListener('mouseleave', (e) => {
                // Check if mouse is leaving to a child element
                if (!navItem.contains(e.relatedTarget)) {
                    megaMenu.classList.remove('active');
                }
            });
            
            // Keep menu open when hovering over mega menu
            megaMenu.addEventListener('mouseenter', () => {
                megaMenu.classList.add('active');
            });
            
            megaMenu.addEventListener('mouseleave', () => {
                megaMenu.classList.remove('active');
            });
        }
    });
    
    // Close mega menu buttons
    megaMenuCloseBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const megaMenu = btn.closest('.mega-menu');
            if (megaMenu) {
                megaMenu.classList.remove('active');
            }
        });
    });
    
    // Search form handling
    const searchForm = document.getElementById('headerSearchForm');
    const searchInput = document.getElementById('headerSearchInput');
    const searchScope = document.getElementById('searchScope');
    
    if (searchForm && searchInput && searchScope) {
        // Set search scope based on current page
        const currentPage = window.location.pathname.split('/').pop() || 'index.php';
        if (currentPage === 'index.php') {
            searchScope.value = 'all';
        } else {
            searchScope.value = 'page';
        }
        
        // Handle form submission
        searchForm.addEventListener('submit', function(e) {
            const query = searchInput.value.trim();
            if (!query) {
                e.preventDefault();
                return false;
            }
        });
    }
    
    // Tab switching
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabPanes = document.querySelectorAll('.tab-pane');
    
    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            const targetTab = button.dataset.tab;
            
            // Remove active class from all buttons and panes
            tabButtons.forEach(btn => btn.classList.remove('active'));
            tabPanes.forEach(pane => pane.classList.remove('active'));
            
            // Add active class to clicked button and corresponding pane
            button.classList.add('active');
            const targetPane = document.getElementById(targetTab);
            if (targetPane) {
                targetPane.classList.add('active');
            }
        });
    });
    
    // Load content
    await loadAllContent();
    
    // Update page views
    try {
        await API.updatePageViews();
        await loadPageViews();
    } catch (error) {
        console.error('Error updating page views:', error);
    }
    
    // Load settings
    await loadSettings();
    
    // Load quick links
    await loadQuickLinks();
    
    // Load statistics
    await loadStatistics();
    
    // Load partners
    await loadPartners();
    
    // Load istirakler
    await loadIstirakler();
    
    // Load gallery
    await loadGallery();
    
    // Load city indicators (map and charts)
    if (typeof initCityMapSection === 'function') {
        initCityMapSection();
    }
    
    // Animate statistics
    animateStatistics();

    // Global focus handler for deep links
    applyContentAnchors();
    focusContentFromQuery();
});

function slugifyHeading(text) {
    return text
        .toLowerCase()
        .replace(/ğ/g, 'g')
        .replace(/ü/g, 'u')
        .replace(/ş/g, 's')
        .replace(/ı/g, 'i')
        .replace(/ö/g, 'o')
        .replace(/ç/g, 'c')
        .replace(/[^a-z0-9\s-]/g, '')
        .trim()
        .replace(/\s+/g, '-');
}

function applyContentAnchors() {
    const containers = document.querySelectorAll('.page-content, .document-card, .registry-content, article, main');
    containers.forEach((container) => {
        const headings = container.querySelectorAll('h2, h3, h4, h5');
        headings.forEach((h) => {
            if (!h.getAttribute('id')) {
                const id = slugifyHeading(h.textContent || '');
                if (id) {
                    h.setAttribute('id', id);
                }
            }
        });
    });
}

function focusContentFromQuery() {
    const params = new URLSearchParams(window.location.search);
    let focus = params.get('focus');
    if (!focus) return;
    focus = decodeURIComponent(focus);
    const focusSlug = slugifyHeading(focus);

    let target = document.getElementById(focus) || document.getElementById(focusSlug);
    if (!target) {
        const containers = document.querySelectorAll('.page-content, .document-card, .registry-content, article, main');
        for (const container of containers) {
            const headings = container.querySelectorAll('h2, h3, h4, h5');
            for (const h of headings) {
                const headingText = (h.textContent || '').toLowerCase();
                if (headingText.includes(focus.toLowerCase())) {
                    target = h;
                    break;
                }
            }
            if (target) break;
        }
    }
    if (!target) return;
    target.classList.add('content-focus');
    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    setTimeout(() => target.classList.remove('content-focus'), 4000);
}

// Load all content
async function loadAllContent() {
    // Load news
    await loadNews();
    
    // Load announcements
    await loadAnnouncements();
    
    // Load events
    await loadEvents();
}

// Load News
async function loadNews() {
    try {
        const data = await API.getNews(10); // Get more items for slider
        const slider = document.getElementById('haberlerGrid');
        
        if (!slider || !data.news) return;
        
        if (data.news.length === 0) {
            slider.innerHTML = '<p style="text-align: center; padding: 40px; color: #999;">Henüz haber bulunmamaktadır.</p>';
            return;
        }
        
        slider.innerHTML = '';
        slider.style.transform = 'translateX(0)';
        
        data.news.forEach(item => {
            const newsItem = document.createElement('div');
            newsItem.className = 'news-slide';
            const coverImage = item.cover_image || item.image_url || '';
            
            // Format date with day name
            const date = new Date(item.created_at);
            const dayNames = ['Pazar', 'Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma', 'Cumartesi'];
            const monthNames = ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'];
            const day = String(date.getDate()).padStart(2, '0');
            const formattedDate = `${day} ${monthNames[date.getMonth()]} ${date.getFullYear()} ${dayNames[date.getDay()]}`;
            
            newsItem.innerHTML = `
                <a href="haber-detay.php?id=${item.id}" class="news-slide-link">
                    ${coverImage ? 
                        `<img src="${coverImage}" alt="${item.title}" class="news-slide-image" onerror="console.error('Image load error for:', '${coverImage}'); this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22220%22%3E%3Crect fill=%22%23e0e0e0%22 width=%22400%22 height=%22220%22/%3E%3Ctext fill=%22%23999%22 font-family=%22Arial%22 font-size=%2214%22 x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dominant-baseline=%22middle%22%3EResim Yok%3C/text%3E%3C/svg%3E';">` : 
                        `<div class="news-slide-placeholder"><i class="fas fa-image"></i></div>`
                    }
                    <div class="news-slide-date">${formattedDate}</div>
                    <h3 class="news-slide-title">${item.title}</h3>
                    <p class="news-slide-summary">${item.summary || item.content.substring(0, 150) + '...'}</p>
                </a>
            `;
            slider.appendChild(newsItem);
        });
        
        // Initialize slider navigation
        initNewsSlider();
    } catch (error) {
        console.error('Error loading news:', error);
    }
}

let currentNewsIndex = 0;
let newsSlides = [];

function initNewsSlider() {
    const slider = document.getElementById('haberlerGrid');
    if (!slider) return;
    
    newsSlides = Array.from(slider.querySelectorAll('.news-slide'));
    const totalSlides = newsSlides.length;
    
    if (totalSlides === 0) return;
    
    // Show first 2 slides
    updateNewsSlider();
    
    // Navigation buttons
    const prevBtn = document.getElementById('prevNews');
    const nextBtn = document.getElementById('nextNews');
    
    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            if (currentNewsIndex > 0) {
                currentNewsIndex--;
                updateNewsSlider();
            }
        });
    }
    
    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            const maxIndex = Math.max(0, totalSlides - 2);
            if (currentNewsIndex < maxIndex) {
                currentNewsIndex++;
                updateNewsSlider();
            }
        });
    }
}

function updateNewsSlider() {
    newsSlides.forEach((slide, index) => {
        if (index >= currentNewsIndex && index < currentNewsIndex + 2) {
            slide.style.display = 'block';
        } else {
            slide.style.display = 'none';
        }
    });
    
    // Update button states
    const prevBtn = document.getElementById('prevNews');
    const nextBtn = document.getElementById('nextNews');
    const totalSlides = newsSlides.length;
    
    if (prevBtn) {
        prevBtn.style.opacity = currentNewsIndex > 0 ? '1' : '0.5';
        prevBtn.style.pointerEvents = currentNewsIndex > 0 ? 'auto' : 'none';
    }
    
    if (nextBtn) {
        const maxIndex = Math.max(0, totalSlides - 2);
        nextBtn.style.opacity = currentNewsIndex < maxIndex ? '1' : '0.5';
        nextBtn.style.pointerEvents = currentNewsIndex < maxIndex ? 'auto' : 'none';
    }
}

// Load Announcements
async function loadAnnouncements() {
    try {
        const data = await API.getAnnouncements(10); // Get more items for slider
        const slider = document.getElementById('duyurularGrid');
        
        if (!slider || !data.announcements) return;
        
        if (data.announcements.length === 0) {
            slider.innerHTML = '<p style="text-align: center; padding: 40px; color: #999;">Henüz duyuru bulunmamaktadır.</p>';
            return;
        }
        
        slider.innerHTML = '';
        slider.style.transform = 'translateX(0)';
        
        data.announcements.forEach(item => {
            const announcementItem = document.createElement('div');
            announcementItem.className = 'news-slide';
            
            // Format date with day name
            const date = new Date(item.created_at);
            const dayNames = ['Pazar', 'Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma', 'Cumartesi'];
            const monthNames = ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'];
            const day = String(date.getDate()).padStart(2, '0');
            const formattedDate = `${day} ${monthNames[date.getMonth()]} ${date.getFullYear()} ${dayNames[date.getDay()]}`;
            
            announcementItem.innerHTML = `
                <a href="duyuru-detay.php?id=${item.id}" class="news-slide-link">
                    <div class="news-slide-date">${formattedDate}</div>
                    <h3 class="news-slide-title">${item.title}</h3>
                    <p class="news-slide-summary announcement-summary">${item.summary || item.content.substring(0, 150) + '...'}</p>
                </a>
            `;
            slider.appendChild(announcementItem);
        });
        
        // Initialize slider navigation
        initAnnouncementsSlider();
    } catch (error) {
        console.error('Error loading announcements:', error);
    }
}

let currentAnnouncementsIndex = 0;
let announcementsSlides = [];

function initAnnouncementsSlider() {
    const slider = document.getElementById('duyurularGrid');
    if (!slider) return;
    
    announcementsSlides = Array.from(slider.querySelectorAll('.news-slide'));
    const totalSlides = announcementsSlides.length;
    
    if (totalSlides === 0) return;
    
    // Show first 2 slides
    updateAnnouncementsSlider();
    
    // Navigation buttons
    const prevBtn = document.getElementById('prevAnnouncements');
    const nextBtn = document.getElementById('nextAnnouncements');
    
    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            if (currentAnnouncementsIndex > 0) {
                currentAnnouncementsIndex--;
                updateAnnouncementsSlider();
            }
        });
    }
    
    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            const maxIndex = Math.max(0, totalSlides - 2);
            if (currentAnnouncementsIndex < maxIndex) {
                currentAnnouncementsIndex++;
                updateAnnouncementsSlider();
            }
        });
    }
}

function updateAnnouncementsSlider() {
    announcementsSlides.forEach((slide, index) => {
        if (index >= currentAnnouncementsIndex && index < currentAnnouncementsIndex + 2) {
            slide.style.display = 'block';
        } else {
            slide.style.display = 'none';
        }
    });
    
    // Update button states
    const prevBtn = document.getElementById('prevAnnouncements');
    const nextBtn = document.getElementById('nextAnnouncements');
    const totalSlides = announcementsSlides.length;
    
    if (prevBtn) {
        prevBtn.style.opacity = currentAnnouncementsIndex > 0 ? '1' : '0.5';
        prevBtn.style.pointerEvents = currentAnnouncementsIndex > 0 ? 'auto' : 'none';
    }
    
    if (nextBtn) {
        const maxIndex = Math.max(0, totalSlides - 2);
        nextBtn.style.opacity = currentAnnouncementsIndex < maxIndex ? '1' : '0.5';
        nextBtn.style.pointerEvents = currentAnnouncementsIndex < maxIndex ? 'auto' : 'none';
    }
}

// Load Events
async function loadEvents() {
    try {
        const data = await API.getEvents(10); // Get more items for slider
        const slider = document.getElementById('etkinliklerGrid');
        
        if (!slider || !data.events) return;
        
        if (data.events.length === 0) {
            slider.innerHTML = '<p style="text-align: center; padding: 40px; color: #999;">Henüz etkinlik bulunmamaktadır.</p>';
            return;
        }
        
        slider.innerHTML = '';
        slider.style.transform = 'translateX(0)';
        
        data.events.forEach(item => {
            const eventItem = document.createElement('div');
            eventItem.className = 'news-slide';
            const coverImage = item.cover_image || item.image_url || '';
            
            // Format date with day name
            const date = new Date(item.event_date);
            const dayNames = ['Pazar', 'Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma', 'Cumartesi'];
            const monthNames = ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'];
            const day = String(date.getDate()).padStart(2, '0');
            const formattedDate = `${day} ${monthNames[date.getMonth()]} ${date.getFullYear()} ${dayNames[date.getDay()]}`;
            
            eventItem.innerHTML = `
                <a href="etkinlik-detay.php?id=${item.id}" class="news-slide-link">
                    ${coverImage ? 
                        `<img src="${coverImage}" alt="${item.title}" class="news-slide-image" onerror="console.error('Image load error for:', '${coverImage}'); this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22220%22%3E%3Crect fill=%22%23e0e0e0%22 width=%22400%22 height=%22220%22/%3E%3Ctext fill=%22%23999%22 font-family=%22Arial%22 font-size=%2214%22 x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dominant-baseline=%22middle%22%3EResim Yok%3C/text%3E%3C/svg%3E';">` : 
                        `<div class="news-slide-placeholder"><i class="fas fa-image"></i></div>`
                    }
                    <div class="news-slide-date">${formattedDate} ${item.event_time ? '• ' + item.event_time : ''}</div>
                    <h3 class="news-slide-title">${item.title}</h3>
                    <p class="news-slide-summary">${item.summary || item.content.substring(0, 150) + '...'}</p>
                </a>
            `;
            slider.appendChild(eventItem);
        });
        
        // Initialize slider navigation
        initEventsSlider();
    } catch (error) {
        console.error('Error loading events:', error);
    }
}

let currentEventsIndex = 0;
let eventsSlides = [];

function initEventsSlider() {
    const slider = document.getElementById('etkinliklerGrid');
    if (!slider) return;
    
    eventsSlides = Array.from(slider.querySelectorAll('.news-slide'));
    const totalSlides = eventsSlides.length;
    
    if (totalSlides === 0) return;
    
    // Show first 2 slides
    updateEventsSlider();
    
    // Navigation buttons
    const prevBtn = document.getElementById('prevEvents');
    const nextBtn = document.getElementById('nextEvents');
    
    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            if (currentEventsIndex > 0) {
                currentEventsIndex--;
                updateEventsSlider();
            }
        });
    }
    
    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            const maxIndex = Math.max(0, totalSlides - 2);
            if (currentEventsIndex < maxIndex) {
                currentEventsIndex++;
                updateEventsSlider();
            }
        });
    }
}

function updateEventsSlider() {
    eventsSlides.forEach((slide, index) => {
        if (index >= currentEventsIndex && index < currentEventsIndex + 2) {
            slide.style.display = 'block';
        } else {
            slide.style.display = 'none';
        }
    });
    
    // Update button states
    const prevBtn = document.getElementById('prevEvents');
    const nextBtn = document.getElementById('nextEvents');
    const totalSlides = eventsSlides.length;
    
    if (prevBtn) {
        prevBtn.style.opacity = currentEventsIndex > 0 ? '1' : '0.5';
        prevBtn.style.pointerEvents = currentEventsIndex > 0 ? 'auto' : 'none';
    }
    
    if (nextBtn) {
        const maxIndex = Math.max(0, totalSlides - 2);
        nextBtn.style.opacity = currentEventsIndex < maxIndex ? '1' : '0.5';
        nextBtn.style.pointerEvents = currentEventsIndex < maxIndex ? 'auto' : 'none';
    }
}

// Load Settings
async function loadSettings() {
    try {
        const data = await API.getSettings();
        
        if (data.settings) {
            const settings = {};
            data.settings.forEach(setting => {
                settings[setting.setting_key] = setting.setting_value;
            });
            
            // Update footer
            if (settings.site_address) {
                const addressEl = document.getElementById('footerAddress');
                if (addressEl) addressEl.textContent = settings.site_address;
            }
            
            if (settings.site_phone) {
                const phoneEl = document.getElementById('footerPhone');
                if (phoneEl) phoneEl.textContent = settings.site_phone;
                const topPhoneEl = document.getElementById('topPhone');
                if (topPhoneEl) topPhoneEl.textContent = settings.site_phone;
                const contactPhoneEl = document.getElementById('footerContactPhone');
                if (contactPhoneEl) contactPhoneEl.textContent = settings.site_phone;
            }
            
            if (settings.site_email) {
                const emailEl = document.getElementById('footerEmail');
                if (emailEl) emailEl.href = `mailto:${settings.site_email}`;
                const contactEmailEl = document.getElementById('footerContactEmail');
                if (contactEmailEl) contactEmailEl.textContent = settings.site_email;
            }
            
            if (settings.site_kep) {
                const kepEl = document.getElementById('footerKep');
                if (kepEl) kepEl.textContent = settings.site_kep;
            }
        }
    } catch (error) {
        console.error('Error loading settings:', error);
    }
}

// Load Page Views
async function loadPageViews() {
    try {
        const data = await API.getSettings();
        if (data.settings) {
            const pageViewsSetting = data.settings.find(s => s.setting_key === 'page_views');
            if (pageViewsSetting) {
                const pageViewsEl = document.getElementById('pageViews');
                if (pageViewsEl) {
                    pageViewsEl.textContent = parseInt(pageViewsSetting.setting_value).toLocaleString('tr-TR');
                }
            }
        }
        
        // Load current page views
        const currentPageViewsEl = document.getElementById('currentPageViews');
        if (currentPageViewsEl) {
            const pageUrl = currentPageViewsEl.getAttribute('data-page-url');
            if (pageUrl) {
                try {
                    const response = await fetch(`api/get-page-views.php?page_url=/${pageUrl}`);
                    const result = await response.json();
                    if (result.success && result.data) {
                        currentPageViewsEl.textContent = result.data.views.toLocaleString('tr-TR');
                    }
                } catch (error) {
                    console.error('Error loading current page views:', error);
                }
            }
        }
    } catch (error) {
        console.error('Error loading page views:', error);
    }
}

// Load Quick Links
async function loadQuickLinks() {
    try {
        const data = await API.getQuickLinks();
        const grid = document.getElementById('quickLinksGrid');
        
        if (!grid || !data.quick_links) return;

        const currentLang = (document.documentElement.getAttribute('lang') || localStorage.getItem('language') || 'tr').toLowerCase();
        
        if (data.quick_links.length === 0) {
            // Add default quick links
            const defaultLinks = currentLang === 'en'
                ? [
                    { title: 'Accreditation', url: 'akreditasyon.html', icon: 'fas fa-certificate' },
                    { title: 'Strategic Plan', url: 'stratejik-plan.html', icon: 'fas fa-chart-line' },
                    { title: 'Activity Report', url: 'faaliyet-raporu.html', icon: 'fas fa-file-alt' },
                    { title: 'Monthly Bulletin', url: 'aylik-bulten.html', icon: 'fas fa-newspaper' },
                    { title: 'Women Entrepreneurs', url: 'kadin-girisimciler.html', icon: 'fas fa-users' },
                    { title: 'Insurance', url: 'sigortacilik.html', icon: 'fas fa-shield-alt' },
                    { title: 'Member Satisfaction Survey', url: 'uye-memnuniyet-anketi.html', icon: 'fas fa-clipboard-check' }
                ]
                : [
                    { title: 'Akreditasyon', url: 'akreditasyon.html', icon: 'fas fa-certificate' },
                    { title: 'Stratejik Plan', url: 'stratejik-plan.html', icon: 'fas fa-chart-line' },
                    { title: 'Faaliyet Raporu', url: 'faaliyet-raporu.html', icon: 'fas fa-file-alt' },
                    { title: 'Aylık Bülten', url: 'aylik-bulten.html', icon: 'fas fa-newspaper' },
                    { title: 'Kadın Girişimciler', url: 'kadin-girisimciler.html', icon: 'fas fa-users' },
                    { title: 'Sigortacılık', url: 'sigortacilik.html', icon: 'fas fa-shield-alt' },
                    { title: 'Üye Memnuniyet Anketi', url: 'uye-memnuniyet-anketi.html', icon: 'fas fa-clipboard-check' }
                ];
            
            grid.innerHTML = '';
            defaultLinks.forEach(link => {
                const linkItem = document.createElement('a');
                linkItem.className = 'quick-link-item';
                linkItem.href = link.url;
                linkItem.innerHTML = `
                    <i class="${link.icon}"></i>
                    <span>${link.title}</span>
                `;
                grid.appendChild(linkItem);
            });
            return;
        }
        
        grid.innerHTML = '';
        
        data.quick_links.forEach(link => {
            if (currentLang === 'en' && (!link.title || link.title.trim() === '')) {
                return;
            }
            const linkItem = document.createElement('a');
            linkItem.className = 'quick-link-item';
            linkItem.href = link.url;
            linkItem.innerHTML = `
                <i class="${link.icon || 'fas fa-link'}"></i>
                <span>${link.title}</span>
            `;
            grid.appendChild(linkItem);
        });
    } catch (error) {
        console.error('Error loading quick links:', error);
    }
}

// Load Statistics
async function loadStatistics() {
    try {
        const data = await API.getStatistics();
        const grid = document.getElementById('statsGrid');
        
        if (!grid || !data.statistics) return;
        
        grid.innerHTML = '';
        
        data.statistics.forEach(stat => {
            const statItem = document.createElement('div');
            statItem.className = 'stat-item';
            statItem.innerHTML = `
                <div class="stat-icon">
                    <i class="${stat.icon || 'fas fa-chart-bar'}"></i>
                </div>
                <div class="stat-number" data-target="${stat.value}">0</div>
                <div class="stat-label">${stat.label}</div>
            `;
            grid.appendChild(statItem);
        });
    } catch (error) {
        console.error('Error loading statistics:', error);
    }
}

// Animate Statistics
function animateStatistics() {
    const statNumbers = document.querySelectorAll('.stat-number');
    
    statNumbers.forEach(stat => {
        const target = parseInt(stat.dataset.target);
        const duration = 2000;
        const increment = target / (duration / 16);
        let current = 0;
        
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                stat.textContent = target.toLocaleString('tr-TR');
                clearInterval(timer);
            } else {
                stat.textContent = Math.floor(current).toLocaleString('tr-TR');
            }
        }, 16);
    });
}

// Load Partners
async function loadPartners() {
    try {
        const data = await API.getPartners();
        const grid = document.getElementById('partnersGrid');
        
        if (!grid || !data.partners) return;
        
        if (data.partners.length === 0) return;
        
        grid.innerHTML = '';
        
        data.partners.forEach(partner => {
            const partnerItem = document.createElement('div');
            partnerItem.className = 'partner-logo-item';
            const img = document.createElement('img');
            img.src = partner.logo_url;
            img.alt = partner.name;
            img.onerror = function() {
                this.src = 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22150%22 height=%2280%22%3E%3Crect fill=%22%23f5f5f5%22 width=%22150%22 height=%2280%22/%3E%3Ctext fill=%22%23999%22 font-family=%22Arial%22 font-size=%2212%22 x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dominant-baseline=%22middle%22%3E' + partner.name + '%3C/text%3E%3C/svg%3E';
            };
            partnerItem.appendChild(img);
            grid.appendChild(partnerItem);
        });
    } catch (error) {
        console.error('Error loading partners:', error);
    }
}

// Load İştirakler
async function loadIstirakler() {
    try {
        console.log('Loading istirakler...');
        const data = await API.getIstirakler();
        console.log('İştirakler API response:', data);
        
        const grid = document.getElementById('istiraklerGrid');
        
        if (!grid) {
            // Silently return if element doesn't exist on this page
            return;
        }
        
        if (!data || !data.istirakler) {
            console.warn('No istirakler data in response');
            return;
        }
        
        if (data.istirakler.length === 0) {
            console.warn('No active istirakler found');
            grid.innerHTML = '<div style="text-align: center; padding: 40px; color: #999;">Henüz iştirak eklenmemiş.</div>';
            return;
        }
        
        console.log(`Rendering ${data.istirakler.length} istirakler`);
        grid.innerHTML = '';
        
        // Duplicate items for seamless scroll
        const items = [...data.istirakler, ...data.istirakler];
        
        items.forEach((istirak, index) => {
            const istirakItem = document.createElement('div');
            istirakItem.className = 'istirakler-item';
            const logoUrl = istirak.logo_url || '';
            const websiteUrl = istirak.website_url || '#';
            
            const itemContent = document.createElement(websiteUrl !== '#' && websiteUrl ? 'a' : 'div');
            if (websiteUrl !== '#' && websiteUrl) {
                itemContent.href = websiteUrl;
                itemContent.target = '_blank';
                itemContent.rel = 'noopener noreferrer';
                itemContent.style.textDecoration = 'none';
                itemContent.style.color = 'inherit';
            }
            itemContent.className = 'istirakler-logo';
            
            if (logoUrl) {
                const img = document.createElement('img');
                img.src = logoUrl;
                img.alt = istirak.name || 'İştirak Logo';
                img.style.maxWidth = '100%';
                img.style.height = 'auto';
                img.style.display = 'block';
                img.onerror = function() {
                    console.error('Image load error for:', logoUrl);
                    this.onerror = null;
                    this.src = 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%22150%22%3E%3Crect fill=%22%23f5f5f5%22 width=%22200%22 height=%22150%22/%3E%3Ctext fill=%22%23999%22 font-family=%22Arial%22 font-size=%2214%22 x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dominant-baseline=%22middle%22%3E' + encodeURIComponent(istirak.name || 'Logo') + '%3C/text%3E%3C/svg%3E';
                };
                img.onload = function() {
                    console.log('Image loaded successfully:', logoUrl);
                };
                itemContent.appendChild(img);
            } else {
                itemContent.innerHTML = `<div style="padding: 20px; text-align: center; color: #999;">${istirak.name || 'İştirak'}</div>`;
            }
            
            istirakItem.appendChild(itemContent);
            grid.appendChild(istirakItem);
        });
        
        console.log(`Successfully rendered ${items.length} istirakler items`);
    } catch (error) {
        console.error('Error loading istirakler:', error);
        const grid = document.getElementById('istiraklerGrid');
        if (grid) {
            grid.innerHTML = '<div style="text-align: center; padding: 40px; color: #d32f2f;">İştirakler yüklenirken bir hata oluştu.</div>';
        }
    }
}

// Load Gallery (Coğrafi İşaretli Ürünler)
async function loadGallery() {
    try {
        console.log('Loading geographical products...');
        const data = await API.getGallery(20); // Daha fazla ürün gösterelim
        const grid = document.getElementById('galleryGrid');
        
        if (!grid) {
            // Silently return if element doesn't exist on this page
            return;
        }
        
        if (!data || !data.gallery) {
            console.warn('No gallery data in response');
            return;
        }
        
        if (data.gallery.length === 0) {
            console.warn('No active geographical products found');
            grid.innerHTML = '<div style="text-align: center; padding: 40px; color: #999;">Henüz coğrafi işaretli ürün eklenmemiş.</div>';
            return;
        }
        
        console.log(`Rendering ${data.gallery.length} geographical products`);
        grid.innerHTML = '';
        
        // Duplicate items for seamless scroll
        const items = [...data.gallery, ...data.gallery];
        
        items.forEach((item, index) => {
            const galleryItem = document.createElement('div');
            galleryItem.className = 'gallery-item';
            const imageUrl = item.image_url || '';
            
            const itemContent = document.createElement('div');
            itemContent.className = 'gallery-logo';
            
            if (imageUrl) {
                const img = document.createElement('img');
                img.src = imageUrl;
                img.alt = item.title || 'Coğrafi İşaretli Ürün';
                img.style.maxWidth = '100%';
                img.style.height = 'auto';
                img.style.display = 'block';
                img.onerror = function() {
                    console.error('Image load error for:', imageUrl);
                    this.onerror = null;
                    this.src = 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%22150%22%3E%3Crect fill=%22%23f5f5f5%22 width=%22200%22 height=%22150%22/%3E%3Ctext fill=%22%23999%22 font-family=%22Arial%22 font-size=%2214%22 x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dominant-baseline=%22middle%22%3E' + encodeURIComponent(item.title || 'Ürün') + '%3C/text%3E%3C/svg%3E';
                };
                img.onload = function() {
                    console.log('Image loaded successfully:', imageUrl);
                };
                itemContent.appendChild(img);
            } else {
                itemContent.innerHTML = `<div style="padding: 20px; text-align: center; color: #999;">${item.title || 'Ürün'}</div>`;
            }
            
            galleryItem.appendChild(itemContent);
            grid.appendChild(galleryItem);
        });
        
        console.log(`Successfully rendered ${items.length} geographical product items`);
    } catch (error) {
        console.error('Error loading gallery:', error);
        const grid = document.getElementById('galleryGrid');
        if (grid) {
            grid.innerHTML = '<div style="text-align: center; padding: 40px; color: #d32f2f;">Coğrafi işaretli ürünler yüklenirken bir hata oluştu.</div>';
        }
    }
}

// Format Date
function formatDate(dateString) {
    const date = new Date(dateString);
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return date.toLocaleDateString('tr-TR', options);
}

// Newsletter Form
const newsletterForm = document.getElementById('newsletterForm');
if (newsletterForm) {
    newsletterForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const email = e.target.querySelector('input[type="email"]').value;
        // TODO: Implement newsletter subscription API
        alert('E-bülten aboneliğiniz için teşekkür ederiz!');
        e.target.reset();
    });
}

