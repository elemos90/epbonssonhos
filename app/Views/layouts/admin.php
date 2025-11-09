<?php
// Layout do painel administrativo
require_once ROOT_PATH . '/app/Helpers/functions.php';

// Verificar autenticação
if (!isset($_SESSION['user_id'])) {
    header('Location: /admin/login');
    exit;
}

$userName = $_SESSION['user_name'] ?? 'Utilizador';
$userRole = $_SESSION['user_role'] ?? 'author';

// Obter configurações da escola
$settingModel = new \App\Models\Setting();
$schoolSettings = $settingModel->getAll();
?>
<!-- LAYOUT ADMIN CARREGADO -->
<!DOCTYPE html>
<html lang="pt-MZ">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $e($pageTitle ?? 'Dashboard') ?> - Admin | Escola Privada Bons Sonhos</title>
    
    <!-- Anti-cache durante desenvolvimento -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= $asset('images/favicon.png') ?>">
    
    <!-- CSS Admin -->
    <link rel="stylesheet" href="<?= $asset('css/admin.css') ?>?v=<?= time() ?>">
    <link rel="stylesheet" href="<?= $asset('css/hero-admin.css') ?>?v=<?= time() ?>">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="admin-body">
    
    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-header">
            <?php if (!empty($schoolSettings['school_logo'])): ?>
            <img src="<?= $asset($schoolSettings['school_logo']) ?>" alt="Logo" class="sidebar-logo">
            <?php else: ?>
            <img src="<?= $asset('images/logo.png') ?>" alt="Logo" class="sidebar-logo">
            <?php endif; ?>
            <h2>Admin Panel</h2>
        </div>
        
        <nav class="sidebar-nav">
            <a href="<?= $url('/admin/dashboard') ?>" class="nav-item <?= $currentRoute === '/admin/dashboard' ? 'active' : '' ?>">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                <span>Dashboard</span>
            </a>
            
            <a href="<?= $url('/admin/avisos') ?>" class="nav-item">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                <span>Avisos</span>
            </a>
            
            <a href="<?= $url('/admin/eventos') ?>" class="nav-item">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                <span>Eventos</span>
            </a>
            
            <a href="<?= $url('/admin/quadro-honra') ?>" class="nav-item">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                <span>Quadro de Honra</span>
            </a>
            
            <a href="<?= $url('/admin/docentes') ?>" class="nav-item">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                <span>Docentes</span>
            </a>
            
            <a href="<?= $url('/admin/hero-slider') ?>" class="nav-item">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
                <span>Hero Slider</span>
            </a>
            
            <?php if (in_array($userRole, ['direcao'])): ?>
            <a href="<?= $url('/admin/utilizadores') ?>" class="nav-item">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                <span>Utilizadores</span>
            </a>
            
            <a href="<?= $url('/admin/configuracoes') ?>" class="nav-item">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M12 1v6m0 6v6M5.64 5.64l4.24 4.24m4.24 4.24l4.24 4.24M1 12h6m6 0h6M5.64 18.36l4.24-4.24m4.24-4.24l4.24-4.24"/></svg>
                <span>Configurações</span>
            </a>
            
            <a href="<?= $url('/admin/logs') ?>" class="nav-item">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                <span>Logs de Auditoria</span>
            </a>
            <?php endif; ?>
        </nav>
        
        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar"><?= strtoupper(substr($userName, 0, 2)) ?></div>
                <div class="user-details">
                    <div class="user-name"><?= $e($userName) ?></div>
                    <div class="user-role"><?= $e(ucfirst($userRole)) ?></div>
                </div>
            </div>
        </div>
    </aside>
    
    <!-- Main Content -->
    <div class="admin-main">
        <!-- Top Bar -->
        <header class="admin-topbar">
            <button class="sidebar-toggle" id="sidebarToggle">
                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
            
            <div class="topbar-actions">
                <a href="<?= $url('/') ?>" class="btn-icon" title="Ver site" target="_blank">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                </a>
                
                <a href="<?= $url('/admin/alterar-senha') ?>" class="btn-icon" title="Alterar senha">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </a>
                
                <a href="<?= $url('/admin/logout') ?>" class="btn-icon" title="Sair">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                </a>
            </div>
        </header>
        
        <!-- Page Content -->
        <main class="admin-content">
            <?php 
            $successMsg = $flash('success');
            if ($successMsg): 
            ?>
            <div class="alert alert-success flash-message" style="background: #D1FAE5 !important; color: #065F46 !important; display: flex !important; align-items: center !important; padding: 1rem !important; gap: 0.75rem !important; font-weight: 600 !important; border-left: 4px solid #10b981 !important;">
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
            <div class="alert alert-error flash-message" style="background: #FEF2F2 !important; color: #B91C1C !important; display: flex !important; align-items: center !important; padding: 1rem !important; gap: 0.75rem !important; font-weight: 600 !important; border-left: 4px solid #ef4444 !important;">
                ✕ <?= htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8') ?>
            </div>
            <?php 
                $flash('error', true); // Limpa agora
            endif; 
            ?>
            
            <?= $content ?? '' ?>
        </main>
    </div>
    
    <!-- JavaScript -->
    <script src="<?= $asset('js/admin.js') ?>"></script>
</body>
</html>
