// Calendar Manager
class CalendarManager {
    constructor() {
        this.currentDate = new Date();
        this.events = [];
    }

    async init() {
        await this.loadEvents();
        this.renderCalendar();
        
        const prevBtn = document.getElementById('prevMonth');
        const nextBtn = document.getElementById('nextMonth');
        
        if (prevBtn) {
            prevBtn.addEventListener('click', () => this.previousMonth());
        }
        
        if (nextBtn) {
            nextBtn.addEventListener('click', () => this.nextMonth());
        }
    }

    async loadEvents() {
        try {
            const data = await API.getEvents(100);
            if (data.events) {
                this.events = data.events.map(event => ({
                    id: event.id,
                    date: new Date(event.event_date),
                    title: event.title,
                    summary: event.summary || '',
                    content: event.content || '',
                    event_time: event.event_time || '',
                    location: event.location || ''
                }));
            }
        } catch (error) {
            console.error('Error loading events:', error);
        }
    }

    previousMonth() {
        this.currentDate.setMonth(this.currentDate.getMonth() - 1);
        this.renderCalendar();
    }

    nextMonth() {
        this.currentDate.setMonth(this.currentDate.getMonth() + 1);
        this.renderCalendar();
    }

    renderCalendar() {
        const year = this.currentDate.getFullYear();
        const month = this.currentDate.getMonth();
        
        // Update month/year display
        const monthYearEl = document.getElementById('currentMonthYear');
        if (monthYearEl) {
            // Get month names from translations or use default
            const lang = (window.translations && (window.translations.currentLang || window.translations.lang)) || 'tr';
            const monthNames = (window.translations && window.translations.months && window.translations.months[lang]) || 
                              ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran',
                               'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'];
            monthYearEl.textContent = `${monthNames[month]} ${year}`;
        }
        
        // Get first day of month and number of days
        // getDay() returns 0 (Sunday) to 6 (Saturday)
        // For Turkish calendar, we need Monday = 0, so we adjust:
        let firstDay = new Date(year, month, 1).getDay();
        firstDay = firstDay === 0 ? 6 : firstDay - 1; // Convert Sunday (0) to 6, others subtract 1
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const daysInPrevMonth = new Date(year, month, 0).getDate();
        
        // Render calendar grid
        const grid = document.getElementById('calendarGrid');
        if (!grid) return;
        
        grid.innerHTML = '';
        
        // Day headers - language support
        const lang = (window.translations && (window.translations.currentLang || window.translations.lang)) || 'tr';
        const dayHeaders = lang === 'en' 
            ? ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']
            : ['Pzt', 'Sal', 'Çar', 'Per', 'Cum', 'Cmt', 'Paz'];
        dayHeaders.forEach(day => {
            const header = document.createElement('div');
            header.className = 'calendar-day-header';
            header.textContent = day;
            grid.appendChild(header);
        });
        
        // Previous month days
        for (let i = firstDay - 1; i >= 0; i--) {
            const day = document.createElement('div');
            day.className = 'calendar-day other-month';
            day.textContent = daysInPrevMonth - i;
            grid.appendChild(day);
        }
        
        // Current month days
        for (let i = 1; i <= daysInMonth; i++) {
            const day = document.createElement('div');
            day.className = 'calendar-day';
            day.textContent = i;
            
            // Check if day has event
            const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(i).padStart(2, '0')}`;
            const dayEvents = this.events.filter(event => {
                const eventDate = `${event.date.getFullYear()}-${String(event.date.getMonth() + 1).padStart(2, '0')}-${String(event.date.getDate()).padStart(2, '0')}`;
                return eventDate === dateStr;
            });
            
            if (dayEvents.length > 0) {
                day.classList.add('has-event');
                day.style.cursor = 'pointer';
                
                // Add click event to show modal
                day.addEventListener('click', () => {
                    this.showEventModal(dayEvents);
                });
            }
            
            grid.appendChild(day);
        }
        
        // Fill remaining cells
        const totalCells = grid.children.length;
        const remainingCells = 42 - totalCells; // 6 rows * 7 days
        for (let i = 1; i <= remainingCells; i++) {
            const day = document.createElement('div');
            day.className = 'calendar-day other-month';
            day.textContent = i;
            grid.appendChild(day);
        }
    }

    showEventModal(events) {
        // Remove existing modal if any
        const existingModal = document.getElementById('eventModal');
        if (existingModal) {
            existingModal.remove();
        }

        // Create modal
        const modal = document.createElement('div');
        modal.id = 'eventModal';
        modal.className = 'event-modal';
        const lang = (window.translations && (window.translations.currentLang || window.translations.lang)) || 'tr';
        const labels = {
            tr: { title: 'Etkinlikler', detail: 'Detayları Gör' },
            en: { title: 'Events', detail: 'View Details' }
        };
        const l = labels[lang] || labels.tr;
        const detailUrlBase = lang === 'en' ? 'etkinlik-detay.php?id=' : 'etkinlik-detay.php?id=';
        const detailLang = lang === 'en' ? '&lang=en' : '';
        modal.innerHTML = `
            <div class="event-modal-overlay"></div>
            <div class="event-modal-content">
                <div class="event-modal-header">
                    <h3>${l.title}</h3>
                    <button class="event-modal-close" onclick="this.closest('.event-modal').remove()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="event-modal-body">
                    ${events.map(event => `
                        <div class="event-modal-item">
                            <h4>${event.title}</h4>
                            ${event.event_time ? `<p style="color: #666; margin: 8px 0;"><i class="far fa-clock"></i> ${event.event_time}</p>` : ''}
                            ${event.location ? `<p style="color: #666; margin: 8px 0;"><i class="fas fa-map-marker-alt"></i> ${event.location}</p>` : ''}
                            ${event.summary ? `<p style="margin-top: 12px; line-height: 1.6;">${event.summary}</p>` : ''}
                            <a href="${detailUrlBase}${event.id}${detailLang}" style="display: inline-block; margin-top: 12px; color: #1a4d7a; font-weight: 600; text-decoration: none;">
                                ${l.detail} <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    `).join('<hr style="margin: 20px 0; border: none; border-top: 1px solid #e0e0e0;">')}
                </div>
            </div>
        `;

        document.body.appendChild(modal);

        // Close on overlay click
        modal.querySelector('.event-modal-overlay').addEventListener('click', () => {
            modal.remove();
        });

        // Close on ESC key
        document.addEventListener('keydown', function escHandler(e) {
            if (e.key === 'Escape') {
                modal.remove();
                document.removeEventListener('keydown', escHandler);
            }
        });
    }
}

// Initialize calendar when DOM is ready
document.addEventListener('DOMContentLoaded', async () => {
    const calendar = new CalendarManager();
    await calendar.init();
});

