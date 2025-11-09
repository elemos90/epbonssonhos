<?php

namespace App\Helpers;

/**
 * Icon Helper - Lucide Icons
 * 
 * Helper para renderizar ícones Lucide de forma consistente
 * Substitui emojis por ícones SVG acessíveis e performáticos
 */
class IconHelper
{
    /**
     * Mapeamento de emojis para nomes de ícones Lucide
     */
    private static $emojiToIcon = [
        // Calendário e Tempo
        '📅' => 'calendar',
        '📆' => 'calendar-days',
        '⏰' => 'clock',
        '⌚' => 'watch',
        
        // Educação
        '📚' => 'book-open',
        '📖' => 'book',
        '📝' => 'file-edit',
        '✏️' => 'pencil',
        '🎓' => 'graduation-cap',
        '🏫' => 'school',
        '👨‍🏫' => 'user-check',
        '👩‍🏫' => 'user-check',
        
        // Comunicação
        '📢' => 'megaphone',
        '📣' => 'volume-2',
        '📧' => 'mail',
        '📨' => 'inbox',
        '📩' => 'send',
        '📞' => 'phone',
        '📱' => 'smartphone',
        
        // Notícias e Mídia
        '📰' => 'newspaper',
        '📄' => 'file-text',
        '📃' => 'file',
        '🖼️' => 'image',
        '📷' => 'camera',
        '🎥' => 'video',
        
        // Pessoas
        '👥' => 'users',
        '👤' => 'user',
        '👨' => 'user',
        '👩' => 'user',
        '👶' => 'baby',
        
        // Navegação
        '🏠' => 'home',
        '🔙' => 'arrow-left',
        '🔜' => 'arrow-right',
        '🔝' => 'arrow-up',
        '🔽' => 'arrow-down',
        '🔍' => 'search',
        
        // Status e Ações
        '✅' => 'check-circle',
        '❌' => 'x-circle',
        '✓' => 'check',
        '✗' => 'x',
        '⚠️' => 'alert-triangle',
        'ℹ️' => 'info',
        '❗' => 'alert-circle',
        
        // Atividades
        '⚽' => 'trophy',
        '🎨' => 'palette',
        '🎭' => 'theater',
        '🎵' => 'music',
        '🎸' => 'music',
        '🏆' => 'award',
        '🥇' => 'medal',
        
        // Tecnologia
        '💻' => 'laptop',
        '🖥️' => 'monitor',
        '⌨️' => 'keyboard',
        '🖱️' => 'mouse',
        '🌐' => 'globe',
        
        // Diversos
        '⭐' => 'star',
        '🌟' => 'sparkles',
        '✨' => 'sparkles',
        '💡' => 'lightbulb',
        '🎯' => 'target',
        '📊' => 'bar-chart',
        '📈' => 'trending-up',
        '📉' => 'trending-down',
        '🔔' => 'bell',
        '🔕' => 'bell-off',
        '🚀' => 'rocket',
        '🎉' => 'party-popper',
        '❤️' => 'heart',
        '💚' => 'heart',
        '🤝' => 'handshake',
    ];
    
    /**
     * SVGs inline dos ícones principais
     */
    private static $iconsSVG = [
        'calendar' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
        'book-open' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>',
        'megaphone' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg>',
        'users' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
        'user-check' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/></svg>',
        'pencil' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>',
        'mail' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>',
        'home' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
        'graduation-cap' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>',
        'school' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 22v-4a2 2 0 1 0-4 0v4"/><path d="m18 10 4 2v8a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-8l4-2"/><path d="M18 5v17"/><path d="m4 6 8-4 8 4"/><path d="M6 5v17"/><circle cx="12" cy="9" r="2"/></svg>',
    ];
    
    /**
     * Renderizar um ícone Lucide (SVG inline direto, sem JavaScript)
     * 
     * @param string $name Nome do ícone Lucide ou emoji
     * @param int $size Tamanho do ícone (padrão: 24)
     * @param string $class Classes CSS adicionais
     * @param array $attrs Atributos HTML adicionais
     * @return string HTML do ícone
     */
    public static function render($name, $size = 24, $class = '', $attrs = [])
    {
        // Converter emoji para nome de ícone se necessário
        $iconName = self::$emojiToIcon[$name] ?? $name;
        
        // Pegar SVG inline se disponível
        $svg = self::$iconsSVG[$iconName] ?? null;
        
        // Se temos SVG inline, usar ele diretamente (sem JavaScript)
        if ($svg) {
            // Classes CSS
            $classes = ['icon'];
            if ($class) {
                $classes[] = $class;
            }
            
            // Criar wrapper
            $wrapper = sprintf(
                '<span class="%s" style="display: inline-block; width: %dpx; height: %dpx; vertical-align: middle;" aria-hidden="true">%s</span>',
                htmlspecialchars(implode(' ', $classes), ENT_QUOTES, 'UTF-8'),
                $size,
                $size,
                $svg
            );
            
            return $wrapper;
        }
        
        // Fallback: usar data-lucide (depende de JavaScript)
        $classes = ['icon'];
        if ($class) {
            $classes[] = $class;
        }
        
        $attributes = [
            'data-lucide' => $iconName,
            'class' => implode(' ', $classes),
            'style' => "width: {$size}px; height: {$size}px; display: inline-block; vertical-align: middle;",
        ];
        
        if (!isset($attrs['aria-label'])) {
            $attributes['aria-hidden'] = 'true';
        }
        
        $attributes = array_merge($attributes, $attrs);
        
        $attrString = '';
        foreach ($attributes as $key => $value) {
            if ($value === false || $value === null) {
                continue;
            }
            if ($value === true) {
                $attrString .= sprintf(' %s', $key);
            } else {
                $attrString .= sprintf(' %s="%s"', $key, htmlspecialchars($value, ENT_QUOTES, 'UTF-8'));
            }
        }
        
        return sprintf('<i%s></i>', $attrString);
    }
    
    /**
     * Renderizar ícone inline (sem wrapper)
     * 
     * @param string $name Nome do ícone ou emoji
     * @param int $size Tamanho (padrão: 20)
     * @return string
     */
    public static function inline($name, $size = 20)
    {
        return self::render($name, $size, 'icon-inline');
    }
    
    /**
     * Renderizar ícone de botão
     * 
     * @param string $name Nome do ícone ou emoji
     * @param int $size Tamanho (padrão: 18)
     * @return string
     */
    public static function button($name, $size = 18)
    {
        return self::render($name, $size, 'icon-button');
    }
    
    /**
     * Renderizar ícone de card/badge
     * 
     * @param string $name Nome do ícone ou emoji
     * @param int $size Tamanho (padrão: 32)
     * @param string $variant Variante de cor (primary, success, warning, danger)
     * @return string
     */
    public static function badge($name, $size = 32, $variant = 'primary')
    {
        return sprintf(
            '<div class="icon-badge icon-badge-%s">%s</div>',
            $variant,
            self::render($name, $size)
        );
    }
    
    /**
     * Verificar se emoji existe no mapeamento
     * 
     * @param string $emoji
     * @return bool
     */
    public static function hasMapping($emoji)
    {
        return isset(self::$emojiToIcon[$emoji]);
    }
    
    /**
     * Obter nome do ícone Lucide para emoji
     * 
     * @param string $emoji
     * @return string|null
     */
    public static function getIconName($emoji)
    {
        return self::$emojiToIcon[$emoji] ?? null;
    }
    
    /**
     * Obter todos os mapeamentos
     * 
     * @return array
     */
    public static function getAllMappings()
    {
        return self::$emojiToIcon;
    }
}
