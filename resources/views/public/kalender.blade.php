@extends('layouts.guest')
@section('title', 'Kalender Rapat DPRD')

@section('content')
<style>
    /* ===== CALENDAR SYSTEM (siap-cal- namespaces to avoid overrides) ===== */
    .calendar-container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 1.5rem;
    }

    .calendar-layout {
        display: grid;
        grid-template-columns: 1.6fr 1fr;
        gap: 2rem;
        margin-top: 1.5rem;
        align-items: start;
    }

    @media (max-width: 992px) {
        .calendar-layout {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
    }

    /* Left Card: Calendar Grid Container */
    .calendar-card {
        background: white;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.02);
        overflow: hidden;
    }

    .calendar-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.5rem;
        border-bottom: 1px solid #f1f5f9;
        background: #f8fafc;
    }

    .calendar-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .calendar-nav-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: 1px solid #e2e8f0;
        background: white;
        color: #475569;
        font-weight: bold;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }

    .calendar-nav-btn:hover {
        background: #2563eb;
        color: white;
        border-color: #2563eb;
    }

    /* The main Grid of Days */
    .siap-cal-grid {
        display: grid !important;
        grid-template-columns: repeat(7, minmax(0, 1fr)) !important;
        background: #cbd5e1 !important; /* Visual dividers */
        gap: 1px !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }

    .siap-cal-weekday-header {
        display: grid !important;
        grid-template-columns: repeat(7, minmax(0, 1fr)) !important;
        background: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0 !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }

    .siap-weekday {
        padding: 0.75rem 0.5rem !important;
        text-align: center !important;
        font-size: 0.75rem !important;
        font-weight: 700 !important;
        color: #64748b !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        box-sizing: border-box !important;
    }

    /* Single Day Cell */
    .siap-cal-day {
        background: white !important;
        min-height: 100px !important;
        padding: 0.5rem !important;
        position: relative !important;
        cursor: pointer !important;
        display: flex !important;
        flex-direction: column !important;
        justify-content: space-between !important;
        transition: all 0.2s !important;
        box-sizing: border-box !important;
        width: auto !important; /* Reset width to let grid determine it */
        height: auto !important;
        float: none !important; /* Reset float if any */
        margin: 0 !important;
    }

    .siap-cal-day:hover {
        background: #f8fafc !important;
    }

    .siap-cal-day.different-month {
        background: #f8fafc !important;
        color: #cbd5e1 !important;
        cursor: not-allowed !important;
    }

    .siap-cal-day.selected {
        background: #eff6ff !important;
        box-shadow: inset 0 0 0 2px #2563eb !important;
        z-index: 10 !important;
    }

    .siap-cal-day.today {
        background: #fffbeb !important;
        box-shadow: inset 0 0 0 1px #fef3c7 !important;
    }

    .siap-cal-day.today .day-number {
        background: #2563eb !important;
        color: white !important;
        width: 24px !important;
        height: 24px !important;
        border-radius: 50% !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-weight: 700 !important;
    }

    .day-number {
        font-size: 0.875rem !important;
        font-weight: 600 !important;
        color: #475569 !important;
        align-self: flex-end !important;
        margin-bottom: 0.25rem !important;
    }

    .siap-cal-day.different-month .day-number {
        color: #cbd5e1 !important;
    }

    .day-events {
        display: flex !important;
        flex-direction: column !important;
        gap: 0.25rem !important;
        flex-grow: 1 !important;
        overflow: hidden !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }

    .event-dot-container {
        display: none;
        gap: 0.15rem;
        justify-content: center;
        margin-top: 0.25rem;
    }

    @media (max-width: 768px) {
        .siap-cal-day {
            min-height: 60px !important;
            padding: 0.25rem !important;
            align-items: center !important;
            justify-content: center !important;
        }
        .day-events {
            display: none !important;
        }
        .event-dot-container {
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 2px !important;
            justify-content: center !important;
            margin-top: 0.25rem !important;
        }
        .day-number {
            align-self: center !important;
            margin-bottom: 0 !important;
            font-size: 0.8rem !important;
        }
    }

    .event-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }

    .event-dot.komisi-1 { background-color: #3b82f6; }
    .event-dot.komisi-2 { background-color: #10b981; }
    .event-dot.komisi-3 { background-color: #8b5cf6; }
    .event-dot.komisi-4 { background-color: #f97316; }

    .event-pill {
        font-size: 0.7rem !important;
        padding: 0.15rem 0.35rem !important;
        border-radius: 4px !important;
        white-space: nowrap !important;
        text-overflow: ellipsis !important;
        overflow: hidden !important;
        font-weight: 600 !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
    }

    .event-pill.komisi-1 { background: #eff6ff !important; color: #1e40af !important; border-left: 2px solid #3b82f6 !important; }
    .event-pill.komisi-2 { background: #ecfdf5 !important; color: #065f46 !important; border-left: 2px solid #10b981 !important; }
    .event-pill.komisi-3 { background: #f5f3ff !important; color: #5b21b6 !important; border-left: 2px solid #8b5cf6 !important; }
    .event-pill.komisi-4 { background: #fff7ed !important; color: #9a3412 !important; border-left: 2px solid #f97316 !important; }

    /* Right Card: Sidebar Details */
    .detail-card {
        height: 100%;
        min-height: 480px;
        display: flex;
        flex-direction: column;
    }

    .detail-header {
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 1rem;
        margin-bottom: 1rem;
    }

    .detail-title {
        font-size: 1.15rem;
        font-weight: 700;
        color: #0f172a;
    }

    .detail-date {
        font-size: 0.85rem;
        color: #64748b;
        margin-top: 0.25rem;
    }

    .events-list {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        gap: 1rem;
        overflow-y: auto;
    }

    .meeting-detail-item {
        background: #f8fafc;
        border-radius: 12px;
        padding: 1.25rem;
        border: 1px solid #e2e8f0;
        transition: all 0.2s;
    }

    .meeting-detail-item:hover {
        border-color: #cbd5e1;
        background: #f1f5f9;
        transform: translateY(-1px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }

    .meeting-title {
        font-size: 1rem;
        font-weight: 700;
        color: #1e293b;
        line-height: 1.4;
        margin-bottom: 0.5rem;
    }

    .meeting-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        font-size: 0.8rem;
        color: #475569;
        margin: 0.75rem 0;
    }

    .meeting-meta-item {
        display: flex;
        align-items: center;
        gap: 0.35rem;
    }

    .meeting-agenda {
        font-size: 0.85rem;
        color: #334155;
        border-top: 1px solid #e2e8f0;
        padding-top: 0.75rem;
        margin-top: 0.75rem;
        line-height: 1.5;
    }

    .empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 4rem 1.5rem;
        text-align: center;
        color: #94a3b8;
        flex-grow: 1;
    }

    .empty-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
    }

    .empty-text {
        font-size: 0.9rem;
        font-weight: 500;
        color: #64748b;
    }
</style>

<section style="padding: 3rem 0; background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%); min-height: 80vh;">
    <div class="calendar-container">
        
        <!-- Heading -->
        <div style="margin-bottom: 2rem;">
            <span class="badge badge-blue" style="margin-bottom: 0.5rem;">Agenda Legislatif</span>
            <h2 style="font-size: 2rem; font-weight: 800; color: #0f172a; margin-bottom: 0.5rem; letter-spacing: -0.5px;">📅 Kalender Rapat DPRD</h2>
            <p style="color: #64748b; font-size: 0.95rem; max-width: 600px;">Jadwal rapat komisi, dengar pendapat, dan kegiatan DPRD Kota Banjarmasin yang bersifat terbuka untuk umum.</p>
        </div>

        <!-- Main Layout Grid -->
        <div class="calendar-layout">
            
            <!-- Left Side: Interactive Calendar -->
            <div class="calendar-card">
                <div class="calendar-header">
                    <h4 class="calendar-title">
                        <span id="currentMonthYear">Mei 2026</span>
                    </h4>
                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                        <button class="calendar-nav-btn" id="prevMonthBtn" title="Bulan Sebelumnya">←</button>
                        <button class="calendar-nav-btn" id="todayBtn" title="Kembali ke Bulan Ini" style="width: auto; padding: 0 0.85rem; border-radius: 9999px; font-size: 0.8rem; font-weight: 600;">Bulan Ini</button>
                        <button class="calendar-nav-btn" id="nextMonthBtn" title="Bulan Berikutnya">→</button>
                    </div>
                </div>
                
                <div class="siap-cal-weekday-header">
                    <div class="siap-weekday">Sen</div>
                    <div class="siap-weekday">Sel</div>
                    <div class="siap-weekday">Rab</div>
                    <div class="siap-weekday">Kam</div>
                    <div class="siap-weekday">Jum</div>
                    <div class="siap-weekday">Sab</div>
                    <div class="siap-weekday">Min</div>
                </div>
                
                <div class="siap-cal-grid" id="calendarDaysGrid">
                    <!-- Populated by Javascript -->
                </div>
            </div>

            <!-- Right Side: Selected Date Details -->
            <div class="card detail-card">
                <div class="detail-header">
                    <div class="detail-title" id="selectedDateTitle">Jadwal Rapat</div>
                    <div class="detail-date" id="selectedDateSubtitle">Pilih tanggal pada kalender</div>
                </div>
                
                <div class="events-list" id="selectedEventsList">
                    <!-- Populated by Javascript -->
                </div>
            </div>
            
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const events = @json($jadwal);
        
        // Helper to parse Laravel model dates correctly
        function parseEventDate(tanggalStr) {
            if (!tanggalStr) return '';
            return tanggalStr.includes('T') ? tanggalStr.split('T')[0] : tanggalStr.substring(0, 10);
        }

        // Group events by date (YYYY-MM-DD)
        const eventsByDate = {};
        events.forEach(event => {
            const dateStr = parseEventDate(event.tanggal);
            if (dateStr) {
                if (!eventsByDate[dateStr]) {
                    eventsByDate[dateStr] = [];
                }
                eventsByDate[dateStr].push(event);
            }
        });

        let currentDate = new Date();
        const today = new Date();
        const todayStr = today.toISOString().split('T')[0];
        
        let selectedDateStr = todayStr;

        // Smart month initialization: If the current month has no events but there are events in database,
        // navigate to the closest month containing events for a better initial user experience.
        const currentMonthKey = `${currentDate.getFullYear()}-${String(currentDate.getMonth() + 1).padStart(2, '0')}`;
        const monthsWithEvents = Object.keys(eventsByDate).map(d => d.substring(0, 7));
        if (monthsWithEvents.length > 0 && !monthsWithEvents.includes(currentMonthKey)) {
            let closestDate = null;
            let minDiff = Infinity;
            Object.keys(eventsByDate).forEach(d => {
                const diff = Math.abs(new Date(d) - today);
                if (diff < minDiff) {
                    minDiff = diff;
                    closestDate = new Date(d);
                }
            });
            if (closestDate) {
                currentDate = closestDate;
                selectedDateStr = closestDate.toISOString().split('T')[0];
            }
        }

        const monthNames = [
            "Januari", "Februari", "Maret", "April", "Mei", "Juni",
            "Juli", "Agustus", "September", "Oktober", "November", "Desember"
        ];

        // Cache elements
        const currentMonthYearText = document.getElementById('currentMonthYear');
        const calendarDaysGrid = document.getElementById('calendarDaysGrid');
        const prevMonthBtn = document.getElementById('prevMonthBtn');
        const nextMonthBtn = document.getElementById('nextMonthBtn');
        const todayBtn = document.getElementById('todayBtn');
        const selectedDateTitle = document.getElementById('selectedDateTitle');
        const selectedDateSubtitle = document.getElementById('selectedDateSubtitle');
        const selectedEventsList = document.getElementById('selectedEventsList');

        function renderCalendar() {
            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();

            // Set Header Title
            currentMonthYearText.textContent = `${monthNames[month]} ${year}`;

            // Math to lay out grid days
            const firstDayIndex = new Date(year, month, 1).getDay();
            const startDayOffset = firstDayIndex === 0 ? 6 : firstDayIndex - 1; // Mon=0 to Sun=6
            const totalDays = new Date(year, month + 1, 0).getDate();
            const prevTotalDays = new Date(year, month, 0).getDate();

            let gridHtml = '';

            // 1. Previous Month Days (Padding)
            for (let i = startDayOffset; i > 0; i--) {
                const dayNum = prevTotalDays - i + 1;
                gridHtml += `
                    <div class="siap-cal-day different-month">
                        <span class="day-number">${dayNum}</span>
                    </div>
                `;
            }

            // 2. Current Month Days
            for (let day = 1; day <= totalDays; day++) {
                const dayStr = String(day).padStart(2, '0');
                const monthStr = String(month + 1).padStart(2, '0');
                const dateKey = `${year}-${monthStr}-${dayStr}`;

                const dayEvents = eventsByDate[dateKey] || [];
                const isToday = dateKey === todayStr;
                const isSelected = dateKey === selectedDateStr;

                let dayClass = 'siap-cal-day';
                if (isToday) dayClass += ' today';
                if (isSelected) dayClass += ' selected';

                // Build event preview pills for Desktop
                let eventPillsHtml = '';
                // Build event dots for Mobile
                let eventDotsHtml = '';

                dayEvents.forEach(event => {
                    const komisiName = event.komisi ? event.komisi.nama : 'Umum';
                    eventPillsHtml += `
                        <div class="event-pill komisi-${event.komisi_id || 1}" title="${escapeHtml(event.nama)}">
                            ${escapeHtml(event.nama)}
                        </div>
                    `;
                    eventDotsHtml += `<span class="event-dot komisi-${event.komisi_id || 1}"></span>`;
                });

                gridHtml += `
                    <div class="${dayClass}" data-date="${dateKey}">
                        <span class="day-number">${day}</span>
                        <div class="day-events">
                            ${eventPillsHtml}
                        </div>
                        <div class="event-dot-container">
                            ${eventDotsHtml}
                        </div>
                    </div>
                `;
            }

            // 3. Next Month Days (Padding to fill grid row)
            const totalGridCells = startDayOffset + totalDays;
            const remainingCells = totalGridCells % 7 === 0 ? 0 : 7 - (totalGridCells % 7);
            for (let i = 1; i <= remainingCells; i++) {
                gridHtml += `
                    <div class="siap-cal-day different-month">
                        <span class="day-number">${i}</span>
                    </div>
                `;
            }

            calendarDaysGrid.innerHTML = gridHtml;

            // Add Click Listeners
            document.querySelectorAll('.siap-cal-day:not(.different-month)').forEach(dayEl => {
                dayEl.addEventListener('click', function() {
                    // Remove previous selection
                    const activeDay = calendarDaysGrid.querySelector('.siap-cal-day.selected');
                    if (activeDay) activeDay.classList.remove('selected');

                    // Add new selection
                    this.classList.add('selected');

                    const dateStr = this.getAttribute('data-date');
                    selectedDateStr = dateStr;
                    displayEventsForDate(dateStr);
                });
            });

            // Refresh events view for current selected date
            displayEventsForDate(selectedDateStr);
        }

        // Display meetings for a specific date in the right panel
        function displayEventsForDate(dateStr) {
            const dayEvents = eventsByDate[dateStr] || [];
            
            // Set Titles
            selectedDateTitle.textContent = "Detail Jadwal Rapat";
            selectedDateSubtitle.textContent = formatIndonesianDate(dateStr);

            if (dayEvents.length === 0) {
                selectedEventsList.innerHTML = `
                    <div class="empty-state">
                        <div class="empty-icon">📅</div>
                        <div class="empty-text">Tidak ada jadwal rapat pada tanggal ini.</div>
                    </div>
                `;
                return;
            }

            let html = '';
            dayEvents.forEach(event => {
                const komisiName = event.komisi ? event.komisi.nama : 'Umum';
                const agendaText = event.agenda || 'Tidak ada agenda spesifik.';

                html += `
                    <div class="meeting-detail-item">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 0.5rem; margin-bottom: 0.5rem;">
                            <h5 class="meeting-title">${escapeHtml(event.nama)}</h5>
                            <span class="badge badge-${getBadgeColor(event.komisi_id)}">${escapeHtml(komisiName)}</span>
                        </div>
                        <div class="meeting-meta">
                            <div class="meeting-meta-item">
                                <span>📍</span> <strong>${escapeHtml(event.lokasi)}</strong>
                            </div>
                        </div>
                        <div class="meeting-agenda">
                            <strong>Agenda Rapat:</strong>
                            <p style="margin-top: 0.35rem; color: #475569;">${escapeHtml(agendaText)}</p>
                        </div>
                    </div>
                `;
            });
            selectedEventsList.innerHTML = html;
        }

        // --- NAVIGATION HANDLERS ---
        prevMonthBtn.addEventListener('click', () => {
            currentDate.setMonth(currentDate.getMonth() - 1);
            renderCalendar();
        });

        nextMonthBtn.addEventListener('click', () => {
            currentDate.setMonth(currentDate.getMonth() + 1);
            renderCalendar();
        });

        todayBtn.addEventListener('click', () => {
            currentDate = new Date();
            selectedDateStr = todayStr;
            renderCalendar();
        });

        // --- HELPERS ---
        function formatIndonesianDate(dateStr) {
            const days = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
            const months = [
                "Januari", "Februari", "Maret", "April", "Mei", "Juni",
                "Juli", "Agustus", "September", "Oktober", "November", "Desember"
            ];
            
            const parts = dateStr.split('-');
            const d = new Date(parts[0], parts[1] - 1, parts[2]);
            
            const dayName = days[d.getDay()];
            const dateNum = d.getDate();
            const monthName = months[d.getMonth()];
            const yearNum = d.getFullYear();
            
            return `${dayName}, ${dateNum} ${monthName} ${yearNum}`;
        }

        function formatTime(timeStr) {
            if (!timeStr) return '';
            if (timeStr.includes('T')) {
                const timePart = timeStr.split('T')[1];
                return timePart.substring(0, 5);
            }
            return timeStr.substring(0, 5);
        }

        // Color mapper for badges
        function getBadgeColor(komisiId) {
            switch(parseInt(komisiId)) {
                case 1: return 'blue';
                case 2: return 'green';
                case 3: return 'purple';
                case 4: return 'orange';
                default: return 'gray';
            }
        }

        function escapeHtml(text) {
            if (!text) return '';
            return text
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        // Initialize Calendar Render
        renderCalendar();
    });
</script>
@endsection
