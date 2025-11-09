<?php

/**
 * Rotas da aplicação
 * 
 * @var \App\Core\Router $router
 */

// Obter aplicação global
$app = $GLOBALS['app'] ?? null;

if (!$app) {
    throw new \Exception("Application not initialized");
}

$router = $app->getRouter();

// ============================================
// FRONTEND ROUTES
// ============================================

// Home
$router->get('/', 'HomeController@index');
$router->get('sobre', 'HomeController@about');
$router->get('contactos', 'HomeController@contact');
$router->post('contactos', 'HomeController@submitContact');

// Avisos e Circulares (Vitrine)
$router->get('avisos', 'NoticeController@index');
$router->get('avisos/{id}', 'NoticeController@show');

// Calendário Académico
$router->get('calendario', 'EventController@index');
$router->get('calendario/ical/{id}', 'EventController@ical');

// Quadro de Honra
$router->get('quadro-honra', 'HonorBoardController@index');
$router->get('quadro-honra/exportar/{format}', 'HonorBoardController@export');

// Oferta Educativa
$router->get('cursos', 'CourseController@index');
$router->get('cursos/{level}', 'CourseController@show');

// Corpo Docente
$router->get('docentes', 'TeacherController@index');
$router->get('docentes/{id}', 'TeacherController@show');

// Admissões
$router->get('admissoes', 'AdmissionController@index');
$router->post('admissoes', 'AdmissionController@submit');

// Loja Escolar
$router->get('loja', 'ShopController@index');
$router->get('loja/carrinho', 'ShopController@cart');

// API - Notificações e Carrinho
$router->get('api/notifications', 'NotificationController@getRecent');
$router->get('api/notifications/unread-count', 'NotificationController@getUnreadCount');
$router->post('api/notifications/mark-read', 'NotificationController@markAsRead');
$router->get('api/cart/count', 'ShopController@cartCount');

// ============================================
// AUTH ROUTES
// ============================================

$router->get('admin/login', 'AuthController@showLogin');
$router->post('admin/login', 'AuthController@login');
$router->get('admin/logout', 'AuthController@logout');
$router->get('admin/alterar-senha', 'AuthController@showChangePassword');
$router->post('admin/alterar-senha', 'AuthController@changePassword');

// ============================================
// ADMIN ROUTES (Requerem autenticação)
// ============================================

// Dashboard
$router->get('admin', 'Admin\DashboardController@index');
$router->get('admin/dashboard', 'Admin\DashboardController@index');

// Avisos (Admin)
$router->get('admin/avisos', 'Admin\NoticeAdminController@index');
$router->get('admin/avisos/criar', 'Admin\NoticeAdminController@create');
$router->post('admin/avisos', 'Admin\NoticeAdminController@store');
$router->get('admin/avisos/{id}/editar', 'Admin\NoticeAdminController@edit');
$router->post('admin/avisos/{id}', 'Admin\NoticeAdminController@update');
$router->post('admin/avisos/{id}/deletar', 'Admin\NoticeAdminController@delete');

// Eventos (Admin)
$router->get('admin/eventos', 'Admin\EventAdminController@index');
$router->get('admin/eventos/criar', 'Admin\EventAdminController@create');
$router->post('admin/eventos', 'Admin\EventAdminController@store');
$router->get('admin/eventos/{id}/editar', 'Admin\EventAdminController@edit');
$router->post('admin/eventos/{id}', 'Admin\EventAdminController@update');
$router->post('admin/eventos/{id}/deletar', 'Admin\EventAdminController@delete');
$router->get('admin/eventos/importar', 'Admin\EventAdminController@showImport');
$router->post('admin/eventos/importar', 'Admin\EventAdminController@import');

// Quadro de Honra (Admin)
$router->get('admin/quadro-honra', 'Admin\HonorBoardAdminController@index');
$router->get('admin/quadro-honra/criar', 'Admin\HonorBoardAdminController@create');
$router->post('admin/quadro-honra', 'Admin\HonorBoardAdminController@store');
$router->get('admin/quadro-honra/{id}/editar', 'Admin\HonorBoardAdminController@edit');
$router->post('admin/quadro-honra/{id}', 'Admin\HonorBoardAdminController@update');
$router->post('admin/quadro-honra/{id}/deletar', 'Admin\HonorBoardAdminController@delete');
$router->get('admin/quadro-honra/importar', 'Admin\HonorBoardAdminController@showImport');
$router->post('admin/quadro-honra/importar', 'Admin\HonorBoardAdminController@import');

// Docentes (Admin)
$router->get('admin/docentes', 'Admin\TeacherAdminController@index');
$router->get('admin/docentes/criar', 'Admin\TeacherAdminController@create');
$router->post('admin/docentes', 'Admin\TeacherAdminController@store');
$router->get('admin/docentes/{id}/editar', 'Admin\TeacherAdminController@edit');
$router->post('admin/docentes/{id}', 'Admin\TeacherAdminController@update');
$router->post('admin/docentes/{id}/deletar', 'Admin\TeacherAdminController@delete');

// Hero Slider (Admin)
$router->get('admin/hero-slider', 'Admin\HeroSlideController@index');
$router->get('admin/hero-slider/criar', 'Admin\HeroSlideController@create');
$router->post('admin/hero-slider/criar', 'Admin\HeroSlideController@store');
$router->get('admin/hero-slider/{id}/editar', 'Admin\HeroSlideController@edit');
$router->post('admin/hero-slider/{id}/atualizar', 'Admin\HeroSlideController@update');
$router->post('admin/hero-slider/{id}/deletar', 'Admin\HeroSlideController@destroy');
$router->post('admin/hero-slider/reordenar', 'Admin\HeroSlideController@reorder');

// Utilizadores (Admin - apenas Direção)
$router->get('admin/utilizadores', 'Admin\UserAdminController@index');
$router->get('admin/utilizadores/criar', 'Admin\UserAdminController@create');
$router->post('admin/utilizadores', 'Admin\UserAdminController@store');
$router->get('admin/utilizadores/{id}/editar', 'Admin\UserAdminController@edit');
$router->post('admin/utilizadores/{id}', 'Admin\UserAdminController@update');
$router->post('admin/utilizadores/{id}/deletar', 'Admin\UserAdminController@delete');

// Configurações da Escola (Admin - apenas Direção)
$router->get('admin/configuracoes', 'Admin\SettingsController@index');
$router->post('admin/configuracoes', 'Admin\SettingsController@update');

// Pedidos de Admissão (Admin)
$router->get('admin/admissoes', 'Admin\AdmissionAdminController@index');
$router->get('admin/admissoes/{id}', 'Admin\AdmissionAdminController@show');
$router->post('admin/admissoes/{id}/status', 'Admin\AdmissionAdminController@updateStatus');

// Logs de Auditoria (Admin - apenas Direção)
$router->get('admin/logs', 'Admin\AuditLogController@index');

// ============================================
// SEO & OUTROS
// ============================================

// Sitemap XML
$router->get('sitemap.xml', function() {
    header('Content-Type: application/xml; charset=utf-8');
    include ROOT_PATH . '/app/Views/sitemap.php';
});

// Robots.txt
$router->get('robots.txt', function() {
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\n";
    echo "Allow: /\n";
    echo "Sitemap: " . $GLOBALS['config']['app_url'] . "/sitemap.xml\n";
});

// 404 - Não encontrado
$router->notFound(function() {
    http_response_code(404);
    \App\Core\View::render('errors.404', ['pageTitle' => 'Página não encontrada']);
});
