<!-- Hero Section -->
<section class="contact-hero">
    <div class="contact-hero-overlay"></div>
    <div class="container">
        <div class="contact-hero-content">
            <div class="contact-hero-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                    <polyline points="22,6 12,13 2,6"></polyline>
                </svg>
            </div>
            <h1 class="contact-hero-title">Entre em Contacto</h1>
            <p class="contact-hero-subtitle">Estamos aqui para responder às suas questões e agendar uma visita à escola</p>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="section" style="padding-top: 3rem;">
    <div class="container">
        <div class="contact-grid-modern">
            <!-- Contact Info -->
            <div class="contact-info-modern">
                <h2 class="contact-section-title">Fale Connosco</h2>
                <p class="contact-section-subtitle">Ficaremos felizes em responder às suas questões e agendar uma visita à escola.</p>
                
                <div class="contact-card-modern">
                    <div class="contact-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                    </div>
                    <div class="contact-card-content">
                        <h4 class="contact-card-title">Endereço</h4>
                        <p class="contact-card-text"><?= $e($settings['school_address'] ?? 'Av. Mouzinho de Alburquerque, Bairro de Chaimite') ?></p>
                        <p class="contact-card-text"><?= $e($settings['school_city'] ?? 'Maputo') ?>, <?= $e($settings['school_country'] ?? 'Moçambique') ?></p>
                    </div>
                </div>
                
                <div class="contact-card-modern">
                    <div class="contact-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                    </div>
                    <div class="contact-card-content">
                        <h4 class="contact-card-title">Telefone</h4>
                        <p class="contact-card-text"><a href="tel:<?= str_replace(' ', '', $settings['school_phone'] ?? '+258879128683') ?>" class="contact-link"><?= $e($settings['school_phone'] ?? '+258 87 912 8683') ?></a></p>
                    </div>
                </div>
                
                <div class="contact-card-modern">
                    <div class="contact-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                            <polyline points="22,6 12,13 2,6"></polyline>
                        </svg>
                    </div>
                    <div class="contact-card-content">
                        <h4 class="contact-card-title">Email</h4>
                        <p class="contact-card-text"><a href="mailto:<?= $e($settings['school_email'] ?? 'egaslemos@gmail.com') ?>" class="contact-link"><?= $e($settings['school_email'] ?? 'egaslemos@gmail.com') ?></a></p>
                    </div>
                </div>
                
                <div class="contact-card-modern">
                    <div class="contact-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </div>
                    <div class="contact-card-content">
                        <h4 class="contact-card-title">Horário de Atendimento</h4>
                        <p class="contact-card-text"><?= nl2br($e($settings['office_hours'] ?? 'Segunda a Sexta: 07h00 - 17h00')) ?></p>
                    </div>
                </div>
                
                <div class="contact-card-modern">
                    <div class="contact-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"></path>
                        </svg>
                    </div>
                    <div class="contact-card-content">
                        <h4 class="contact-card-title">WhatsApp</h4>
                        <p class="contact-card-text"><a href="<?= whatsappUrl($settings['school_whatsapp'] ?? '+258879128683', 'Olá! Gostaria de obter mais informações sobre a escola.') ?>" target="_blank" rel="noopener noreferrer" class="contact-link"><?= $e($settings['school_phone'] ?? '+258 87 912 8683') ?></a></p>
                    </div>
                </div>
                
                <?php if (!empty($settings['facebook_url']) || !empty($settings['instagram_url'])): ?>
                <div class="social-card-modern">
                    <h4 class="social-card-title">Redes Sociais</h4>
                    <div class="social-links-modern">
                        <?php if (!empty($settings['facebook_url'])): ?>
                        <a href="<?= $e($settings['facebook_url']) ?>" target="_blank" rel="noopener noreferrer" class="social-link-modern" title="Facebook">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"></path></svg>
                        </a>
                        <?php endif; ?>
                        
                        <?php if (!empty($settings['instagram_url'])): ?>
                        <a href="<?= $e($settings['instagram_url']) ?>" target="_blank" rel="noopener noreferrer" class="social-link-modern" title="Instagram">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"></path></svg>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Contact Form -->
            <div class="contact-form-wrapper-modern">
                <h2 class="form-title-modern">Envie-nos uma Mensagem</h2>
                <p class="form-subtitle-modern">Preencha o formulário abaixo e entraremos em contacto em breve.</p>
                <form method="POST" action="<?= $url('/contactos') ?>" class="contact-form-modern">
                    <?= $csrf() ?>
                    
                    <div class="form-group">
                        <label for="name">Nome Completo *</label>
                        <input type="text" id="name" name="name" value="<?= $old('name') ?>" required class="form-control <?= $hasError('name') ? 'is-invalid' : '' ?>">
                        <?php if ($hasError('name')): ?>
                            <span class="error-message"><?= $error('name') ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" value="<?= $old('email') ?>" required class="form-control <?= $hasError('email') ? 'is-invalid' : '' ?>">
                        <?php if ($hasError('email')): ?>
                            <span class="error-message"><?= $error('email') ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Telefone</label>
                        <input type="tel" id="phone" name="phone" value="<?= $old('phone') ?>" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Assunto *</label>
                        <select id="subject" name="subject" required class="form-control <?= $hasError('subject') ? 'is-invalid' : '' ?>">
                            <option value="">Selecione o assunto</option>
                            <option value="informacoes" <?= $old('subject') === 'informacoes' ? 'selected' : '' ?>>Informações Gerais</option>
                            <option value="admissoes" <?= $old('subject') === 'admissoes' ? 'selected' : '' ?>>Admissões e Matrículas</option>
                            <option value="pedagogico" <?= $old('subject') === 'pedagogico' ? 'selected' : '' ?>>Questões Pedagógicas</option>
                            <option value="financeiro" <?= $old('subject') === 'financeiro' ? 'selected' : '' ?>>Assuntos Financeiros</option>
                            <option value="reclamacao" <?= $old('subject') === 'reclamacao' ? 'selected' : '' ?>>Reclamação</option>
                            <option value="outros" <?= $old('subject') === 'outros' ? 'selected' : '' ?>>Outros</option>
                        </select>
                        <?php if ($hasError('subject')): ?>
                            <span class="error-message"><?= $error('subject') ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Mensagem *</label>
                        <textarea id="message" name="message" rows="5" required class="form-control <?= $hasError('message') ? 'is-invalid' : '' ?>"><?= $old('message') ?></textarea>
                        <?php if ($hasError('message')): ?>
                            <span class="error-message"><?= $error('message') ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <button type="submit" class="btn-submit-modern" style="background: #667eea !important; color: white !important;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="22" y1="2" x2="11" y2="13"></line>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                        </svg>
                        <span style="color: white !important;">Enviar Mensagem</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="map-section-modern">
    <div class="container">
        <div class="map-header-modern">
            <div class="map-icon-modern">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24\" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                    <circle cx="12" cy="10" r="3"></circle>
                </svg>
            </div>
            <h2 class="map-title-modern">Como Chegar</h2>
            <p class="map-subtitle-modern">Encontre-nos no mapa e planeie a sua visita</p>
        </div>
        <div class="map-wrapper-modern">
            <!-- Google Maps Embed - Substitua com as coordenadas corretas -->
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3584.7374662849806!2d32.573248315035594!3d-25.96553998404!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjXCsDU3JzU1LjkiUyAzMsKwMzQnMjcuNyJF!5e0!3m2!1spt-PT!2smz!4v1234567890123!5m2!1spt-PT!2smz" 
                width="100%" 
                height="500" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>

