// Slider Loader
let currentSlide = 0;
let slides = [];
let slideInterval;

async function loadSliders() {
    // Check if slider container exists on this page
    const container = document.getElementById('sliderContainer');
    if (!container) {
        return; // Silently return if slider doesn't exist on this page
    }
    
    try {
        const response = await API.getSliders();
        console.log('API Response:', response);
        
        // API returns { sliders: [...] } directly
        const sliders = response.sliders || [];
        
        if (sliders.length === 0) {
            // Add default slide if no slides
            slides = [{
                id: 1,
                title: 'Kahramanmaraş Ticaret ve Sanayi Odası',
                description: 'Hoş Geldiniz',
                image_url: 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%221200%22 height=%22600%22%3E%3Crect fill=%22%231a4d7a%22 width=%221200%22 height=%22600%22/%3E%3Ctext fill=%22white%22 font-family=%22Arial%22 font-size=%2236%22 font-weight=%22bold%22 x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dominant-baseline=%22middle%22%3EKMTSO%3C/text%3E%3C/svg%3E',
                link_url: ''
            }];
        } else {
            slides = sliders;
        }
        
        renderSliders();
        startSlider();
    } catch (error) {
        console.error('Error loading sliders:', error);
        // Add default slide on error
        slides = [{
            id: 1,
            title: 'Kahramanmaraş Ticaret ve Sanayi Odası',
            description: 'Hoş Geldiniz',
            image_url: 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%221200%22 height=%22600%22%3E%3Crect fill=%22%231a4d7a%22 width=%221200%22 height=%22600%22/%3E%3Ctext fill=%22white%22 font-family=%22Arial%22 font-size=%2236%22 font-weight=%22bold%22 x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dominant-baseline=%22middle%22%3EKMTSO%3C/text%3E%3C/svg%3E',
            link_url: ''
        }];
        renderSliders();
        startSlider();
    }
}

function renderSliders() {
    const container = document.getElementById('sliderContainer');
    if (!container) {
        // Silently return if slider container doesn't exist on this page
        return;
    }
    
    // Find president message div to preserve it
    const presidentDiv = container.querySelector('.president-message-inside-slider');
    
    // Clear existing slides
    const existingSlides = container.querySelectorAll('.slider-item');
    existingSlides.forEach(slide => slide.remove());
    
    if (slides.length === 0) {
        console.warn('No slides to render');
        return;
    }
    
    console.log('Rendering', slides.length, 'slides');
    
    // Add slides
    slides.forEach((slide, index) => {
        const slideDiv = document.createElement('div');
        slideDiv.className = `slider-item ${index === 0 ? 'active' : ''}`;
        
        // Ensure all slides are in the same position
        slideDiv.style.position = 'absolute';
        slideDiv.style.top = '50%';
        slideDiv.style.left = '30px';
        slideDiv.style.transform = 'translateY(-50%)';
        slideDiv.style.width = '64%';
        slideDiv.style.height = '64%';
        slideDiv.style.margin = '0';
        slideDiv.style.opacity = index === 0 ? '1' : '0';
        slideDiv.style.zIndex = index === 0 ? '2' : '1';
        
        const img = document.createElement('img');
        // Use image URL as provided by API (should already have correct base path)
        let imageUrl = slide.image_url || '';
        if (!imageUrl) {
            // Default image if no URL
            imageUrl = 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%221200%22 height=%22600%22%3E%3Crect fill=%22%231a4d7a%22 width=%221200%22 height=%22600%22/%3E%3Ctext fill=%22white%22 font-family=%22Arial%22 font-size=%2236%22 font-weight=%22bold%22 x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dominant-baseline=%22middle%22%3EKMTSO%3C/text%3E%3C/svg%3E';
        }
        
        img.src = imageUrl;
        img.alt = slide.title || 'Slider';
        img.onerror = function() {
            console.error('Image load error for:', imageUrl);
            // Fallback to default image
            this.src = 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%221200%22 height=%22600%22%3E%3Crect fill=%22%231a4d7a%22 width=%221200%22 height=%22600%22/%3E%3Ctext fill=%22white%22 font-family=%22Arial%22 font-size=%2236%22 font-weight=%22bold%22 x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dominant-baseline=%22middle%22%3E' + encodeURIComponent(slide.title || 'KMTSO') + '%3C/text%3E%3C/svg%3E';
            this.onerror = null; // Prevent infinite loop
        };
        
        slideDiv.appendChild(img);
        
        // Add content if title or description exists
        if (slide.title || slide.description) {
            const content = document.createElement('div');
            content.className = 'slider-content';
            content.innerHTML = `
                ${slide.title ? `<h2>${slide.title}</h2>` : ''}
                ${slide.description ? `<p>${slide.description}</p>` : ''}
            `;
            slideDiv.appendChild(content);
        }
        
        // Make slide clickable if link exists
        if (slide.link_url) {
            const link = document.createElement('a');
            link.href = slide.link_url;
            link.style.display = 'block';
            link.style.width = '100%';
            link.style.height = '100%';
            link.style.position = 'absolute';
            link.style.top = '0';
            link.style.left = '0';
            link.style.zIndex = '3';
            // Don't change slideDiv position - keep it absolute
            slideDiv.appendChild(link);
        }
        
        // Force position after appending
        setTimeout(() => {
            slideDiv.style.position = 'absolute';
            slideDiv.style.top = '50%';
            slideDiv.style.left = '30px';
            slideDiv.style.transform = 'translateY(-50%)';
            slideDiv.style.width = '64%';
            slideDiv.style.height = '64%';
            slideDiv.style.margin = '0';
            slideDiv.style.padding = '0';
        }, 0);
        
        if (presidentDiv) {
            container.insertBefore(slideDiv, presidentDiv);
        } else {
            container.appendChild(slideDiv);
        }
        
        // Force position again after DOM insertion
        requestAnimationFrame(() => {
            slideDiv.style.position = 'absolute';
            slideDiv.style.top = '50%';
            slideDiv.style.left = '30px';
            slideDiv.style.transform = 'translateY(-50%)';
            slideDiv.style.width = '64%';
            slideDiv.style.height = '64%';
            slideDiv.style.margin = '0';
            slideDiv.style.padding = '0';
        });
    });
    
    // Render dots
    renderDots();
    
    // Reset current slide
    currentSlide = 0;
}

