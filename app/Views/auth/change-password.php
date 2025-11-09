<!DOCTYPE html>
<html lang="pt-MZ">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Senha - Admin | Escola Privada Bons Sonhos</title>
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
                <h1>🔒 Alterar Senha</h1>
                <p>Escola Privada Bons Sonhos</p>
            </div>
            
            <?php if ($forceChange ?? false): ?>
            <div class="alert alert-warning" style="margin-bottom: 1.5rem;">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                Por segurança, é necessário alterar a senha padrão no primeiro acesso.
            </div>
            <?php endif; ?>
            
            <form method="POST" action="<?= $url('/admin/alterar-senha') ?>" class="auth-form" data-validate>
                <?= $csrf() ?>
                
                <?php if ($flash('error')): ?>
                <div class="alert alert-error">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <?= $e($flash('error')) ?>
                </div>
                <?php endif; ?>
                
                <?php if ($flash('success')): ?>
                <div class="alert alert-success">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                    <?= $e($flash('success')) ?>
                </div>
                <?php endif; ?>
                
                <div class="form-group">
                    <label for="current_password" class="form-label required">Senha Atual</label>
                    <input 
                        type="password" 
                        id="current_password" 
                        name="current_password" 
                        required 
                        autofocus 
                        class="form-control <?= isset($errors['current_password']) ? 'is-invalid' : '' ?>" 
                        placeholder="Digite sua senha atual"
                    >
                    <?php if (isset($errors['current_password'])): ?>
                        <div class="invalid-feedback">
                            <?= $e($errors['current_password'][0]) ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="new_password" class="form-label required">Nova Senha</label>
                    <input 
                        type="password" 
                        id="new_password" 
                        name="new_password" 
                        required 
                        minlength="8"
                        class="form-control <?= isset($errors['new_password']) ? 'is-invalid' : '' ?>" 
                        placeholder="Mínimo 8 caracteres"
                    >
                    <?php if (isset($errors['new_password'])): ?>
                        <div class="invalid-feedback">
                            <?= $e($errors['new_password'][0]) ?>
                        </div>
                    <?php endif; ?>
                    <small class="form-text">A senha deve ter no mínimo 8 caracteres</small>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password" class="form-label required">Confirmar Nova Senha</label>
                    <input 
                        type="password" 
                        id="confirm_password" 
                        name="confirm_password" 
                        required 
                        minlength="8"
                        class="form-control <?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>" 
                        placeholder="Digite a nova senha novamente"
                    >
                    <?php if (isset($errors['confirm_password'])): ?>
                        <div class="invalid-feedback">
                            <?= $e($errors['confirm_password'][0]) ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block btn-lg">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Alterar Senha
                </button>
            </form>
            
            <?php if (!($forceChange ?? false)): ?>
            <div class="auth-footer">
                <a href="<?= $url('/admin/dashboard') ?>">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                    Voltar ao painel
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        // Validação de confirmação de senha
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const newPassword = document.getElementById('new_password');
            const confirmPassword = document.getElementById('confirm_password');
            
            form.addEventListener('submit', function(e) {
                if (newPassword.value !== confirmPassword.value) {
                    e.preventDefault();
                    confirmPassword.setCustomValidity('As senhas não coincidem');
                    confirmPassword.reportValidity();
                } else {
                    confirmPassword.setCustomValidity('');
                }
            });
            
            confirmPassword.addEventListener('input', function() {
                if (newPassword.value === confirmPassword.value) {
                    confirmPassword.setCustomValidity('');
                }
            });
        });
    </script>
</body>
</html>
