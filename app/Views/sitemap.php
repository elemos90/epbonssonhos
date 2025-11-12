<?php
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>';

$baseUrl = $GLOBALS['config']['app_url'] ?? 'https://www.epbonssonhos.co.mz';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    
    <!-- Páginas estáticas -->
    <url>
        <loc><?= $baseUrl ?>/</loc>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>
    
    <url>
        <loc><?= $baseUrl ?>/sobre</loc>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    
    <url>
        <loc><?= $baseUrl ?>/cursos</loc>
        <changefreq>monthly</changefreq>
        <priority>0.9</priority>
    </url>
    
    <url>
        <loc><?= $baseUrl ?>/avisos</loc>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
    </url>
    
    <url>
        <loc><?= $baseUrl ?>/calendario</loc>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    
    <url>
        <loc><?= $baseUrl ?>/quadro-honra</loc>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    
    <url>
        <loc><?= $baseUrl ?>/docentes</loc>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    
    <url>
        <loc><?= $baseUrl ?>/admissoes</loc>
        <changefreq>monthly</changefreq>
        <priority>0.9</priority>
    </url>
    
    <url>
        <loc><?= $baseUrl ?>/contactos</loc>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    
    <?php
    // Níveis de Ensino
    $levels = ['Pre', 'EP1', 'EP2', 'ESG1', 'ESG2'];
    foreach ($levels as $level):
    ?>
    <url>
        <loc><?= $baseUrl ?>/cursos/<?= $level ?></loc>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <?php endforeach; ?>
    
</urlset>
