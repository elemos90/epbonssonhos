<div class="teacher-card">
    <?php if (!empty($teacher['photo'])): ?>
        <div class="teacher-photo">
            <img src="<?= $e($teacher['photo']) ?>" alt="<?= $e($teacher['name']) ?>" loading="lazy">
        </div>
    <?php else: ?>
        <div class="teacher-photo-placeholder">
            <svg width="64" height="64" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M20 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
            </svg>
        </div>
    <?php endif; ?>
    
    <div class="teacher-info">
        <h3 class="teacher-name"><?= $e($teacher['name']) ?></h3>
        
        <?php if (!empty($teacher['degree'])): ?>
            <p class="teacher-degree"><?= $e($teacher['degree']) ?></p>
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
            <p class="teacher-bio"><?= $e(substr($teacher['bio'], 0, 150)) ?><?= strlen($teacher['bio']) > 150 ? '...' : '' ?></p>
        <?php endif; ?>
        
        <?php if (!empty($teacher['office_hours'])): ?>
            <div class="teacher-meta">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M12 6v6l4 2"/>
                </svg>
                <span><?= $e($teacher['office_hours']) ?></span>
            </div>
        <?php endif; ?>
        
        <div class="teacher-contact">
            <?php if (!empty($teacher['email'])): ?>
                <a href="mailto:<?= $e($teacher['email']) ?>" class="contact-link" title="Email">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                        <polyline points="22,6 12,13 2,6"/>
                    </svg>
                </a>
            <?php endif; ?>
            
            <?php if (!empty($teacher['phone'])): ?>
                <a href="tel:<?= str_replace(' ', '', $teacher['phone']) ?>" class="contact-link" title="Telefone">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                    </svg>
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>
