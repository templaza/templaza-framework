<?php
defined( 'ABSPATH' ) || exit;
$theme  = wp_get_theme();
$theme  = $theme -> parent() ? $theme -> parent() : $theme;

// Themes that have their own page at docs.templaza.com/themes/{slug}/intro
$doc_slugs  = array(
    'agruco', 'alita', 'amanus', 'autobike', 'autoshowroom', 'baressco', 'golden-hearts', 'hotelian', 'kamper',
    'kandei', 'koer', 'plazart', 'probike', 'sbona', 'today-news', 'travelami', 'vonux'
);
$name_slug  = sanitize_title($theme -> get('Name'));

// The documentation may use the theme name (with or without dashes) or the theme folder name
$found      = array_intersect(array($name_slug, str_replace('-', '', $name_slug), $theme -> get_stylesheet()), $doc_slugs);
$doc_url    = 'https://docs.templaza.com/'.($found ? 'themes/'.reset($found).'/intro' : 'category/themes');
?>
<span data-uk-icon="icon: file-text; ratio: 3"></span>
<h3><?php echo esc_html__('Documentation', 'templaza-framework'); ?></h3>
<p><?php echo esc_html__('Documentation, help files, and video tutorials for beginners and professionals', 'templaza-framework'); ?></p>
<a class="uk-button uk-button-default uk-border-pill uk-margin-top" target="_blank" href="<?php echo esc_url($doc_url); ?>">Read more</a>