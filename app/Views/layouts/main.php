<?php
// Carregar helpers
require_once ROOT_PATH . '/app/Helpers/functions.php';

// Obter configurações da escola
$settingModel = new \App\Models\Setting();
$schoolSettings = $settingModel->getAll();
?>
<!DOCTYPE html>
<html lang="pt-MZ">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <title><?= $e($pageTitle ?? 'Início') ?> - <?= $e($schoolSettings['school_name'] ?? 'Escola Privada Bons Sonhos') ?></title>
    
    <meta name="description" content="Escola Privada Bons Sonhos - Educação de qualidade em Maputo, Moçambique. Pré-Escolar, Ensino Primário e Secundário.">
    <meta name="keywords" content="escola privada, Maputo, Moçambique, educação, pré-escolar, ensino primário, ensino secundário">
    <meta name="author" content="Escola Privada Bons Sonhos">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= $url() ?>">
    <meta property="og:title" content="<?= $e($pageTitle ?? 'Início') ?> - Escola Privada Bons Sonhos">
    <meta property="og:description" content="Educação de qualidade em Maputo, Moçambique">
    <meta property="og:image" content="<?= $asset('images/og-image.jpg') ?>">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?= $url() ?>">
    <meta property="twitter:title" content="<?= $e($pageTitle ?? 'Início') ?> - Escola Privada Bons Sonhos">
    <meta property="twitter:description" content="Educação de qualidade em Maputo, Moçambique">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= $asset('images/favicon.png') ?>">
    
    <!-- PWA Meta Tags -->
    <meta name="theme-color" content="<?= $schoolSettings['school_primary_color'] ?? '#5B68F4' ?>">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="EPBS">
    <link rel="apple-touch-icon" href="<?= $asset('images/icons/icon-192x192.png') ?>">
    <link rel="manifest" href="/manifest.json">
    
    <!-- CSRF Token -->
    <?php
    require_once __DIR__ . '/../../Helpers/functions.php';
    echo csrf_meta();
    ?>
    
    <!-- CSS Bundle Consolidado e Minificado - 26 arquivos em 1 (redução de 41.36%) -->
    <link rel="stylesheet" href="<?= $asset('css/bundle.min.css') ?>?v=<?= filemtime(PUBLIC_PATH . '/assets/css/bundle.min.css') ?>">
    
    <!-- Mobile Center Override - Força centralização em mobile -->
    <link rel="stylesheet" href="<?= $asset('css/mobile-center-override.css') ?>?v=<?= filemtime(PUBLIC_PATH . '/assets/css/mobile-center-override.css') ?>">
    
    <!-- Hero Mobile Final Fix - Força imagens de fundo -->
    <link rel="stylesheet" href="<?= $asset('css/hero-mobile-final-fix.css') ?>?v=<?= filemtime(PUBLIC_PATH . '/assets/css/hero-mobile-final-fix.css') ?>">
    
    <!-- Cores Dinâmicas (Geradas pelo Admin) -->
    <link rel="stylesheet" href="/dynamic-colors.php">
    
    <!-- Google Fonts - Inter (UI) + Lora (Display) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Lora:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <?php if (!empty($config['analytics']['ga4_id'])): ?>
    <!-- Google Analytics GA4 -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?= $config['analytics']['ga4_id'] ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '<?= $config['analytics']['ga4_id'] ?>');
    </script>
    <?php endif; ?>
    
    <!-- Schema.org - School -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "School",
        "name": "<?= $e($schoolSettings['school_name'] ?? 'Escola Privada Bons Sonhos') ?>",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "<?= $e($schoolSettings['school_address'] ?? 'Av. Mouzinho de Alburquerque, Bairro de Chaimite') ?>",
            "addressLocality": "<?= $e($schoolSettings['school_city'] ?? 'Maputo') ?>",
            "addressCountry": "MZ"
        },
        "telephone": "<?= $e($schoolSettings['school_phone'] ?? '+258 87 912 8683') ?>",
        "email": "<?= $e($schoolSettings['school_email'] ?? 'egaslemos@gmail.com') ?>",
        "url": "<?= $url() ?>"
    }
    </script>
