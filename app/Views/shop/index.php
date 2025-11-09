<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1 class="page-title">Loja Escolar</h1>
        <p class="page-subtitle">Uniformes, livros e material escolar</p>
    </div>
</section>

<!-- Coming Soon -->
<section class="section">
    <div class="container">
        <div class="coming-soon-wrapper">
            <div class="coming-soon-icon">
                <svg width="120" height="120" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="9" cy="21" r="1"/>
                    <circle cx="20" cy="21" r="1"/>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                </svg>
            </div>
            
            <h2>Em Breve!</h2>
            <p class="lead">A nossa loja online estará disponível em breve. Aqui poderá adquirir:</p>
            
            <div class="features-list">
                <div class="feature-item">
                    <svg width="24" height="24" fill="currentColor">
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                    </svg>
                    <span>Uniformes escolares</span>
                </div>
                
                <div class="feature-item">
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                    </svg>
                    <span>Livros e manuais escolares</span>
                </div>
                
                <div class="feature-item">
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                        <polyline points="10 9 9 9 8 9"/>
                    </svg>
                    <span>Material escolar e didático</span>
                </div>
                
                <div class="feature-item">
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="2" y="7" width="20" height="15" rx="2" ry="2"/>
                        <polyline points="17 2 12 7 7 2"/>
                    </svg>
                    <span>Mochilas e acessórios</span>
                </div>
            </div>
            
            <p class="text-muted mt-4">Por enquanto, para adquirir uniformes e material escolar, entre em contacto connosco:</p>
            
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-top: 2rem;">
                <a href="<?= $url('/contactos') ?>" class="btn btn-primary btn-large">Entrar em Contacto</a>
                <a href="<?= whatsappUrl($settings['school_whatsapp'] ?? '+258879128683', 'Olá! Gostaria de informações sobre uniformes e material escolar.') ?>" 
                   target="_blank" 
                   class="btn btn-secondary btn-large">
                    <svg width="20" height="20" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    WhatsApp
                </a>
            </div>
            
            <div class="newsletter-signup mt-5">
                <h3>Seja notificado do lançamento!</h3>
                <p>Deixe o seu email para ser um dos primeiros a saber quando a loja online estiver disponível.</p>
                
                <form class="newsletter-form" onsubmit="subscribeNewsletter(event)">
                    <input type="email" placeholder="Seu email" required class="form-control">
                    <button type="submit" class="btn btn-primary">Notificar-me</button>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
function subscribeNewsletter(event) {
    event.preventDefault();
    const email = event.target.querySelector('input[type="email"]').value;
    
    // Implementar lógica de subscrição
    alert('Obrigado! Entraremos em contacto assim que a loja estiver disponível.');
    event.target.reset();
}
</script>

<style>
.coming-soon-wrapper {
    text-align: center;
    max-width: 800px;
    margin: 0 auto;
    padding: 4rem 2rem;
}

.coming-soon-icon {
    margin-bottom: 2rem;
    color: var(--primary-color, #2563eb);
}

.coming-soon-wrapper h2 {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    color: var(--gray-900, #111827);
}

.coming-soon-wrapper .lead {
    font-size: 1.25rem;
    color: var(--gray-600, #4b5563);
    margin-bottom: 3rem;
}

.features-list {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
    margin: 3rem 0;
    text-align: left;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: var(--gray-50, #f9fafb);
    border-radius: 8px;
    color: var(--gray-700, #374151);
}

.feature-item svg {
    flex-shrink: 0;
    color: var(--primary-color, #2563eb);
}

.newsletter-signup {
    background: var(--gray-50, #f9fafb);
    padding: 2rem;
    border-radius: 12px;
}

.newsletter-signup h3 {
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
}

.newsletter-form {
    display: flex;
    gap: 1rem;
    max-width: 500px;
    margin: 1.5rem auto 0;
    flex-wrap: wrap;
}

.newsletter-form .form-control {
    flex: 1;
    min-width: 250px;
}

@media (max-width: 768px) {
    .coming-soon-wrapper h2 {
        font-size: 2rem;
    }
    
    .features-list {
        grid-template-columns: 1fr;
    }
    
    .newsletter-form {
        flex-direction: column;
    }
    
    .newsletter-form .form-control {
        width: 100%;
    }
}
</style>
