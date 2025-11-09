<!DOCTYPE html>
<html lang="pt-MZ">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Admin | Escola Privada Bons Sonhos</title>
    <link rel="stylesheet" href="<?= $asset('css/admin.css') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <img src="<?= $asset('images/logo.png') ?>" alt="Logo" style="width: 64px; height: 64px; margin: 0 auto 1rem; border-radius: 0.75rem;">
                <h1>🎓 Acesso Administrativo</h1>
                <p>Escola Privada Bons Sonhos</p>
            </div>
            
            <form method="POST" action="<?= $url('/admin/login') ?>" class="auth-form" data-validate>
                <?= $csrf() ?>
                
                <?php if ($flash('error')): ?>
                <div class="alert alert-error">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <?= $e($flash('error')) ?>
                </div>
                <?php endif; ?>
                
                <div class="form-group">
                    <label for="email" class="form-label required">E-mail</label>
                    <input type="email" id="email" name="email" required autofocus class="form-control" placeholder="seu@email.com">
                </div>
                
                <div class="form-group">
                    <label for="password" class="form-label required">Senha</label>
                    <input type="password" id="password" name="password" required class="form-control" placeholder="••••••••">
                </div>
                
                <button type="submit" class="btn btn-primary btn-block btn-lg">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                    Entrar no Painel
                </button>
            </form>
            
            <div class="auth-footer">
                <a href="<?= $url('/') ?>">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                    Voltar ao site
                </a>
            </div>
        </div>
    </div>
</body>
</html>
