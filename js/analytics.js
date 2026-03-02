// Analytics Tracking Script
// Tracks page views, link clicks, and file downloads

(function() {
    'use strict';
    
    // Check if user has visited before (for unique views)
    function isUniqueVisitor() {
        const visited = sessionStorage.getItem('page_visited');
        if (!visited) {
            sessionStorage.setItem('page_visited', 'true');
            return true;
        }
        return false;
    }
    
    // Track page view
    function trackPageView() {
        const pageUrl = window.location.pathname + window.location.search;
        const pageTitle = document.title;
        const isUnique = isUniqueVisitor();
        
        // Don't track admin pages
        if (pageUrl.includes('/admin/')) {
            return;
        }
        
        API.trackPageView({
            page_url: pageUrl,
            page_title: pageTitle,
            is_unique: isUnique
        }).catch(error => {
            console.error('Error tracking page view:', error);
        });
    }
    
    // Track link clicks
    function trackLinkClicks() {
        document.addEventListener('click', function(e) {
            let target = e.target;
            
            // Find the closest anchor tag
            while (target && target.tagName !== 'A') {
                target = target.parentElement;
            }
            
            if (!target || !target.href) return;
            
            // Don't track admin links or same-page anchors
            if (target.href.includes('/admin/') || target.href.startsWith('#')) {
                return;
            }
            
            const linkUrl = target.href;
            const linkText = target.textContent.trim() || target.getAttribute('title') || '';
            const pageUrl = window.location.pathname;
            
            // Track external and internal links
            API.trackLinkClick({
                link_url: linkUrl,
                link_text: linkText,
                page_url: pageUrl
            }).catch(error => {
                console.error('Error tracking link click:', error);
            });
        });
    }
    
    // Track file downloads
    function trackFileDownloads() {
        document.addEventListener('click', function(e) {
            let target = e.target;
            
            // Find the closest anchor tag
            while (target && target.tagName !== 'A') {
                target = target.parentElement;
            }
            
            if (!target || !target.href) return;
            
            const href = target.href;
            
            // Check if it's a file download (common file extensions)
            const fileExtensions = ['.pdf', '.doc', '.docx', '.xls', '.xlsx', '.zip', '.rar', '.jpg', '.jpeg', '.png', '.gif', '.mp4', '.mp3'];
            const isFile = fileExtensions.some(ext => href.toLowerCase().includes(ext));
            
            if (!isFile) return;
            
            // Don't track admin files
            if (href.includes('/admin/')) {
                return;
            }
            
            // Extract file info
            const url = new URL(href);
            const filePath = url.pathname;
            const fileName = filePath.split('/').pop();
            const fileType = fileName.split('.').pop() || '';
            const pageUrl = window.location.pathname;
            
            // Track download
            API.trackFileDownload({
                file_path: filePath,
                file_name: fileName,
                file_type: fileType,
                page_url: pageUrl
            }).catch(error => {
                console.error('Error tracking file download:', error);
            });
        });
    }
    
    // Initialize tracking when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            trackPageView();
            trackLinkClicks();
            trackFileDownloads();
        });
    } else {
        trackPageView();
        trackLinkClicks();
        trackFileDownloads();
    }
})();