function renderDots() {
    const dotsContainer = document.getElementById('sliderDots');
    if (!dotsContainer) return;
    
    dotsContainer.innerHTML = '';
    
    slides.forEach((slide, index) => {
        const dot = document.createElement('div');
        dot.className = `slider-dot ${index === 0 ? 'active' : ''}`;
        dot.addEventListener('click', () => goToSlide(index));
        dotsContainer.appendChild(dot);
    });
}

function goToSlide(index) {
    if (index < 0 || index >= slides.length) {
        console.warn('Invalid slide index:', index);
        return;
    }
    
    currentSlide = index;
    
    // Update slides - use classes only, no inline styles
    const slideItems = document.querySelectorAll('.slider-item');
    if (slideItems.length === 0) {
        // Silently return if no slider items found
        return;
    }
    
    slideItems.forEach((item, i) => {
        // Ensure all items are in the same position
        item.style.position = 'absolute';
        item.style.top = '50%';
        item.style.left = '30px';
        item.style.transform = 'translateY(-50%)';
        item.style.width = '64%';
        item.style.height = '64%';
        item.style.margin = '0';
        
        if (i === index) {
            item.classList.add('active');
            item.style.opacity = '1';
            item.style.zIndex = '2';
        } else {
            item.classList.remove('active');
            item.style.opacity = '0';
            item.style.zIndex = '1';
        }
    });
    
    // Update dots
    const dots = document.querySelectorAll('.slider-dot');
    dots.forEach((dot, i) => {
        if (i === index) {
            dot.classList.add('active');
        } else {
            dot.classList.remove('active');
        }
    });
}

function nextSlide() {
    goToSlide((currentSlide + 1) % slides.length);
}

function prevSlide() {
    goToSlide((currentSlide - 1 + slides.length) % slides.length);
}

function startSlider() {
    // Check if slider container exists
    const container = document.getElementById('sliderContainer');
    if (!container) {
        return; // Silently return if slider doesn't exist on this page
    }
    
    // Clear any existing interval
    if (slideInterval) {
        clearInterval(slideInterval);
        slideInterval = null;
    }
    
    // Only start auto-slide if there are multiple slides
    if (slides.length > 1) {
        // Wait a bit before starting auto-slide to ensure images are loaded
        setTimeout(() => {
            slideInterval = setInterval(() => {
                nextSlide();
            }, 5000); // Change slide every 5 seconds
            
            console.log('Slider auto-play started with', slides.length, 'slides');
        }, 1000);
    } else {
        console.log('Only one slide, auto-play disabled');
    }
}

// Event listeners
document.addEventListener('DOMContentLoaded', () => {
    // Wait a bit for DOM to be fully ready
    setTimeout(() => {
        loadSliders();
    }, 100);
    
    const prevBtn = document.getElementById('prevSlide');
    const nextBtn = document.getElementById('nextSlide');
    
    if (prevBtn) {
        prevBtn.addEventListener('click', (e) => {
            e.preventDefault();
            prevSlide();
            // Reset auto-slide timer
            if (slides.length > 1) {
                startSlider();
            }
        });
    }
    
    if (nextBtn) {
        nextBtn.addEventListener('click', (e) => {
            e.preventDefault();
            nextSlide();
            // Reset auto-slide timer
            if (slides.length > 1) {
                startSlider();
            }
        });
    }
});

