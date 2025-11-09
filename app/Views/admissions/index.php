<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1 class="page-title">Admissões e Matrículas</h1>
        <p class="page-subtitle">Inscreva o seu filho na nossa escola</p>
    </div>
</section>

<!-- Admission Process -->
<section class="section">
    <div class="container">
        <div class="content-centered">
            <h2>Como se inscrever</h2>
            <p class="text-muted mb-4">O processo de admissão é simples e rápido. Siga os passos abaixo:</p>
            
            <div class="steps-grid">
                <div class="step-item">
                    <div class="step-number">1</div>
                    <h3>Preencha o Formulário</h3>
                    <p>Complete o formulário de inscrição online com os dados do educando e encarregado.</p>
                </div>
                
                <div class="step-item">
                    <div class="step-number">2</div>
                    <h3>Aguarde o Contacto</h3>
                    <p>Nossa equipa entrará em contacto em até 48h para agendar uma visita e entrevista.</p>
                </div>
                
                <div class="step-item">
                    <div class="step-number">3</div>
                    <h3>Documentação</h3>
                    <p>Apresente os documentos necessários e efetue o pagamento da matrícula.</p>
                </div>
                
                <div class="step-item">
                    <div class="step-number">4</div>
                    <h3>Bem-vindo!</h3>
                    <p>O aluno está matriculado e pronto para iniciar as aulas.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Required Documents -->
<section class="section bg-light">
    <div class="container">
        <div class="content-grid">
            <div class="content-col">
                <h2>Documentos Necessários</h2>
                <ul class="checklist">
                    <li>Bilhete de Identidade do Encarregado (cópia)</li>
                    <li>Certidão de Nascimento do Aluno (cópia)</li>
                    <li>Declaração da Escola Anterior (transferência)</li>
                    <li>Boletim de Notas (últimos 2 anos)</li>
                    <li>2 Fotografias tipo passe (do aluno)</li>
                    <li>Comprovativo de Residência</li>
                    <li>Atestado Médico (vacinação atualizada)</li>
                </ul>
            </div>
            
            <div class="content-col">
                <h2>Informações Importantes</h2>
                <div class="info-box">
                    <h3>📅 Período de Inscrições</h3>
                    <p>As inscrições estão abertas durante todo o ano, com início das aulas em fevereiro.</p>
                </div>
                
                <div class="info-box">
                    <h3>💰 Valores</h3>
                    <p>Entre em contacto para obter informações sobre valores de matrícula e mensalidades.</p>
                </div>
                
                <div class="info-box">
                    <h3>🎓 Bolsas de Estudo</h3>
                    <p>Disponibilizamos bolsas parciais mediante análise socioeconómica e mérito académico.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Admission Form -->
