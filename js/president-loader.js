// President Loader
async function loadPresident() {
    try {
        const data = await API.getPresident();
        
        if (data.president) {
            const president = data.president;
            
            // Update president name
            const nameEl = document.getElementById('presidentName');
            if (nameEl) {
                nameEl.textContent = president.name;
            }
            
            // Update president title
            const titleEl = document.getElementById('presidentTitle');
            if (titleEl) {
                titleEl.textContent = president.title;
            }
            
            // Update president image
            const imageEl = document.getElementById('presidentImage');
            if (imageEl && president.image_url) {
                imageEl.src = president.image_url;
            }
        }
    } catch (error) {
        console.error('Error loading president:', error);
    }
}

// Load president on page load
document.addEventListener('DOMContentLoaded', loadPresident);





