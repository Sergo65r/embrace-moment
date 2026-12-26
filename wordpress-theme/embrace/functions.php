<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme', function () {
    add_theme_support('editor-styles');
    add_editor_style('assets/site.css');
});
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('embrace-site', get_theme_file_uri('assets/site.css'), [], filemtime(get_theme_file_path('assets/site.css')));
    wp_enqueue_script('embrace-site', get_theme_file_uri('assets/site.js'), [], filemtime(get_theme_file_path('assets/site.js')), true);
});
add_action('init', function () {
    register_block_pattern_category('embrace', ['label' => 'Embrace — готовые разделы']);
    // Не грузим эмодзи-скрипт и стили (рекурсивная эмодзи не используется).
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
});
add_action('wp_head', function () {
    echo '<link rel="icon" href="' . esc_url(get_theme_file_uri('assets/favicon.svg')) . '" type="image/svg+xml">' . "\n";
    echo '<meta name="theme-color" content="#faf7f3">' . "\n";

    $title = wp_get_document_title();
    $desc = is_singular() ? get_the_excerpt() : '';
    if (!$desc && is_singular()) {
        $desc = wp_trim_words(wp_strip_all_tags(get_the_content()), 32, '…');
    }
    if (!$desc) { $desc = get_bloginfo('description'); }
    if ($desc) { echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n"; }

    $url = home_url(add_query_arg([], $GLOBALS['wp']->request ?? ''));
    $img = '';
    $page = get_queried_object();
    if (is_singular() && $page && !empty($page->post_content) && preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $page->post_content, $m)) {
        $img = $m[1];
    }

    echo '<meta property="og:locale" content="ru_RU">' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr(get_bloginfo('name')) . '">' . "\n";
    echo '<meta property="og:type" content="' . (is_singular() ? 'article' : 'website') . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
    if ($desc) { echo '<meta property="og:description" content="' . esc_attr($desc) . '">' . "\n"; }
    echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
    if ($img) {
        $imgUrl = (0 === strpos($img, 'http')) ? $img : home_url($img);
        echo '<meta property="og:image" content="' . esc_url($imgUrl) . '">' . "\n";
        echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
        echo '<meta name="twitter:image" content="' . esc_url($imgUrl) . '">' . "\n";
    } else {
        echo '<meta name="twitter:card" content="summary">' . "\n";
    }

    echo '<script type="application/ld+json">' . wp_json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            ['@type' => 'WebSite', '@id' => home_url('/#website'), 'url' => home_url('/'), 'name' => get_bloginfo('name'), 'inLanguage' => 'ru-RU'],
            ['@type' => 'Organization', '@id' => home_url('/#org'), 'name' => get_bloginfo('name'), 'url' => home_url('/'), 'contactPoint' => ['@type' => 'ContactPoint', 'email' => 'nasty65r@gmail.com', 'availableLanguage' => ['Russian'], 'contactType' => 'customer service']],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
});
