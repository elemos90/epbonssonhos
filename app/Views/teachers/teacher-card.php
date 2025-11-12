<div class="teacher-card-modern">
    <div class="teacher-card-header">
        <?php if (!empty($teacher['photo'])): ?>
            <div class="teacher-photo-modern">
                <img src="<?= $e($teacher['photo']) ?>" alt="<?= $e($teacher['name']) ?>" loading="lazy">
                <div class="teacher-photo-overlay"></div>
            </div>
        <?php else: ?>
            <div class="teacher-photo-placeholder-modern">
                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="teacher-info-modern">
        <h3 class="teacher-name-modern"><?= $e($teacher['name']) ?></h3>
        
        <?php if (!empty($teacher['degree'])): ?>
            <p class="teacher-degree-modern">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                    <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                </svg>
                <?= $e($teacher['degree']) ?>
            </p>
        <?php endif; ?>
        
        <?php if (!empty($teacher['subjects_json'])): ?>
            <?php $subjects = json_decode($teacher['subjects_json'], true); ?>
            <?php if (is_array($subjects) && count($subjects) > 0): ?>
                <div class="teacher-subjects">
                    <?php foreach ($subjects as $subject): ?>
                        <span class="subject-badge"><?= $e($subject) ?></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <?php if (!empty($teacher['bio'])): ?>
            <p class="teacher-bio-modern"><?= $e(substr($teacher['bio'], 0, 120)) ?><?= strlen($teacher['bio']) > 120 ? '...' : '' ?></p>
        <?php endif; ?>
        
        <?php if (!empty($teacher['office_hours'])): ?>
            <div class="teacher-meta-modern">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
                <span><?= $e($teacher['office_hours']) ?></span>
            </div>
        <?php endif; ?>
        
        <div class="teacher-contact-modern">
            <?php if (!empty($teacher['email'])): ?>
                <a href="mailto:<?= $e($teacher['email']) ?>" class="contact-link-modern" title="Email">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                </a>
            <?php endif; ?>
            
            <?php if (!empty($teacher['phone'])): ?>
                <a href="tel:<?= str_replace(' ', '', $teacher['phone']) ?>" class="contact-link-modern" title="Telefone">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
/* ===== TEACHER CARD MODERN ===== */
.teacher-card-modern {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: 1px solid var(--gray-100);
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
}

.teacher-card-modern:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
}

.teacher-card-header {
    position: relative;
}

.teacher-photo-modern {
    position: relative;
    width: 100%;
    height: 320px;
    overflow: hidden;
}

.teacher-photo-modern img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.teacher-photo-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 50%;
    background: linear-gradient(to top, rgba(0, 0, 0, 0.3), transparent);
}

.teacher-photo-placeholder-modern {
    width: 100%;
    height: 320px;
    background: var(--gray-100);
    display: flex;
    align-items: center;
    justify-content: center;
}

.teacher-photo-placeholder-modern svg {
    color: var(--gray-400);
}

.teacher-info-modern {
    padding: 1.75rem;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.teacher-name-modern {
    font-size: 1.375rem;
    font-weight: 800;
    color: var(--gray-900);
    margin-bottom: 0.75rem;
    line-height: 1.3;
}

.teacher-degree-modern {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.9375rem;
    color: var(--gray-600);
    font-weight: 600;
    margin-bottom: 1rem;
}

.teacher-degree-modern svg {
    color: var(--primary);
    flex-shrink: 0;
}

.teacher-subjects {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-bottom: 1rem;
}

.subject-badge {
    padding: 0.375rem 0.75rem;
    background: rgba(102, 126, 234, 0.1);
    color: var(--primary);
    border-radius: 6px;
    font-size: 0.8125rem;
    font-weight: 600;
}

.teacher-bio-modern {
    font-size: 0.9375rem;
    line-height: 1.6;
    color: var(--gray-600);
    margin-bottom: 1.25rem;
    flex: 1;
}

.teacher-meta-modern {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
    color: var(--gray-600);
    margin-bottom: 1.25rem;
    padding: 0.75rem 1rem;
    background: var(--gray-50);
    border-radius: 8px;
}

.teacher-meta-modern svg {
    color: var(--primary);
    flex-shrink: 0;
}

.teacher-contact-modern {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding-top: 1.25rem;
    border-top: 1px solid var(--gray-100);
}

.contact-link-modern {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    background: var(--gray-50);
    border-radius: 10px;
    color: var(--gray-700);
    text-decoration: none;
    transition: all 0.3s ease;
}

.contact-link-modern:hover {
    background: var(--primary);
    color: white;
    transform: translateY(-2px);
}

.contact-link-modern svg {
    flex-shrink: 0;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .teacher-photo-modern,
    .teacher-photo-placeholder-modern {
        height: 280px;
    }
    
    .teacher-info-modern {
        padding: 1.5rem;
    }
}

@media (max-width: 480px) {
    .teacher-photo-modern,
    .teacher-photo-placeholder-modern {
        height: 240px;
    }
    
    .teacher-info-modern {
        padding: 1.25rem;
    }
    
    .teacher-name-modern {
        font-size: 1.25rem;
    }
}
</style>