</head>
<body class="<?= $bodyClass ?? '' ?>">
    
    <!-- Header / Navegação -->
    <header class="site-header" id="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="<?= $url('/') ?>">
                        <?php if (!empty($schoolSettings['school_logo'])): ?>
                        <img src="<?= $asset($schoolSettings['school_logo']) ?>" alt="<?= $e($schoolSettings['school_name'] ?? 'Escola Privada Bons Sonhos') ?>">
                        <?php else: ?>
                        <img src="<?= $asset('images/logo.png') ?>" alt="<?= $e($schoolSettings['school_name'] ?? 'Escola Privada Bons Sonhos') ?>">
                        <?php endif; ?>
                        <div class="logo-text-wrapper">
                            <span class="logo-text-full"><?= $e($schoolSettings['school_name'] ?? 'Escola Privada Bons Sonhos') ?></span>
                            <span class="logo-text-short">EPBS</span>
                        </div>
                    </a>
                </div>
                
                <nav class="main-nav" id="mainNav">
                    <ul>
                        <!-- Início -->
                        <li><a href="<?= $url('/') ?>" class="nav-link">Início</a></li>
                        
                        <!-- Institucional (Dropdown) -->
                        <li class="nav-item-dropdown">
                            <a href="#" class="nav-link nav-dropdown-trigger">
                                Institucional
                                <svg class="dropdown-arrow" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M3 5l3 3 3-3"/>
                                </svg>
                            </a>
                            <ul class="nav-dropdown">
                                <li><a href="<?= $url('/sobre') ?>">Sobre</a></li>
                                <li><a href="<?= $url('/#niveis-ensino') ?>">Níveis de Ensino</a></li>
                            </ul>
                        </li>
                        
                        <!-- Académico (Dropdown) -->
                        <li class="nav-item-dropdown">
                            <a href="#" class="nav-link nav-dropdown-trigger">
                                Académico
                                <svg class="dropdown-arrow" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M3 5l3 3 3-3"/>
                                </svg>
                            </a>
                            <ul class="nav-dropdown">
                                <li><a href="<?= $url('/avisos') ?>">Avisos</a></li>
                                <li><a href="<?= $url('/calendario') ?>">Calendário</a></li>
                                <li><a href="<?= $url('/quadro-honra') ?>">Quadro de Honra</a></li>
                            </ul>
                        </li>
                        
                        <!-- Comunidade (Dropdown) -->
                        <li class="nav-item-dropdown">
                            <a href="#" class="nav-link nav-dropdown-trigger">
                                Comunidade
                                <svg class="dropdown-arrow" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M3 5l3 3 3-3"/>
                                </svg>
                            </a>
                            <ul class="nav-dropdown">
                                <li><a href="<?= $url('/docentes') ?>">Docentes</a></li>
                                <li><a href="<?= $url('/contactos') ?>">Contactos</a></li>
                            </ul>
                        </li>
                    </ul>
                </nav>
                
                <div class="header-actions">
                    <!-- Notifications -->
                    <button class="header-icon-btn" id="notificationsBtn" title="Notificações">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                        </svg>
                        <span class="badge-count" id="notifCount">0</span>
                    </button>
                    
                    <!-- Admin Access (hidden icon) -->
                    <a href="<?= $url('/admin/login') ?>" class="header-icon-btn" style="opacity: 0.4;" title="Acesso Administrativo">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </a>
                    
                    <button id="themeToggle" class="theme-toggle" aria-label="Alternar tema">
                        <span class="sun-icon">☀️</span>
                        <span class="moon-icon">🌙</span>
                    </button>
                    <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Menu">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </div>
    </header>
    
    <!-- Conteúdo Principal -->
    <main class="site-main">
        <?php 
        $successMsg = $flash('success');
        if ($successMsg): 
        ?>
        <div class="alert alert-success flash-message" role="alert" style="background: #ECFDF5 !important; color: #065F46 !important; display: block !important; padding: 1rem !important; font-weight: 600 !important; border-left: 4px solid #10b981 !important; margin: 1rem 0 !important;">
            ✓ <?= htmlspecialchars($successMsg, ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php 
            $flash('success', true); // Limpa agora
        endif; 
        ?>
        
        <?php 
        $errorMsg = $flash('error');
        if ($errorMsg): 
        ?>
        <div class="alert alert-error flash-message" role="alert" style="background: #FEF2F2 !important; color: #B91C1C !important; display: block !important; padding: 1rem !important; font-weight: 600 !important; border-left: 4px solid #ef4444 !important; margin: 1rem 0 !important;">
            ✕ <?= htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php 
            $flash('error', true); // Limpa agora
        endif; 
        ?>
        
        <?= $content ?? '' ?>
    </main>
    
    <!-- CTAs Fixos -->
    <div class="fixed-ctas">
        <a href="<?= $url('/admissoes') ?>" class="cta-btn cta-primary" title="Inscreva-se">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
            <span>Inscreva-se</span>
        </a>
        <a href="<?= whatsappUrl($schoolSettings['school_whatsapp'] ?? '+258879128683', $config['whatsapp']['default_message']) ?>" 
           target="_blank" 
           rel="noopener noreferrer" 
           class="cta-btn cta-whatsapp" 
           title="Fale connosco no WhatsApp">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            <span>WhatsApp</span>
        </a>
    </div>
    
    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h3>Escola Privada Bons Sonhos</h3>
                    <p><?= $e($schoolSettings['school_address'] ?? 'Av. Mouzinho de Alburquerque, Bairro de Chaimite') ?></p>
                    <p><?= $e($schoolSettings['school_city'] ?? 'Maputo') ?>, <?= $e($schoolSettings['school_country'] ?? 'Moçambique') ?></p>
                    <p class="mt-2">
                        <strong>Tel:</strong> <?= $e($schoolSettings['school_phone'] ?? '+258 87 912 8683') ?><br>
                        <strong>Email:</strong> <?= $e($schoolSettings['school_email'] ?? 'egaslemos@gmail.com') ?>
                    </p>
                </div>
                
                <div class="footer-col">
                    <h4>Links Rápidos</h4>
                    <ul class="footer-links">
                        <li><a href="<?= $url('/sobre') ?>">Sobre Nós</a></li>
                        <li><a href="<?= $url('/#niveis-ensino') ?>">Níveis de Ensino</a></li>
                        <li><a href="<?= $url('/admissoes') ?>">Admissões</a></li>
                        <li><a href="<?= $url('/docentes') ?>">Corpo Docente</a></li>
                        <li><a href="<?= $url('/contactos') ?>">Contactos</a></li>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h4>Horário</h4>
                    <p><?= nl2br($e($schoolSettings['office_hours'] ?? 'Segunda a Sexta: 07h00 - 17h00')) ?></p>
                    
                    <?php if (!empty($schoolSettings['facebook_url']) || !empty($schoolSettings['instagram_url'])): ?>
                    <div class="social-links mt-3">
                        <?php if (!empty($schoolSettings['facebook_url'])): ?>
                        <a href="<?= $e($schoolSettings['facebook_url']) ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <?php endif; ?>
                        
                        <?php if (!empty($schoolSettings['instagram_url'])): ?>
                        <a href="<?= $e($schoolSettings['instagram_url']) ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> <?= $e($schoolSettings['school_name'] ?? 'Escola Privada Bons Sonhos') ?>. Todos os direitos reservados.</p>
                <p class="text-sm">
                    Desenvolvido com dedicação para a educação moçambicana. 
                    <a href="<?= $url('/admin/login') ?>" style="color: var(--gray-400); text-decoration: none; margin-left: 1rem; opacity: 0.6; transition: opacity 0.2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.6'">
                        <svg width="14" height="14" style="vertical-align: middle; margin-right: 0.25rem;" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        Admin
                    </a>
                </p>
            </div>
        </div>
    </footer>
    
    <!-- Notifications Dropdown -->
    <div id="notificationsDropdown" class="notifications-dropdown" style="display: none;">
        <div class="notifications-header">
            <h3>Notificações</h3>
            <button onclick="closeNotifications()" class="close-btn">×</button>
        </div>
        <div class="notifications-body" id="notificationsBody">
            <div class="loading">Carregando...</div>
        </div>
        <div class="notifications-footer">
            <a href="<?= $url('/avisos') ?>">Ver todos os avisos</a>
        </div>
    </div>
    
    <!-- JavaScript -->
    <script src="<?= $asset('js/slider.js') ?>"></script>
    <script src="<?= $asset('js/hero-mobile-background.js') ?>"></script>
    <script src="<?= $asset('js/header-dropdown.js') ?>"></script>
    <script src="<?= $asset('js/main.js') ?>"></script>
    
    <!-- Lucide Icons CDN - jsDelivr (mais confiável) -->
    <script src="https://cdn.jsdelivr.net/npm/lucide@latest/dist/umd/lucide.min.js"></script>
    
    <!-- Mobile Menu Fixed - Correção de bugs -->
    <script src="<?= $asset('js/mobile-menu-fixed.js') ?>"></script>
    
    <!-- Lucide Icons com Fallback SVG (SEMPRE FUNCIONA) -->
    <script src="<?= $asset('js/lucide-fallback.js') ?>"></script>
    
    <!-- Density Toggle - Alternar modo compacto/confortável -->
    <script src="<?= $asset('js/density-toggle.js') ?>"></script>
    
    <!-- CSRF Protection for AJAX -->
    <script>
    // Adicionar token CSRF automaticamente em todas as requisições AJAX
    (function() {
        const token = document.querySelector('meta[name="csrf-token"]')?.content;
        
        if (token) {
            // Interceptar fetch()
            const originalFetch = window.fetch;
            window.fetch = function(...args) {
                let [resource, config] = args;
                
                // Adicionar header apenas em POST, PUT, DELETE, PATCH
                if (config && ['POST', 'PUT', 'DELETE', 'PATCH'].includes(config.method?.toUpperCase())) {
                    config.headers = config.headers || {};
                    config.headers['X-CSRF-TOKEN'] = token;
                }
                
                return originalFetch.apply(this, args);
            };
            
            // Interceptar XMLHttpRequest
            const originalOpen = XMLHttpRequest.prototype.open;
            const originalSend = XMLHttpRequest.prototype.send;
            
            XMLHttpRequest.prototype.open = function(method, url) {
                this._method = method;
                return originalOpen.apply(this, arguments);
            };
            
            XMLHttpRequest.prototype.send = function(data) {
                if (['POST', 'PUT', 'DELETE', 'PATCH'].includes(this._method?.toUpperCase())) {
                    this.setRequestHeader('X-CSRF-TOKEN', token);
                }
                return originalSend.apply(this, arguments);
            };
        }
    })();
    </script>
    
    <script>
    // Carregar notificações não lidas
    fetch('<?= $url('/api/notifications/unread-count') ?>')
        .then(res => res.json())
        .then(data => {
            const badge = document.getElementById('notifCount');
            if (data.count > 0) {
                badge.textContent = data.count;
                badge.style.display = 'flex';
            } else {
                badge.style.display = 'none';
            }
        })
        .catch(err => console.error('Erro ao carregar notificações:', err));
    
    // Toggle notificações
    document.getElementById('notificationsBtn')?.addEventListener('click', function() {
        const dropdown = document.getElementById('notificationsDropdown');
        const isVisible = dropdown.style.display === 'block';
        
        if (isVisible) {
            dropdown.style.display = 'none';
        } else {
            dropdown.style.display = 'block';
            loadNotifications();
        }
    });
    
    function loadNotifications() {
        const body = document.getElementById('notificationsBody');
        body.innerHTML = '<div class="loading">Carregando...</div>';
        
        fetch('<?= $url('/api/notifications') ?>')
            .then(res => res.json())
            .then(data => {
                if (data.notifications && data.notifications.length > 0) {
                    body.innerHTML = data.notifications.map(notif => `
                        <div class="notification-item ${notif.read ? 'read' : 'unread'}">
                            <div class="notification-icon ${notif.type}">
                                ${notif.type === 'notice' ? '📢' : '📅'}
                            </div>
                            <div class="notification-content">
                                <h4>${notif.title}</h4>
                                <p>${notif.message}</p>
                                <span class="notification-date">${formatDate(notif.date)}</span>
                            </div>
                        </div>
                    `).join('');
                } else {
                    body.innerHTML = '<div class="empty-notifications">Nenhuma notificação</div>';
                }
            })
            .catch(err => {
                body.innerHTML = '<div class="error-notifications">Erro ao carregar notificações</div>';
                console.error('Erro:', err);
            });
    }
    
    function closeNotifications() {
        document.getElementById('notificationsDropdown').style.display = 'none';
    }
    
    function formatDate(dateStr) {
        const date = new Date(dateStr);
        const now = new Date();
        const diff = now - date;
        const days = Math.floor(diff / (1000 * 60 * 60 * 24));
        
        if (days === 0) return 'Hoje';
        if (days === 1) return 'Ontem';
        if (days < 7) return `Há ${days} dias`;
        
        return date.toLocaleDateString('pt-PT');
    }
    
    // Fechar dropdown ao clicar fora
    document.addEventListener('click', function(e) {
        const dropdown = document.getElementById('notificationsDropdown');
        const btn = document.getElementById('notificationsBtn');
        
        if (dropdown && btn && !dropdown.contains(e.target) && !btn.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });
    </script>
    
    <style>
    .header-icon-btn {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        background: none;
        border: none;
        cursor: pointer;
        color: var(--gray-700, #374151);
        text-decoration: none;
        transition: color 0.2s;
    }
    
    .header-icon-btn:hover {
        color: var(--primary-color, #2563eb);
    }
    
    .badge-count {
        position: absolute;
        top: 0;
        right: 0;
        background: var(--red-500, #ef4444);
        color: white;
        font-size: 0.75rem;
        font-weight: 600;
        min-width: 18px;
        height: 18px;
        border-radius: 9px;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 0 5px;
    }
    
    .notifications-dropdown {
        position: fixed;
        top: 70px;
        right: 20px;
        width: 380px;
        max-height: 500px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.15);
        z-index: 1000;
        overflow: hidden;
    }
    
    .notifications-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid var(--gray-200, #e5e7eb);
    }
    
    .notifications-header h3 {
        font-size: 1.125rem;
        margin: 0;
    }
    
    .close-btn {
        background: none;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
        color: var(--gray-400, #9ca3af);
        padding: 0;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .notifications-body {
        max-height: 400px;
        overflow-y: auto;
    }
    
    .notification-item {
        display: flex;
        gap: 1rem;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid var(--gray-100, #f3f4f6);
        cursor: pointer;
        transition: background 0.2s;
    }
    
    .notification-item:hover {
        background: var(--gray-50, #f9fafb);
    }
    
    .notification-item.unread {
        background: var(--blue-50, #eff6ff);
    }
    
    .notification-icon {
        font-size: 1.5rem;
        flex-shrink: 0;
    }
    
    .notification-content h4 {
        font-size: 0.875rem;
        font-weight: 600;
        margin: 0 0 0.25rem 0;
        color: var(--gray-900, #111827);
    }
    
    .notification-content p {
        font-size: 0.8125rem;
        color: var(--gray-600, #4b5563);
        margin: 0 0 0.5rem 0;
    }
    
    .notification-date {
        font-size: 0.75rem;
        color: var(--gray-500, #6b7280);
    }
    
    .notifications-footer {
        padding: 0.75rem 1.5rem;
        border-top: 1px solid var(--gray-200, #e5e7eb);
        text-align: center;
    }
    
    .notifications-footer a {
        color: var(--primary-color, #2563eb);
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 500;
    }
    
    .loading, .empty-notifications, .error-notifications {
        padding: 2rem;
        text-align: center;
        color: var(--gray-500, #6b7280);
    }
    
    @media (max-width: 768px) {
        .notifications-dropdown {
            width: calc(100vw - 40px);
            right: 20px;
        }
    }
    </style>
    
    <!-- PWA - Service Worker Registration -->
    <script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/epbonssonhos/public/sw.js', {
                scope: '/epbonssonhos/'
            })
            .then(registration => {
                console.log('✅ Service Worker registrado:', registration.scope);
                
                // Verificar atualizações
                registration.addEventListener('updatefound', () => {
                    const newWorker = registration.installing;
                    newWorker.addEventListener('statechange', () => {
                        if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
                            // Nova versão disponível
                            if (confirm('Nova versão disponível! Atualizar agora?')) {
                                newWorker.postMessage({ type: 'SKIP_WAITING' });
                                window.location.reload();
                            }
                        }
                    });
                });
            })
            .catch(err => {
                console.error('❌ Erro ao registrar Service Worker:', err);
            });
            
            // Detectar quando o SW estiver controlando a página
            navigator.serviceWorker.addEventListener('controllerchange', () => {
                window.location.reload();
            });
        });
        
        // Prompt de instalação PWA
        let deferredPrompt;
        
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;
            
            // Mostrar botão de instalação personalizado (opcional)
            showInstallPromotion();
        });
        
        function showInstallPromotion() {
            // Criar banner de instalação
            const installBanner = document.createElement('div');
            installBanner.id = 'pwa-install-banner';
            installBanner.innerHTML = `
                <div style="position: fixed; bottom: 20px; left: 20px; right: 20px; max-width: 400px; margin: 0 auto; background: #5B68F4; color: white; padding: 1.25rem 1.5rem; border-radius: 12px; box-shadow: 0 8px 24px rgba(91, 104, 244, 0.35), 0 2px 8px rgba(0,0,0,0.1); z-index: 9999; display: flex; align-items: center; gap: 1rem; animation: slideUp 0.3s ease; border: 2px solid rgba(255, 255, 255, 0.2);">
                    <div style="flex: 1;">
                        <strong style="display: block; margin-bottom: 0.375rem; font-size: 1rem; font-weight: 700; color: white; text-shadow: 0 1px 2px rgba(0,0,0,0.1);">Instalar Aplicação</strong>
                        <small style="opacity: 1; color: rgba(255, 255, 255, 0.95); font-size: 0.875rem; font-weight: 500;">Acesso rápido sem navegador</small>
                    </div>
                    <button onclick="installPWA()" style="background: white; color: #5B68F4; border: none; padding: 0.625rem 1.25rem; border-radius: 8px; font-weight: 700; font-size: 0.9375rem; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.15); transition: all 0.2s ease; white-space: nowrap;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.2)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.15)'">
                        Instalar
                    </button>
                    <button onclick="dismissInstall()" style="background: rgba(255, 255, 255, 0.15); color: white; border: 2px solid rgba(255, 255, 255, 0.4); padding: 0.5rem; border-radius: 8px; cursor: pointer; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; font-weight: 700; transition: all 0.2s ease;" onmouseover="this.style.background='rgba(255, 255, 255, 0.25)'" onmouseout="this.style.background='rgba(255, 255, 255, 0.15)'">
                        ✕
                    </button>
                </div>
            `;
            
            const style = document.createElement('style');
            style.textContent = `
                @keyframes slideUp {
                    from { transform: translateY(100px); opacity: 0; }
                    to { transform: translateY(0); opacity: 1; }
                }
            `;
            document.head.appendChild(style);
            document.body.appendChild(installBanner);
            
            // Salvar que o banner foi mostrado
            sessionStorage.setItem('pwaPromptShown', 'true');
        }
        
        window.installPWA = async function() {
            if (deferredPrompt) {
                deferredPrompt.prompt();
                const { outcome } = await deferredPrompt.userChoice;
                console.log('Escolha do usuário:', outcome);
                deferredPrompt = null;
                dismissInstall();
            }
        };
        
        window.dismissInstall = function() {
            const banner = document.getElementById('pwa-install-banner');
            if (banner) {
                banner.style.animation = 'slideUp 0.3s ease reverse';
                setTimeout(() => banner.remove(), 300);
            }
        };
        
        // Detectar quando o app foi instalado
        window.addEventListener('appinstalled', () => {
            console.log('✅ PWA instalado com sucesso!');
            dismissInstall();
        });
    }
    </script>
    
    <!-- Botão Back to Top -->
    <button id="backToTop" class="back-to-top" aria-label="Voltar ao topo" title="Voltar ao topo">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="18 15 12 9 6 15"></polyline>
        </svg>
    </button>
    
    <!-- Script Back to Top -->
    <script>
    (function() {
        const backToTopBtn = document.getElementById('backToTop');
        const fixedCtas = document.querySelector('.fixed-ctas');
        let isScrolling;
        
        // Mostrar/ocultar botão baseado no scroll
        function toggleBackToTop() {
            const scrolled = window.pageYOffset || document.documentElement.scrollTop;
            const windowHeight = window.innerHeight;
            
            if (scrolled > windowHeight * 0.5) { // Aparece após 50% da altura da janela
                backToTopBtn.classList.add('show');
                
                // Adicionar classe se houver CTAs flutuantes
                if (fixedCtas) {
                    backToTopBtn.classList.add('with-cta-buttons');
                }
            } else {
                backToTopBtn.classList.remove('show');
            }
        }
        
        // Scroll suave para o topo
        function scrollToTop(e) {
            e.preventDefault();
            
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
            
            // Feedback tátil (se disponível)
            if ('vibrate' in navigator) {
                navigator.vibrate(50);
            }
        }
        
        // Event listeners
        window.addEventListener('scroll', function() {
            // Debounce scroll event
            clearTimeout(isScrolling);
            isScrolling = setTimeout(toggleBackToTop, 10);
        }, { passive: true });
        
        backToTopBtn.addEventListener('click', scrollToTop);
        
        // Suporte para teclado
        backToTopBtn.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                scrollToTop(e);
            }
        });
        
        // Verificar posição inicial
        toggleBackToTop();
    })();
    
    // Smooth scroll para links com anchor (#)
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href === '#') return; // Ignora # vazio
            
            e.preventDefault();
            const targetId = href.substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
                
                // Atualizar URL sem scroll
                history.pushState(null, null, href);
            }
        });
    });
    
    // Scroll automático se URL tiver hash ao carregar
    window.addEventListener('load', function() {
        if (window.location.hash) {
            setTimeout(() => {
                const targetElement = document.querySelector(window.location.hash);
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }, 100);
        }
    });
    </script>
    
    <!-- Hero Background Fix - Garante que imagens permaneçam visíveis -->
    <script src="<?= $asset('js/hero-background-fix.js') ?>?v=<?= filemtime(PUBLIC_PATH . '/assets/js/hero-background-fix.js') ?>"></script>
</body>
</html>
