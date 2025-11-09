<div class="page-header">
    <h1 class="page-title">📝 Detalhes do Pedido de Admissão</h1>
    <a href="<?= $url('/admin/admissoes') ?>" class="btn btn-outline">Voltar</a>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
    <!-- Informações Principais -->
    <div>
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">👨‍🎓 Dados do Aluno</h2>
            </div>
            <div class="card-body">
                <table style="width: 100%;">
                    <tr>
                        <td style="padding: 0.75rem 0; border-bottom: 1px solid var(--gray-100);"><strong>Nome Completo:</strong></td>
                        <td style="padding: 0.75rem 0; border-bottom: 1px solid var(--gray-100);"><?= $e($admission['student_name']) ?></td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem 0; border-bottom: 1px solid var(--gray-100);"><strong>Data de Nascimento:</strong></td>
                        <td style="padding: 0.75rem 0; border-bottom: 1px solid var(--gray-100);"><?= $formatDate($admission['student_birthdate']) ?></td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem 0; border-bottom: 1px solid var(--gray-100);"><strong>Nível de Interesse:</strong></td>
                        <td style="padding: 0.75rem 0; border-bottom: 1px solid var(--gray-100);">
                            <span class="badge badge-info"><?= $e($admission['level_interested']) ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem 0;"><strong>Classe:</strong></td>
                        <td style="padding: 0.75rem 0;"><?= $e($admission['class_interested'] ?? 'Não especificada') ?></td>
                    </tr>
                </table>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">👨‍👩‍👦 Dados do Encarregado</h2>
            </div>
            <div class="card-body">
                <table style="width: 100%;">
                    <tr>
                        <td style="padding: 0.75rem 0; border-bottom: 1px solid var(--gray-100);"><strong>Nome:</strong></td>
                        <td style="padding: 0.75rem 0; border-bottom: 1px solid var(--gray-100);"><?= $e($admission['parent_name']) ?></td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem 0; border-bottom: 1px solid var(--gray-100);"><strong>Email:</strong></td>
                        <td style="padding: 0.75rem 0; border-bottom: 1px solid var(--gray-100);">
                            <a href="mailto:<?= $e($admission['parent_email']) ?>"><?= $e($admission['parent_email']) ?></a>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem 0; border-bottom: 1px solid var(--gray-100);"><strong>Telefone:</strong></td>
                        <td style="padding: 0.75rem 0; border-bottom: 1px solid var(--gray-100);">
                            <a href="tel:<?= $e($admission['parent_phone']) ?>"><?= $e($admission['parent_phone']) ?></a>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem 0;"><strong>Relação:</strong></td>
                        <td style="padding: 0.75rem 0;"><?= $e($admission['parent_relation'] ?? 'Não especificada') ?></td>
                    </tr>
                </table>
            </div>
        </div>
        
        <?php if ($admission['message']): ?>
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">💬 Mensagem</h2>
            </div>
            <div class="card-body">
                <p style="white-space: pre-wrap;"><?= $e($admission['message']) ?></p>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Sidebar de Ações -->
    <div>
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">⚙️ Ações</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= $url("/admin/admissoes/{$admission['id']}/status") ?>">
                    <?= $csrf() ?>
                    
                    <div class="form-group">
                        <label class="form-label">Status Atual</label>
                        <span class="badge badge-<?= $admission['status'] === 'pending' ? 'warning' : ($admission['status'] === 'contacted' ? 'info' : ($admission['status'] === 'enrolled' ? 'success' : 'error')) ?>">
                            <?= $admission['status'] === 'pending' ? 'Pendente' : ($admission['status'] === 'contacted' ? 'Contactado' : ($admission['status'] === 'enrolled' ? 'Matriculado' : 'Rejeitado')) ?>
                        </span>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Atualizar Status</label>
                        <select name="status" class="form-control">
                            <option value="pending" <?= $admission['status'] === 'pending' ? 'selected' : '' ?>>Pendente</option>
                            <option value="contacted" <?= $admission['status'] === 'contacted' ? 'selected' : '' ?>>Contactado</option>
                            <option value="enrolled" <?= $admission['status'] === 'enrolled' ? 'selected' : '' ?>>Matriculado</option>
                            <option value="rejected" <?= $admission['status'] === 'rejected' ? 'selected' : '' ?>>Rejeitado</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Observações Internas</label>
                        <textarea name="notes" class="form-control" rows="4"><?= $e($admission['notes']) ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Salvar</button>
                </form>
                
                <hr style="margin: 1.5rem 0;">
                
                <a href="mailto:<?= $e($admission['parent_email']) ?>" class="btn btn-outline btn-block" style="margin-bottom: 0.5rem;">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    Enviar Email
                </a>
                
                <a href="tel:<?= $e($admission['parent_phone']) ?>" class="btn btn-outline btn-block">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    Ligar
                </a>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">📊 Informações</h2>
            </div>
            <div class="card-body">
                <p style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.5rem;">
                    <strong>Recebido em:</strong><br>
                    <?= $formatDateTime($admission['created_at']) ?>
                </p>
                
                <?php if ($admission['updated_at'] && $admission['updated_at'] != $admission['created_at']): ?>
                <p style="font-size: 0.875rem; color: var(--gray-600); margin: 0;">
                    <strong>Última atualização:</strong><br>
                    <?= $formatDateTime($admission['updated_at']) ?>
                </p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
