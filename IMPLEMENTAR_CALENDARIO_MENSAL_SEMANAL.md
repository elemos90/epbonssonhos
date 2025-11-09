# 📅 Implementação: Calendário Mensal e Semanal com Modal

## CÓDIGO COMPLETO PARA COPIAR

### 1. Adicione ao final de `calendar.php` (antes do `</section>`)

```php
        <!-- VISTA MENSAL -->
        <?php if ($viewMode === 'month'): ?>
        <div class="month-view-calendar">
            <?php
            // Gerar calendário mensal
            $firstDay = strtotime("$year-$month-01");
            $daysInMonth = date('t', $firstDay);
            $startDayOfWeek = date('N', $firstDay); // 1 (segunda) a 7 (domingo)
            
            // Agrupar eventos por dia
            $eventsByDay = [];
            foreach ($events as $event) {
                $eventDate = date('Y-m-d', strtotime($event['starts_at']));
                $eventDay = date('d', strtotime($event['starts_at']));
                if (!isset($eventsByDay[$eventDay])) {
                    $eventsByDay[$eventDay] = [];
                }
                $eventsByDay[$eventDay][] = $event;
            }
            ?>
            
            <!-- Cabeçalho dos dias da semana -->
            <div class="calendar-header-days">
                <div class="day-name">Segunda</div>
                <div class="day-name">Terça</div>
                <div class="day-name">Quarta</div>
                <div class="day-name">Quinta</div>
                <div class="day-name">Sexta</div>
                <div class="day-name saturday">Sábado</div>
                <div class="day-name sunday">Domingo</div>
            </div>
            
            <!-- Grid do calendário -->
            <div class="calendar-month-grid">
                <?php
                // Células vazias antes do primeiro dia
                for ($i = 1; $i < $startDayOfWeek; $i++): ?>
                    <div class="calendar-day-cell empty"></div>
                <?php endfor;
                
                // Dias do mês
                for ($day = 1; $day <= $daysInMonth; $day++):
                    $currentDate = "$year-$month-" . str_pad($day, 2, '0', STR_PAD_LEFT);
                    $isToday = $currentDate === date('Y-m-d');
                    $dayEvents = $eventsByDay[$day] ?? [];
                    $isWeekend = date('N', strtotime($currentDate)) >= 6;
                ?>
                    <div class="calendar-day-cell <?= $isToday ? 'today' : '' ?> <?= $isWeekend ? 'weekend' : '' ?>" 
                         onclick="showDayDetails('<?= $currentDate ?>')">
                        <div class="day-number"><?= $day ?></div>
                        <div class="day-events-mini">
                            <?php foreach (array_slice($dayEvents, 0, 3) as $event): ?>
                                <div class="mini-event <?= $e($event['category']) ?>" 
                                     onclick="event.stopPropagation(); showEventModal(<?= htmlspecialchars(json_encode($event)) ?>)">
                                    <span class="mini-event-title"><?= $e(mb_substr($event['title'], 0, 20)) ?><?= mb_strlen($event['title']) > 20 ? '...' : '' ?></span>
                                </div>
                            <?php endforeach; ?>
                            <?php if (count($dayEvents) > 3): ?>
                                <div class="more-events">+<?= count($dayEvents) - 3 ?> mais</div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- VISTA SEMANAL -->
        <?php if ($viewMode === 'week'): ?>
        <div class="week-view-calendar">
            <?php
            // Calcular semana atual
            $currentWeek = $_GET['week'] ?? date('W');
            $weekStart = strtotime($year . 'W' . str_pad($currentWeek, 2, '0', STR_PAD_LEFT));
            ?>
            
            <div class="week-navigation">
                <button class="btn-week-nav" onclick="changeWeek(-1)">← Semana Anterior</button>
                <span class="week-label">Semana <?= $currentWeek ?> de <?= $year ?></span>
                <button class="btn-week-nav" onclick="changeWeek(1)">Próxima Semana →</button>
            </div>
            
            <div class="week-grid">
                <!-- Coluna de horários -->
                <div class="time-column">
                    <div class="time-header"></div>
                    <?php for ($hour = 7; $hour <= 19; $hour++): ?>
                        <div class="time-slot"><?= str_pad($hour, 2, '0', STR_PAD_LEFT) ?>:00</div>
                    <?php endfor; ?>
                </div>
                
                <!-- Colunas dos dias -->
                <?php for ($dayOffset = 0; $dayOffset < 7; $dayOffset++):
                    $currentDay = strtotime("+$dayOffset days", $weekStart);
                    $dayDate = date('Y-m-d', $currentDay);
                    $dayName = ['Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado', 'Domingo'][$dayOffset];
                    $dayNumber = date('d', $currentDay);
                    $isToday = $dayDate === date('Y-m-d');
                    
                    // Filtrar eventos do dia
                    $dayEvents = array_filter($events, function($e) use ($dayDate) {
                        return date('Y-m-d', strtotime($e['starts_at'])) === $dayDate;
                    });
                ?>
                    <div class="week-day-column">
                        <div class="week-day-header <?= $isToday ? 'today' : '' ?>">
                            <div class="week-day-name"><?= $dayName ?></div>
                            <div class="week-day-number"><?= $dayNumber ?></div>
                        </div>
                        <div class="week-day-slots">
                            <?php foreach ($dayEvents as $event):
                                $eventHour = date('H', strtotime($event['starts_at']));
                                $eventMinute = date('i', strtotime($event['starts_at']));
                                $topPosition = (($eventHour - 7) * 60 + $eventMinute);
                            ?>
                                <div class="week-event <?= $e($event['category']) ?>" 
                                     style="top: <?= $topPosition ?>px;"
                                     onclick="showEventModal(<?= htmlspecialchars(json_encode($event)) ?>)">
                                    <div class="week-event-time"><?= date('H:i', strtotime($event['starts_at'])) ?></div>
                                    <div class="week-event-title"><?= $e($event['title']) ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
        <?php endif; ?>

<!-- Modal de Detalhes do Evento -->
<div id="eventModal" class="event-modal" style="display: none;">
    <div class="modal-overlay" onclick="closeEventModal()"></div>
    <div class="modal-content">
        <button class="modal-close" onclick="closeEventModal()">×</button>
        <div id="modalBody"></div>
    </div>
</div>

<!-- JavaScript -->
<script>
// Mudar visualização
function changeView(view) {
    const url = new URL(window.location);
    url.searchParams.set('view', view);
    window.location = url.toString();
}

// Mostrar detalhes do dia
function showDayDetails(date) {
    alert('Clique em um evento específico para ver detalhes');
}

// Mostrar modal de evento
function showEventModal(event) {
    const modal = document.getElementById('eventModal');
    const modalBody = document.getElementById('modalBody');
    
    const categoryLabels = {
        'academic': 'Académico',
        'holiday': 'Feriado',
        'cultural': 'Cultural',
        'sports': 'Desportivo'
    };
    
    const categoryColors = {
        'academic': '#3b82f6',
        'holiday': '#f43f5e',
        'cultural': '#f59e0b',
        'sports': '#10b981'
    };
    
    const startDate = new Date(event.starts_at);
    const endDate = new Date(event.ends_at);
    
    modalBody.innerHTML = `
        <div class="modal-header" style="border-left: 4px solid ${categoryColors[event.category]};">
            <span class="modal-category" style="background: ${categoryColors[event.category]};">
                ${categoryLabels[event.category] || 'Evento'}
            </span>
            <h2 class="modal-title">${event.title}</h2>
        </div>
        
        <div class="modal-body">
            <div class="modal-info-item">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                <div>
                    <strong>Data e Hora:</strong><br>
                    <span>${formatDateTime(startDate)}</span>
                    ${event.all_day ? '' : ` até ${formatDateTime(endDate)}`}
                </div>
            </div>
            
            ${event.location ? `
            <div class="modal-info-item">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                    <circle cx="12" cy="10" r="3"/>
                </svg>
                <div>
                    <strong>Local:</strong><br>
                    <span>${event.location}</span>
                </div>
            </div>
            ` : ''}
            
            ${event.description ? `
            <div class="modal-info-item">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="16" y1="13" x2="8" y2="13"/>
                    <line x1="16" y1="17" x2="8" y2="17"/>
                    <line x1="10" y1="9" x2="8" y2="9"/>
                </svg>
                <div>
                    <strong>Descrição:</strong><br>
                    <p style="margin-top: 0.5rem;">${event.description}</p>
                </div>
            </div>
            ` : ''}
            
            ${event.is_holiday ? `
            <div class="modal-holiday-badge">
                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 2v4M6 2v4M3 8h18M5 4h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/>
                </svg>
                <span>Feriado Nacional de Moçambique</span>
            </div>
            ` : ''}
        </div>
        
        ${!event.is_holiday && event.id ? `
        <div class="modal-footer">
            <a href="/epbonssonhos/calendario/ical/${event.id}" class="btn-modal-action">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="7 10 12 15 17 10"/>
                    <line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                Adicionar ao Meu Calendário
            </a>
        </div>
        ` : ''}
    `;
    
    modal.style.display = 'block';
    document.body.style.overflow = 'hidden';
}

// Fechar modal
function closeEventModal() {
    const modal = document.getElementById('eventModal');
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Formatar data/hora
function formatDateTime(date) {
    const months = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
    const day = date.getDate();
    const month = months[date.getMonth()];
    const year = date.getFullYear();
    const hours = String(date.getHours()).padStart(2, '0');
    const minutes = String(date.getMinutes()).padStart(2, '0');
    
    return `${day} ${month} ${year} às ${hours}:${minutes}`;
}

// Mudar semana
function changeWeek(direction) {
    const url = new URL(window.location);
    const currentWeek = parseInt(url.searchParams.get('week') || <?= date('W') ?>);
    url.searchParams.set('week', currentWeek + direction);
    window.location = url.toString();
}

// Fechar modal com ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeEventModal();
    }
});
</script>
```

