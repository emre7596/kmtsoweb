// Türkiye Haritası ve Kahramanmaraş Göstergeleri

// Load City Indicators
async function loadCityIndicators() {
    try {
        console.log('Loading city indicators...');
        const data = await API.getCityIndicators();
        console.log('City indicators API response:', data);
        
        const container = document.getElementById('cityIndicators');
        
        if (!container) {
            // Silently return if element doesn't exist on this page
            return;
        }
        
        if (!data || !data.indicators) {
            console.warn('No indicators data in response');
            return;
        }
        
        if (data.indicators.length === 0) {
            console.warn('No active indicators found');
            container.innerHTML = '<div style="text-align: center; padding: 40px; color: #999;">Gösterge bulunamadı.</div>';
            return;
        }
        
        console.log(`Rendering ${data.indicators.length} indicators`);
        container.innerHTML = '';
        
        // Sort indicators by sort_order if not already sorted
        const sortedIndicators = [...data.indicators].sort((a, b) => {
            if (a.sort_order !== undefined && b.sort_order !== undefined) {
                return a.sort_order - b.sort_order;
            }
            return 0;
        });
        
        console.log('Sorted indicators:', sortedIndicators);
        
        sortedIndicators.forEach((indicator, index) => {
            const indicatorItem = document.createElement('div');
            indicatorItem.className = 'city-indicator-item';
            indicatorItem.style.opacity = '0';
            indicatorItem.style.transform = 'translateX(-20px)';
            
            // Convert to numbers
            const value = parseFloat(indicator.value) || 0;
            const maxValue = parseFloat(indicator.max_value) || 100;
            
            const percentage = (value / maxValue) * 100;
            
            // Format value based on unit
            let formattedValue = '';
            if (indicator.unit === '%') {
                formattedValue = value.toFixed(2) + ' %';
            } else if (indicator.unit === 'OSB') {
                formattedValue = value.toFixed(2) + ' ' + indicator.unit;
            } else if (indicator.unit === 'Bölge') {
                formattedValue = value.toFixed(2) + ' ' + indicator.unit;
            } else if (indicator.unit === 'm') {
                formattedValue = value.toFixed(2) + ' ' + indicator.unit;
            } else {
                formattedValue = formatNumber(value) + ' ' + (indicator.unit || '');
            }
            
            indicatorItem.innerHTML = `
                <div class="indicator-bar-container">
                    <div class="indicator-bar" data-percentage="${percentage}" style="width: 0%;">
                        <span class="indicator-label-inline">${indicator.label}</span>
                        <span class="indicator-percentage">${percentage.toFixed(1)}%</span>
                        <span class="indicator-value-inline">${formattedValue}</span>
                    </div>
                </div>
            `;
            
            container.appendChild(indicatorItem);
            
            // Staggered animation
            setTimeout(() => {
                indicatorItem.style.transition = 'all 0.6s ease';
                indicatorItem.style.opacity = '1';
                indicatorItem.style.transform = 'translateX(0)';
                
                // Animate bar
                setTimeout(() => {
                    const bar = indicatorItem.querySelector('.indicator-bar');
                    if (bar) {
                        bar.style.width = percentage + '%';
                    }
                }, 300);
            }, index * 150);
        });
        
        console.log(`Successfully rendered ${sortedIndicators.length} indicator bars`);
    } catch (error) {
        console.error('Error loading city indicators:', error);
        const container = document.getElementById('cityIndicators');
        if (container) {
            container.innerHTML = '<div style="text-align: center; padding: 40px; color: #d32f2f;">Göstergeler yüklenirken bir hata oluştu.</div>';
        }
    }
}

// Format number with thousand separators
function formatNumber(num) {
    if (num >= 1000000) {
        return (num / 1000000).toFixed(1) + 'M';
    } else if (num >= 1000) {
        return (num / 1000).toFixed(1) + 'K';
    }
    // Eğer sayı ondalıklı ise ve 100'den küçükse, ondalık göster
    if (num < 100 && num % 1 !== 0) {
        return num.toFixed(1);
    }
    return num.toLocaleString('tr-TR', { maximumFractionDigits: 0 });
}