<section class="section">
    <div class="container">
        <div class="form-wrapper-large">
            <div class="form-header">
                <h2>Formulário de Pré-Inscrição</h2>
                <p>Preencha os dados abaixo para iniciar o processo de admissão. Entraremos em contacto em breve.</p>
            </div>
            
            <form method="POST" action="<?= $url('/admissoes') ?>" class="admission-form">
                <?= $csrf() ?>
                
                <fieldset>
                    <legend>Dados do Educando</legend>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="student_name">Nome Completo do Educando *</label>
                            <input type="text" id="student_name" name="student_name" value="<?= $old('student_name') ?>" required class="form-control <?= $hasError('student_name') ? 'is-invalid' : '' ?>">
                            <?php if ($hasError('student_name')): ?>
                                <span class="error-message"><?= $error('student_name') ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="student_birthdate">Data de Nascimento *</label>
                            <input type="date" id="student_birthdate" name="student_birthdate" value="<?= $old('student_birthdate') ?>" required class="form-control <?= $hasError('student_birthdate') ? 'is-invalid' : '' ?>">
                            <?php if ($hasError('student_birthdate')): ?>
                                <span class="error-message"><?= $error('student_birthdate') ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="form-group">
                            <label for="student_gender">Género</label>
                            <select id="student_gender" name="student_gender" class="form-control">
                                <option value="">Selecione</option>
                                <option value="M" <?= $old('student_gender') === 'M' ? 'selected' : '' ?>>Masculino</option>
                                <option value="F" <?= $old('student_gender') === 'F' ? 'selected' : '' ?>>Feminino</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="level_interested">Nível de Ensino Pretendido *</label>
                            <select id="level_interested" name="level_interested" required class="form-control <?= $hasError('level_interested') ? 'is-invalid' : '' ?>">
                                <option value="">Selecione</option>
                                <option value="Pre" <?= $old('level_interested') === 'Pre' ? 'selected' : '' ?>>Pré-Escolar</option>
                                <option value="EP1" <?= $old('level_interested') === 'EP1' ? 'selected' : '' ?>>EP1 (1ª-5ª classe)</option>
                                <option value="EP2" <?= $old('level_interested') === 'EP2' ? 'selected' : '' ?>>EP2 (6ª-7ª classe)</option>
                                <option value="ESG1" <?= $old('level_interested') === 'ESG1' ? 'selected' : '' ?>>ESG1 (8ª-10ª classe)</option>
                                <option value="ESG2" <?= $old('level_interested') === 'ESG2' ? 'selected' : '' ?>>ESG2 (11ª-12ª classe)</option>
                            </select>
                            <?php if ($hasError('level_interested')): ?>
                                <span class="error-message"><?= $error('level_interested') ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="form-group">
                            <label for="class_interested">Classe Pretendida</label>
                            <input type="text" id="class_interested" name="class_interested" value="<?= $old('class_interested') ?>" placeholder="Ex: 5ª classe" class="form-control">
                        </div>
                    </div>
                </fieldset>
                
                <fieldset>
                    <legend>Dados do Encarregado de Educação</legend>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="parent_name">Nome Completo do Encarregado *</label>
                            <input type="text" id="parent_name" name="parent_name" value="<?= $old('parent_name') ?>" required class="form-control <?= $hasError('parent_name') ? 'is-invalid' : '' ?>">
                            <?php if ($hasError('parent_name')): ?>
                                <span class="error-message"><?= $error('parent_name') ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="parent_email">Email *</label>
                            <input type="email" id="parent_email" name="parent_email" value="<?= $old('parent_email') ?>" required class="form-control <?= $hasError('parent_email') ? 'is-invalid' : '' ?>">
                            <?php if ($hasError('parent_email')): ?>
                                <span class="error-message"><?= $error('parent_email') ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="form-group">
                            <label for="parent_phone">Telefone/Celular *</label>
                            <input type="tel" id="parent_phone" name="parent_phone" value="<?= $old('parent_phone') ?>" required placeholder="+258 XX XXX XXXX" class="form-control <?= $hasError('parent_phone') ? 'is-invalid' : '' ?>">
                            <?php if ($hasError('parent_phone')): ?>
                                <span class="error-message"><?= $error('parent_phone') ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Mensagem ou Observações</label>
                        <textarea id="message" name="message" rows="4" class="form-control" placeholder="Conte-nos um pouco sobre o educando, necessidades especiais, expectativas, etc."><?= $old('message') ?></textarea>
                    </div>
                </fieldset>
                
                <div class="form-group checkbox-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="consent" value="1" required>
                        <span>Autorizo o tratamento dos meus dados pessoais para efeitos de contacto e processamento da inscrição, de acordo com a legislação de proteção de dados em vigor. *</span>
                    </label>
                </div>
                
                <button type="submit" class="btn btn-primary btn-large w-100">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="8.5" cy="7" r="4"/>
                        <line x1="20" y1="8" x2="20" y2="14"/>
                        <line x1="23" y1="11" x2="17" y2="11"/>
                    </svg>
                    Enviar Pré-Inscrição
                </button>
                
                <p class="text-center text-muted mt-3">
                    <small>Ao enviar este formulário, você será contactado pela nossa equipa em até 48 horas.</small>
                </p>
            </form>
        </div>
    </div>
</section>

<!-- Contact CTA -->
<section class="cta-section">
    <div class="container">
        <h2>Tem dúvidas sobre o processo de admissão?</h2>
        <p>Entre em contacto connosco. Teremos prazer em ajudar!</p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-top: 2rem;">
            <a href="<?= $url('/contactos') ?>" class="btn btn-large btn-white">Entrar em Contacto</a>
            <a href="<?= whatsappUrl($settings['school_whatsapp'] ?? '+258879128683', 'Olá! Gostaria de saber mais sobre o processo de admissão.') ?>" target="_blank" class="btn btn-large btn-secondary">
                <svg width="20" height="20" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                WhatsApp
            </a>
        </div>
    </div>
</section>