<style>
/* ===== CONTACT HERO ===== */
.contact-hero {
    position: relative;
    background: #667eea;
    padding: 4rem 0 3rem;
    overflow: hidden;
    margin-bottom: 0;
}

.contact-hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.1);
}

.contact-hero-content {
    position: relative;
    z-index: 2;
    text-align: center;
    color: white;
}

.contact-hero-icon {
    margin: 0 auto 1.5rem;
    width: 80px;
    height: 80px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.contact-hero-icon svg {
    stroke: white;
}

.contact-hero-title {
    font-size: clamp(2.5rem, 5vw, 4rem);
    font-weight: 900;
    margin-bottom: 1rem;
    line-height: 1.2;
}

.contact-hero-subtitle {
    font-size: clamp(1.125rem, 2vw, 1.5rem);
    opacity: 0.95;
    max-width: 700px;
    margin: 0 auto;
}

/* ===== CONTACT GRID ===== */
.contact-grid-modern {
    display: grid;
    grid-template-columns: 1fr 1.2fr;
    gap: 3rem;
}

/* ===== CONTACT INFO ===== */
.contact-info-modern {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.contact-section-title {
    font-size: clamp(1.75rem, 3vw, 2.25rem);
    font-weight: 900;
    color: var(--gray-900);
    margin-bottom: 0.5rem;
}

.contact-section-subtitle {
    font-size: 1.0625rem;
    line-height: 1.7;
    color: var(--gray-600);
    margin-bottom: 1rem;
}

/* ===== CONTACT CARDS ===== */
.contact-card-modern {
    display: flex;
    gap: 1.25rem;
    padding: 1.5rem;
    background: white;
    border-radius: 12px;
    border: 1px solid var(--gray-100);
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
}

.contact-card-modern:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    border-color: var(--primary);
}

.contact-card-icon {
    width: 48px;
    height: 48px;
    background: rgba(102, 126, 234, 0.1);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.contact-card-icon svg {
    color: var(--primary);
}

.contact-card-content {
    flex: 1;
}

.contact-card-title {
    font-size: 1.0625rem;
    font-weight: 800;
    color: var(--gray-900);
    margin-bottom: 0.5rem;
}

.contact-card-text {
    font-size: 0.9375rem;
    line-height: 1.6;
    color: var(--gray-600);
    margin: 0;
}

.contact-card-text + .contact-card-text {
    margin-top: 0.25rem;
}

.contact-link {
    color: var(--primary);
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
}

.contact-link:hover {
    color: #5568d3;
}

/* ===== SOCIAL CARD ===== */
.social-card-modern {
    padding: 1.5rem;
    background: var(--gray-50);
    border-radius: 12px;
}

.social-card-title {
    font-size: 1.0625rem;
    font-weight: 800;
    color: var(--gray-900);
    margin-bottom: 1rem;
}

.social-links-modern {
    display: flex;
    gap: 0.75rem;
}

.social-link-modern {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 48px;
    height: 48px;
    background: white;
    border-radius: 10px;
    color: var(--gray-700);
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.social-link-modern:hover {
    background: var(--primary);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

/* ===== CONTACT FORM ===== */
.contact-form-wrapper-modern {
    background: white;
    padding: 2.5rem;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: 1px solid var(--gray-100);
}

.form-title-modern {
    font-size: clamp(1.5rem, 3vw, 2rem);
    font-weight: 900;
    color: var(--gray-900);
    margin-bottom: 0.5rem;
}

.form-subtitle-modern {
    font-size: 1rem;
    color: var(--gray-600);
    margin-bottom: 2rem;
}

.contact-form-modern .form-group {
    margin-bottom: 1.5rem;
}

.contact-form-modern label {
    display: block;
    font-size: 0.9375rem;
    font-weight: 600;
    color: var(--gray-700);
    margin-bottom: 0.5rem;
}

.contact-form-modern .form-control {
    width: 100%;
    padding: 0.875rem 1rem;
    border: 2px solid var(--gray-200);
    border-radius: 10px;
    font-size: 0.9375rem;
    color: var(--gray-900);
    background: white;
    transition: all 0.3s ease;
}

.contact-form-modern .form-control:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.contact-form-modern .form-control.is-invalid {
    border-color: #dc2626;
}

.contact-form-modern .error-message {
    display: block;
    margin-top: 0.5rem;
    font-size: 0.875rem;
    color: #dc2626;
}

.contact-form-modern textarea.form-control {
    resize: vertical;
    min-height: 120px;
}

.btn-submit-modern {
    width: 100%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    padding: 1rem 2rem;
    background: #667eea;
    color: white;
    border: none;
    border-radius: 12px;
    font-weight: 700;
    font-size: 1.0625rem;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.btn-submit-modern:hover {
    background: #5568d3;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
}

.btn-submit-modern svg {
    flex-shrink: 0;
}

/* ===== MAP SECTION ===== */
.map-section-modern {
    padding: 5rem 0;
    background: var(--gray-50);
}

.map-header-modern {
    text-align: center;
    margin-bottom: 3rem;
}

.map-icon-modern {
    width: 80px;
    height: 80px;
    margin: 0 auto 1.5rem;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
}

.map-icon-modern svg {
    color: var(--primary);
}

.map-title-modern {
    font-size: clamp(2rem, 4vw, 2.5rem);
    font-weight: 900;
    color: var(--gray-900);
    margin-bottom: 0.75rem;
}

.map-subtitle-modern {
    font-size: 1.125rem;
    color: var(--gray-600);
    max-width: 600px;
    margin: 0 auto;
}

.map-wrapper-modern {
    background: white;
    padding: 0.75rem;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: 1px solid var(--gray-100);
}

.map-wrapper-modern iframe {
    border-radius: 12px;
    display: block;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 1024px) {
    .contact-grid-modern {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
}

@media (max-width: 768px) {
    .contact-hero {
        padding: 3rem 0 2.5rem;
    }
    
    .contact-form-wrapper-modern {
        padding: 2rem;
    }
    
    .map-section-modern {
        padding: 3rem 0;
    }
    
    .map-wrapper-modern iframe {
        height: 400px;
    }
}

@media (max-width: 480px) {
    .contact-hero {
        padding: 2.5rem 0 2rem;
    }
    
    .contact-card-modern {
        flex-direction: column;
        text-align: center;
    }
    
    .contact-card-icon {
        margin: 0 auto;
    }
    
    .contact-form-wrapper-modern {
        padding: 1.5rem;
    }
    
    .map-wrapper-modern iframe {
        height: 350px;
    }
}
</style>