// Initialize Turkey Map
function initTurkeyMap() {
    const mapContainer = document.getElementById('turkeyMap');
    if (!mapContainer) return;
    
    // Harita görseli ve üzerine Kahramanmaraş marker'ı
    const mapHTML = `
        <div class="map-image-wrapper">
            <img src="uploads/map.jpg" alt="Türkiye Haritası" class="turkey-map-image" />
            
            <!-- SVG overlay for markers -->
            <svg class="map-overlay" viewBox="0 0 1000 600" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <filter id="glow">
                        <feGaussianBlur stdDeviation="4" result="coloredBlur"/>
                        <feMerge>
                            <feMergeNode in="coloredBlur"/>
                            <feMergeNode in="SourceGraphic"/>
                        </feMerge>
                    </filter>
                </defs>
                
                <!-- Kahramanmaraş Marker -->
                <g class="kahramanmaras-province" transform="translate(570, 340)">
                    <!-- Marker nokta (büyük) -->
                    <circle cx="0" cy="0" r="15" 
                            fill="#fff" 
                            stroke="#ff6b35" 
                            stroke-width="5"
                            class="kahramanmaras-marker"
                            style="opacity: 0; transform: scale(0);">
                        <title>Kahramanmaraş</title>
                    </circle>
                    
                    <!-- İç nokta -->
                    <circle cx="0" cy="0" r="8" 
                            fill="#ff6b35" 
                            class="kahramanmaras-marker-inner"
                            style="opacity: 0;"/>
                    
                    <!-- Pulse efektleri (çoklu) -->
                    <circle cx="0" cy="0" r="30" 
                            fill="none" 
                            stroke="#ff6b35" 
                            stroke-width="2"
                            stroke-opacity="0.5"
                            class="kahramanmaras-pulse pulse-1"
                            style="opacity: 0;"/>
                    <circle cx="0" cy="0" r="40" 
                            fill="none" 
                            stroke="#ff6b35" 
                            stroke-width="2"
                            stroke-opacity="0.3"
                            class="kahramanmaras-pulse pulse-2"
                            style="opacity: 0;"/>
                    
                </g>
                
                <!-- Kahramanmaraş Etiketi (Büyük ve Belirgin) -->
                <g class="kahramanmaras-label-group" transform="translate(570, 340)">
                    <!-- Etiket arka planı (büyük) -->
                    <rect x="55" y="-18" width="200" height="40" 
                          fill="rgba(255, 255, 255, 0.95)" 
                          rx="20"
                          class="kahramanmaras-label-bg"
                          style="opacity: 0; filter: drop-shadow(0 4px 8px rgba(0,0,0,0.15));"/>
                    
                    <!-- Etiket metni -->
                    <text x="155" y="5" 
                          font-family="'Inter', Arial, sans-serif" 
                          font-size="28" 
                          font-weight="700" 
                          fill="#1a4d7a"
                          text-anchor="middle"
                          class="kahramanmaras-label"
                          style="opacity: 0;">
                        Kahramanmaraş
                    </text>
                    
                    <!-- Alt çizgi -->
                    <line x1="70" y1="12" x2="240" y2="12" 
                          stroke="#ff6b35" 
                          stroke-width="3"
                          class="kahramanmaras-underline"
                          style="opacity: 0;"/>
                </g>
            </svg>
        </div>
    `;
    
    mapContainer.innerHTML = mapHTML;
    
    // Görsel yüklendiğinde marker konumunu ayarla
    const mapImage = mapContainer.querySelector('.turkey-map-image');
    if (mapImage) {
        mapImage.onload = function() {
            // Görsel yüklendiğinde animasyonları başlat
            startMapAnimations();
        };
        
        // Eğer görsel zaten yüklüyse
        if (mapImage.complete) {
            startMapAnimations();
        }
    } else {
        // Fallback: Eğer görsel yüklenemezse animasyonları başlat
        setTimeout(startMapAnimations, 500);
    }
    
    function startMapAnimations() {
        const outlines = mapContainer.querySelectorAll('.turkey-outline');
        const pulses = mapContainer.querySelectorAll('.kahramanmaras-pulse');
        const marker = mapContainer.querySelector('.kahramanmaras-marker');
        const markerInner = mapContainer.querySelector('.kahramanmaras-marker-inner');
        const label = mapContainer.querySelector('.kahramanmaras-label');
        const labelBg = mapContainer.querySelector('.kahramanmaras-label-bg');
        const underline = mapContainer.querySelector('.kahramanmaras-underline');
        const provinceGroup = mapContainer.querySelector('.kahramanmaras-province');
        
        // Animate Kahramanmaraş marker (scale up with bounce)
        if (provinceGroup) {
            provinceGroup.style.transition = 'transform 1.2s cubic-bezier(0.34, 1.56, 0.64, 1)';
            provinceGroup.style.transform = 'translate(570px, 340px) scale(0)';
            setTimeout(() => {
                provinceGroup.style.transform = 'translate(570px, 340px) scale(1)';
            }, 300);
        }
        
        // Animate pulse rings (staggered)
        pulses.forEach((pulse, index) => {
            pulse.style.transition = 'opacity 0.8s ease';
            pulse.style.opacity = '0';
            setTimeout(() => {
                pulse.style.opacity = '1';
                pulse.style.animation = `pulseRing 2s infinite ${0.8 + index * 0.2}s`;
            }, 600 + index * 200);
        });
        
        // Animate marker
        if (marker) {
            marker.style.transition = 'opacity 0.8s ease 0.5s, transform 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) 0.5s';
            marker.style.opacity = '1';
            setTimeout(() => {
                marker.style.transform = 'scale(1)';
            }, 500);
        }
        
        // Animate inner marker
        if (markerInner) {
            markerInner.style.transition = 'opacity 0.8s ease 0.8s';
            markerInner.style.opacity = '1';
        }
        
        // Animate label background
        if (labelBg) {
            labelBg.style.transition = 'opacity 0.8s ease 1s, transform 0.5s ease 1s';
            labelBg.style.opacity = '1';
            labelBg.style.transform = 'translateX(0)';
        }
        
        // Animate label
        if (label) {
            label.style.transition = 'opacity 0.8s ease 1.2s';
            label.style.opacity = '1';
        }
        
        // Animate underline
        if (underline) {
            underline.style.transition = 'opacity 0.8s ease 1.4s, stroke-dashoffset 1s ease 1.4s';
            underline.style.strokeDasharray = '170';
            underline.style.strokeDashoffset = '170';
            underline.style.opacity = '1';
            setTimeout(() => {
                underline.style.strokeDashoffset = '0';
            }, 1400);
        }
    }
}

// Initialize map (can be called from main.js)
function initCityMapSection() {
    initTurkeyMap();
    loadCityIndicators();
}

