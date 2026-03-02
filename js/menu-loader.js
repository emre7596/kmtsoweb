// Menu Loader - Menüler artık PHP ile yüklendiği için bu dosya kullanılmıyor
// Ancak JavaScript ile dinamik güncellemeler için tutuluyor
async function loadMenus() {
    try {
        const data = await API.getMenus();
        const menuContainer = document.getElementById('mainNavMenu');
        
        if (!menuContainer) return;
        
        // Eğer menü zaten PHP ile yüklenmişse, sadece aktif sayfayı işaretle
        if (menuContainer.children.length > 0) {
            const currentPage = window.location.pathname.split('/').pop() || 'index.php';
            const menuLinks = menuContainer.querySelectorAll('a');
            menuLinks.forEach(link => {
                const linkUrl = link.getAttribute('href');
                if (linkUrl && (linkUrl.includes(currentPage) || (currentPage === 'index.php' && linkUrl === 'index.php'))) {
                    link.classList.add('active');
                }
            });
            return;
        }
        
        // Eğer menü yoksa JavaScript ile yükle
        if (!data.menus || data.menus.length === 0) return;
        
        menuContainer.innerHTML = '';
        
        // Group menus by parent
        const parentMenus = [];
        const childMenus = {};
        
        data.menus.forEach(menu => {
            if (!menu.parent_id) {
                parentMenus.push(menu);
            } else {
                if (!childMenus[menu.parent_id]) {
                    childMenus[menu.parent_id] = [];
                }
                childMenus[menu.parent_id].push(menu);
            }
        });
        
        parentMenus.forEach(menu => {
            const li = document.createElement('li');
            const a = document.createElement('a');
            a.href = menu.url;
            a.textContent = menu.title;
            
            // Check if current page
            const currentPage = window.location.pathname.split('/').pop() || 'index.php';
            if (menu.url.includes(currentPage) || (currentPage === 'index.php' && menu.url === 'index.php')) {
                a.classList.add('active');
            }
            
            li.appendChild(a);
            
            // Add submenu if exists
            if (childMenus[menu.id]) {
                const submenu = document.createElement('ul');
                submenu.className = 'submenu';
                childMenus[menu.id].forEach(child => {
                    const subLi = document.createElement('li');
                    const subA = document.createElement('a');
                    subA.href = child.url;
                    subA.textContent = child.title;
                    subLi.appendChild(subA);
                    submenu.appendChild(subLi);
                });
                li.appendChild(submenu);
            }
            
            menuContainer.appendChild(li);
        });
    } catch (error) {
        console.error('Error loading menus:', error);
    }
}

// Load menus on page load (for fallback or dynamic updates)
document.addEventListener('DOMContentLoaded', loadMenus);

