// API Configuration
const API_BASE_URL = 'api';

// API Helper Functions
async function apiRequest(endpoint, options = {}) {
    const url = `${API_BASE_URL}/${endpoint}`;
    const defaultOptions = {
        headers: {
            'Content-Type': 'application/json',
        },
    };

    const config = { ...defaultOptions, ...options };
    
    try {
        const response = await fetch(url, config);
        const data = await response.json();
        
        if (!response.ok) {
            throw new Error(data.error || 'API request failed');
        }
        
        // API returns { success: true, message: "...", data: {...} }
        // Return data object directly for easier access
        if (data.success && data.data) {
            return data.data;
        }
        return data;
    } catch (error) {
        console.error('API Error:', error);
        throw error;
    }
}

// Get current language
function getCurrentLanguage() {
    try {
        const url = new URL(window.location.href);
        const paramLang = url.searchParams.get('lang');
        if (paramLang === 'tr' || paramLang === 'en') {
            localStorage.setItem('language', paramLang);
            return paramLang;
        }
    } catch (e) {
        // ignore
    }
    const docLang = document.documentElement.getAttribute('lang');
    if (docLang === 'tr' || docLang === 'en') {
        return docLang;
    }
    return localStorage.getItem('language') || 'tr';
}

// API Endpoints
const API = {
    // Settings
    getSettings: () => apiRequest('settings.php'),
    
    // Menus
    getMenus: () => apiRequest(`menus.php?lang=${getCurrentLanguage()}`),
    
    // Sliders
    getSliders: () => apiRequest(`sliders.php?lang=${getCurrentLanguage()}`),
    
    // President
    getPresident: () => apiRequest(`president.php?lang=${getCurrentLanguage()}`),
    
    // Quick Links
    getQuickLinks: () => apiRequest(`quick-links.php?lang=${getCurrentLanguage()}`),
    
    // News
    getNews: (limit = 6) => apiRequest(`news.php?lang=${getCurrentLanguage()}&limit=${limit}`),
    
    // Announcements
    getAnnouncements: (limit = 6) => apiRequest(`announcements.php?lang=${getCurrentLanguage()}&limit=${limit}`),
    
    // Events
    getEvents: (limit = 6) => apiRequest(`events.php?lang=${getCurrentLanguage()}&limit=${limit}`),
    
    // Statistics
    getStatistics: () => apiRequest('statistics.php'),
    
    // Partners
    getPartners: () => apiRequest('partners.php'),
    
    // İştirakler
    getIstirakler: () => apiRequest('istirakler.php'),
    
    // Gallery
    getGallery: (limit = 6) => apiRequest(`gallery.php?limit=${limit}`),
    
    // City Indicators
    getCityIndicators: () => apiRequest(`city-indicators.php?lang=${getCurrentLanguage()}`),
    
    // Page Views
    updatePageViews: () => apiRequest('page-views.php', { method: 'POST' }),
    getPageViews: (pageUrl) => apiRequest(`get-page-views.php?page_url=${encodeURIComponent(pageUrl)}`),
    
    // Analytics Tracking
    trackPageView: (data) => apiRequest('track-page-view.php', {
        method: 'POST',
        body: JSON.stringify(data)
    }),
    
    trackLinkClick: (data) => apiRequest('track-link-click.php', {
        method: 'POST',
        body: JSON.stringify(data)
    }),
    
    trackFileDownload: (data) => apiRequest('track-file-download.php', {
        method: 'POST',
        body: JSON.stringify(data)
    }),
};