---

### 2. Adicione ao `calendar.css`

```css
/* ==== VISTA MENSAL ==== */
.month-view-calendar {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    overflow: hidden;
}

.calendar-header-days {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 1rem 0;
}

.day-name {
    text-align: center;
    color: white;
    font-weight: 600;
    font-size: 0.9375rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.day-name.saturday { color: #fef3c7; }
.day-name.sunday { color: #fce7f3; }

.calendar-month-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 1px;
    background: var(--gray-200);
}

.calendar-day-cell {
    background: white;
    min-height: 120px;
    padding: 0.75rem;
    cursor: pointer;
    transition: all 0.2s;
    position: relative;
}

.calendar-day-cell:hover {
    background: var(--gray-50);
    transform: scale(1.02);
    z-index: 1;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.calendar-day-cell.empty {
    background: var(--gray-50);
    cursor: default;
}

.calendar-day-cell.weekend {
    background: #fafafa;
}

.calendar-day-cell.today {
    background: #eff6ff;
    border: 2px solid #3b82f6;
}

.calendar-day-cell.today .day-number {
    background: #3b82f6;
    color: white;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.day-number {
    font-weight: 700;
    font-size: 1.125rem;
    color: var(--gray-900);
    margin-bottom: 0.5rem;
}

.day-events-mini {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.mini-event {
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
    border-left: 3px solid;
}

.mini-event:hover {
    transform: translateX(2px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

.mini-event.academic {
    background: #dbeafe;
    color: #1e40af;
    border-color: #3b82f6;
}

.mini-event.holiday {
    background: #fce7f3;
    color: #be123c;
    border-color: #f43f5e;
}

.mini-event.cultural {
    background: #fef3c7;
    color: #92400e;
    border-color: #f59e0b;
}

.mini-event.sports {
    background: #d1fae5;
    color: #065f46;
    border-color: #10b981;
}

.more-events {
    font-size: 0.75rem;
    color: var(--gray-600);
    font-weight: 500;
    margin-top: 0.25rem;
}

/* ==== VISTA SEMANAL ==== */
.week-view-calendar {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    overflow: hidden;
}

.week-navigation {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.week-label {
    font-size: 1.25rem;
    font-weight: 600;
}

.btn-week-nav {
    padding: 0.625rem 1.25rem;
    background: rgba(255,255,255,0.2);
    border: 2px solid white;
    color: white;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.2s;
}

.btn-week-nav:hover {
    background: white;
    color: #667eea;
}

.week-grid {
    display: grid;
    grid-template-columns: 80px repeat(7, 1fr);
    gap: 1px;
    background: var(--gray-200);
}

.time-column {
    background: var(--gray-50);
}

.time-header {
    height: 80px;
    background: var(--gray-100);
}

.time-slot {
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8125rem;
    color: var(--gray-600);
    font-weight: 500;
    border-bottom: 1px solid var(--gray-200);
}

.week-day-column {
    background: white;
}

.week-day-header {
    height: 80px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: var(--gray-50);
    border-bottom: 2px solid var(--gray-200);
}

.week-day-header.today {
    background: #eff6ff;
    border-color: #3b82f6;
}

.week-day-name {
    font-weight: 600;
    font-size: 0.875rem;
    color: var(--gray-600);
    text-transform: uppercase;
}

.week-day-number {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--gray-900);
}

.week-day-header.today .week-day-number {
    color: #3b82f6;
}

.week-day-slots {
    position: relative;
    height: 780px;
}

.week-event {
    position: absolute;
    left: 4px;
    right: 4px;
    min-height: 50px;
    padding: 0.5rem;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s;
    border-left: 3px solid;
}

.week-event:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    z-index: 10;
}

.week-event-time {
    font-size: 0.75rem;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.week-event-title {
    font-size: 0.8125rem;
    font-weight: 500;
    line-height: 1.3;
}

/* ==== MODAL DE DETALHES ==== */
.event-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 10000;
}

.modal-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
    backdrop-filter: blur(4px);
}

.modal-content {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 90%;
    max-width: 600px;
    max-height: 90vh;
    background: white;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    overflow: hidden;
    animation: modalSlideIn 0.3s ease-out;
}

@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: translate(-50%, -45%);
    }
    to {
        opacity: 1;
        transform: translate(-50%, -50%);
    }
}

.modal-close {
    position: absolute;
    top: 1rem;
    right: 1rem;
    width: 40px;
    height: 40px;
    background: rgba(0,0,0,0.1);
    border: none;
    border-radius: 50%;
    font-size: 1.5rem;
    cursor: pointer;
    transition: all 0.2s;
    z-index: 1;
}

.modal-close:hover {
    background: rgba(0,0,0,0.2);
    transform: rotate(90deg);
}

.modal-header {
    padding: 2rem;
    background: var(--gray-50);
}

.modal-category {
    display: inline-block;
    padding: 0.375rem 0.875rem;
    border-radius: 20px;
    font-size: 0.8125rem;
    font-weight: 600;
    color: white;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 1rem;
}

.modal-title {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--gray-900);
    margin: 0;
}

.modal-body {
    padding: 2rem;
    max-height: 50vh;
    overflow-y: auto;
}

.modal-info-item {
    display: flex;
    gap: 1rem;
    margin-bottom: 1.5rem;
    align-items: start;
}

.modal-info-item svg {
    flex-shrink: 0;
    color: var(--primary-color);
}

.modal-holiday-badge {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem;
    background: #fef3c7;
    border-left: 4px solid #f59e0b;
    border-radius: 8px;
    color: #92400e;
    font-weight: 600;
}

.modal-footer {
    padding: 1.5rem 2rem;
    background: var(--gray-50);
    border-top: 1px solid var(--gray-200);
}

.btn-modal-action {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    background: var(--primary-color);
    color: white;
    border-radius: 10px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s;
}

.btn-modal-action:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
}

/* Responsive */
@media (max-width: 768px) {
    .calendar-day-cell {
        min-height: 80px;
        padding: 0.5rem;
    }
    
    .week-grid {
        grid-template-columns: 60px repeat(7, 1fr);
        font-size: 0.75rem;
    }
    
    .modal-content {
        width: 95%;
        max-height: 95vh;
    }
}
```

---

## ✅ COMO APLICAR

1. **Copie todo o PHP** e cole no final de `calendar.php` (antes do `</section>`)
2. **Copie todo o CSS** e cole no final de `calendar.css`
3. **Recarregue a página** (F5)

## 🎯 RESULTADO

- ✅ Vista **Mensal** com grid de 30 dias
- ✅ Vista **Semanal** com horários
- ✅ **Modal bonito** com detalhes ao clicar
- ✅ Cores vibrantes e design moderno
- ✅ Totalmente responsivo

**PRONTO PARA USAR!** 🚀
