<?php

/**
 * SPIPHOTO FSE – Theme Functions
 *
 * @package SpiphotoFSE
 * @version 1.0.0
 */

declare(strict_types=1);

namespace SpiphotoFSE;

// Security.
defined('ABSPATH') || exit;

// ─────────────────────────────────────────────
// 1. THEME SETUP
// ─────────────────────────────────────────────
function setup(): void {
    load_theme_textdomain('spiphoto-fse', get_template_directory() . '/languages');

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', [
        'comment-form', 'comment-list', 'gallery', 'caption',
        'style', 'script', 'navigation-widgets',
    ]);
    add_theme_support('editor-styles');
    add_theme_support('wp-block-styles');
    add_theme_support('align-wide');
    add_theme_support('responsive-embeds');
    add_theme_support('custom-logo', [
        'height'      => 96,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
    add_theme_support('post-formats', [
        'aside', 'gallery', 'link', 'image', 'quote', 'status', 'video', 'audio', 'chat',
    ]);
    add_theme_support('custom-spacing');
    add_theme_support('custom-line-height');
    add_theme_support('appearance-tools');
    add_theme_support('border');

    // Image sizes.
    add_image_size('spiphoto-card',     780, 440, true);
    add_image_size('spiphoto-hero',    1440, 810, true);
    add_image_size('spiphoto-thumb',   300, 225, true);
    add_image_size('spiphoto-square',  600, 600, true);

    // Nav menus.
    register_nav_menus([
        'primary'   => __('Primary Navigation', 'spiphoto-fse'),
        'secondary' => __('Secondary Navigation', 'spiphoto-fse'),
        'footer'    => __('Footer Navigation', 'spiphoto-fse'),
        'social'    => __('Social Links', 'spiphoto-fse'),
    ]);
}
add_action('after_setup_theme', __NAMESPACE__ . '\\setup');

// ─────────────────────────────────────────────
// ANTI-FLASH THÈME JOUR/NUIT
// ─────────────────────────────────────────────
function theme_antiflash(): void {
    echo '<script>
(function(){
  var t=localStorage.getItem("spiphoto-theme");
  var p=window.matchMedia&&window.matchMedia("(prefers-color-scheme: light)").matches?"light":"dark";
  document.documentElement.setAttribute("data-theme",t||p);
})();
</script>';
}
add_action('wp_head', __NAMESPACE__ . '\\theme_antiflash', 1);

// ─────────────────────────────────────────────
// 2. ENQUEUE SCRIPTS & STYLES
// ─────────────────────────────────────────────
/**
 * Version d'un fichier du thème pour son adresse (?ver=) : numéro du thème
 * suivi de la date de modification du fichier. L'adresse change à chaque
 * modification, même sans changer de numéro de version : les caches
 * (Cloudflare devant spi.enkirche.fr, navigateurs) servent toujours le
 * fichier à jour.
 */
function asset_version(string $relative): string {
    $file = get_template_directory() . '/' . ltrim($relative, '/');
    $ver  = (string) wp_get_theme()->get('Version');
    return is_file($file) ? $ver . '.' . filemtime($file) : $ver;
}

/**
 * Texte traduit prêt à être placé dans les attributs JSON d'un commentaire de
 * bloc (compositions patterns/*.php) : échappé comme WordPress sérialise les
 * attributs (guillemets, <, >, &, --), sans les guillemets qui l'entourent.
 */
function json_attr(string $text): string {
    return substr(serialize_block_attributes(['v' => $text]), 6, -2);
}

function enqueue_assets(): void {

    // Polices : servies localement depuis assets/fonts/ via theme.json (RGPD).

    // Main stylesheet.
    wp_enqueue_style(
        'spiphoto-fse-style',
        get_template_directory_uri() . '/style.css',
        [],
        asset_version('style.css')
    );

    // Main JS (deferred).
    wp_enqueue_script(
        'spiphoto-fse-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        asset_version('assets/js/main.js'),
        ['strategy' => 'defer', 'in_footer' => true]
    );

    // Pass data to JS.
    wp_localize_script('spiphoto-fse-main', 'spiphotoFSE', [
        'ajaxUrl'   => admin_url('admin-ajax.php'),
        'nonce'     => wp_create_nonce('spiphoto_fse'),
        'homeUrl'   => home_url('/'),
        'i18n'      => [
            'searchPlaceholder' => __('Search articles…', 'spiphoto-fse'),
            'copyLink'          => __('Copy Link', 'spiphoto-fse'),
            'linkCopied'        => __('Copied!', 'spiphoto-fse'),
            'switchToDay'       => __('Switch to day mode', 'spiphoto-fse'),
            'switchToNight'     => __('Switch to night mode', 'spiphoto-fse'),
            'day'               => __('Day', 'spiphoto-fse'),
            'night'             => __('Night', 'spiphoto-fse'),
        ],
    ]);

    // Comments script.
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', __NAMESPACE__ . '\\enqueue_assets');

// Editor styles.
function enqueue_editor_assets(): void {
    add_editor_style(['style.css']);
}
add_action('after_setup_theme', __NAMESPACE__ . '\\enqueue_editor_assets');

// Editeur d'article : texte a la taille du modele single (preset xl, voir
// patterns/template-single.php). Cible le conteneur racine en mode « article
// seul » ; avec le modele affiche, le bloc Contenu porte deja has-xl-font-size.
// Les pages ne sont pas concernees. Les anciens paragraphes
// has-medium-font-size sont regles dans style.css (articles et pages).
function editor_post_text_size(array $settings, \WP_Block_Editor_Context $context): array {
    if (isset($context->post) && 'post' === $context->post->post_type) {
        $settings['styles'][] = [
            'css' => '.editor-styles-wrapper .is-root-container.wp-block-post-content{font-size:var(--wp--preset--font-size--xl);}',
            '__unstableType' => 'theme',
        ];
    }
    return $settings;
}
add_filter('block_editor_settings_all', __NAMESPACE__ . '\\editor_post_text_size', 10, 2);

// Section 3 (WIDGETS) retiree le 21/10/2026 : theme FSE, les zones de widgets
// classiques ne sont pas utilisables. Les 5 sidebars enregistrees etaient vides.

// ─────────────────────────────────────────────
// 3. MENUS DE NAVIGATION
// ─────────────────────────────────────────────
// Les menus (objets wp_navigation) sont designes par leur slug, jamais par
// leur identifiant : les identifiants different d'une installation a l'autre
// (site local, production). Les menus absents sont crees a l'activation du
// theme, ou a la premiere visite de l'administration apres une mise a jour,
// avec un contenu neutre (default_menu_content) que le filtre
// spiphoto_fse_menu_content peut remplacer (l'extension SPIPHOTO Site y
// fournit les menus du club). Un menu existant n'est jamais modifie.
/** Menus du thème : slug (clé héritée, à ne pas renommer) => titre d'un menu créé. */
function nav_menus(): array {
    return [
        'menu-principal' => __('Main menu', 'spiphoto-fse'),    // barre superieure, visiteurs
        'loggedmenu'     => __('Members menu', 'spiphoto-fse'), // barre superieure, membres connectes
        'categorie'      => __('Categories', 'spiphoto-fse'),   // barre des categories
    ];
}

function nav_menu_id(string $slug): int {
    static $cache = [];
    if (!empty($cache[$slug])) {
        return $cache[$slug];
    }
    $ids = get_posts([
        'post_type'      => 'wp_navigation',
        'name'           => $slug,
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'orderby'        => 'ID',
        'order'          => 'ASC',
        'fields'         => 'ids',
        'no_found_rows'  => true,
    ]);
    // Seul un identifiant trouve est mis en cache : un menu cree pendant la
    // requete reste ainsi visible.
    return $cache[$slug] = $ids ? (int) $ids[0] : 0;
}

/**
 * Contenu neutre d'un menu cree par le theme : accueil et pages (barre
 * superieure), plus connexion/deconnexion pour les membres connectes, et les
 * dix categories principales (barre des categories).
 */
function default_menu_content(string $slug): string {
    $home  = '<!-- wp:home-link {"label":"' . esc_attr__('Home', 'spiphoto-fse') . '"} /-->';
    $pages = '<!-- wp:page-list /-->';
    if ('menu-principal' === $slug) {
        return $home . "\n\n" . $pages;
    }
    if ('loggedmenu' === $slug) {
        return $home . "\n\n" . $pages . "\n\n" . '<!-- wp:loginout /-->';
    }
    if ('categorie' === $slug) {
        $terms = get_terms([
            'taxonomy'   => 'category',
            'parent'     => 0,
            'hide_empty' => true,
            'orderby'    => 'count',
            'order'      => 'DESC',
            'number'     => 10,
            'exclude'    => [(int) get_option('default_category')],
        ]);
        $links = [];
        foreach (is_array($terms) ? $terms : [] as $term) {
            $link    = get_term_link($term);
            $links[] = '<!-- wp:navigation-link ' . wp_json_encode([
                'label' => $term->name,
                'type'  => 'category',
                'id'    => $term->term_id,
                'url'   => is_wp_error($link) ? '' : wp_make_link_relative($link),
                'kind'  => 'taxonomy',
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ' /-->';
        }
        return implode("\n\n", $links);
    }
    return '';
}

function ensure_nav_menus(): void {
    foreach (nav_menus() as $slug => $title) {
        if (nav_menu_id($slug)) {
            continue;
        }
        $content = trim((string) apply_filters('spiphoto_fse_menu_content', default_menu_content($slug), $slug));
        if ('' === $content) {
            continue;
        }
        wp_insert_post([
            'post_type'    => 'wp_navigation',
            'post_name'    => $slug,
            'post_title'   => $title,
            'post_status'  => 'publish',
            'post_content' => wp_slash($content),
        ]);
    }
}
add_action('after_switch_theme', __NAMESPACE__ . '\\ensure_nav_menus');

// Une mise a jour du theme par git ne declenche pas after_switch_theme :
// verification une fois par version, a la premiere page d'administration.
add_action('admin_init', function (): void {
    $version = (string) wp_get_theme()->get('Version');
    if (get_option('spiphoto_fse_menus_checked') === $version) {
        return;
    }
    ensure_nav_menus();
    update_option('spiphoto_fse_menus_checked', $version, false);
});

// Choix du menu a l'affichage, d'apres la classe du bloc Navigation :
// topbar-navigation (visiteurs, ou LoggedMenu pour un utilisateur connecte ;
// remplace Conditional Menus, inoperant sur le bloc Navigation) et
// cats-navigation. topbar-navigation-mobile (bouton du menu principal a
// droite de la barre des categories, sous 900px) contient
// « topbar-navigation » : il recoit le meme menu (le « ref » ecrit par
// patterns/part-header.php sert surtout a l'editeur du site).
function select_navigation_menu(array $block): array {
    if ('core/navigation' !== ($block['blockName'] ?? '')) {
        return $block;
    }
    $class = $block['attrs']['className'] ?? '';
    $slug  = null;
    if (str_contains($class, 'topbar-navigation')) {
        $slug = is_user_logged_in() ? 'loggedmenu' : 'menu-principal';
    } elseif (str_contains($class, 'cats-navigation')) {
        $slug = 'categorie';
    }
    if ($slug && ($id = nav_menu_id($slug))) {
        $block['attrs']['ref'] = $id;
    }
    return $block;
}
add_filter('render_block_data', __NAMESPACE__ . '\\select_navigation_menu');

// Dans l'éditeur du site, le « ref » des menus de l'en-tête est calculé par la
// composition patterns/part-header.php (identifiant du menu de même slug sur
// le site courant) : il désigne toujours un menu existant.

// Sur telephone, deux boutons de menu cote a cote (categories a gauche,
// menu principal a droite) : WordPress les nomme tous deux « Ouvrir le
// menu ». On precise lequel pour les lecteurs d'ecran.
add_filter('render_block_core/navigation', function (string $html, array $block): string {
    $class = $block['attrs']['className'] ?? '';
    $label = str_contains($class, 'topbar-navigation-mobile') ? __('Open main menu', 'spiphoto-fse')
        : (str_contains($class, 'cats-navigation') ? __('Open categories menu', 'spiphoto-fse') : '');
    if ('' === $label) {
        return $html;
    }
    // Bouton d'ouverture : aria-label precede la classe dans le HTML du bloc.
    return (string) preg_replace(
        '/(<button\b[^>]*?)\baria-label="[^"]*"([^>]*\bclass="wp-block-navigation__responsive-container-open)/',
        '$1aria-label="' . esc_attr($label) . '"$2',
        $html,
        1
    );
}, 10, 2);

// Adresse des liens calculee a l'affichage depuis l'identifiant de la page
// ou de la categorie : le meme menu fonctionne sur le site local et en
// production, et suit un changement d'adresse. A defaut (lien personnalise,
// page non publiee), l'adresse enregistree, relative, est conservee.
function navigation_item_url(array $attributes): string {
    $id   = (int) ($attributes['id'] ?? 0);
    $kind = $attributes['kind'] ?? '';
    if (!$id) {
        return '';
    }
    if ('post-type' === $kind) {
        return 'publish' === get_post_status($id) ? (string) get_permalink($id) : '';
    }
    if ('taxonomy' === $kind) {
        $type     = $attributes['type'] ?? 'category';
        $taxonomy = 'tag' === $type ? 'post_tag' : $type;
        $link     = get_term_link($id, $taxonomy);
        return is_wp_error($link) ? '' : $link;
    }
    return '';
}

function resolve_navigation_urls($blocks) {
    foreach ($blocks as $block) {
        if (in_array($block->name, ['core/navigation-link', 'core/navigation-submenu'], true)) {
            $url = navigation_item_url($block->attributes);
            if ($url) {
                $block->attributes['url'] = $url;
            }
        }
        if (count($block->inner_blocks)) {
            resolve_navigation_urls($block->inner_blocks);
        }
    }
    return $blocks;
}
add_filter('block_core_navigation_render_inner_blocks', __NAMESPACE__ . '\\resolve_navigation_urls');

// ─────────────────────────────────────────────
// 3 bis. GALERIE DE L'ARTICLE DANS SA PROPRE COLONNE
// ─────────────────────────────────────────────
// Le modèle d'article affiche le texte et la galerie côte à côte. Les
// galeries restent dans le contenu de l'article (rien n'est modifié en base) :
// le bloc « Contenu » qui porte la classe sp-galerie-a-part les retire au
// rendu, et le groupe sp-article-galerie les affiche dans l'autre colonne.
// Un article sans bloc galerie s'affiche sur une seule colonne.

const GALLERY_BLOCKS = ['meow-gallery/gallery', 'core/gallery'];
const GALLERY_SPLIT_CLASS = 'sp-galerie-a-part';

/** Blocs galerie d'un article, y compris ceux placés dans un groupe. */
function post_gallery_blocks(int $post_id): array {
    static $cache = [];
    if (isset($cache[$post_id])) return $cache[$post_id];

    $found = [];
    $walk  = function (array $blocks) use (&$walk, &$found): void {
        foreach ($blocks as $block) {
            if (in_array($block['blockName'] ?? '', GALLERY_BLOCKS, true)) {
                $found[] = $block;
            } elseif (!empty($block['innerBlocks'])) {
                $walk($block['innerBlocks']);
            }
        }
    };
    $content = (string) get_post_field('post_content', $post_id);
    if (has_blocks($content)) $walk(parse_blocks($content));

    return $cache[$post_id] = $found;
}

/** Profondeur des blocs « Contenu » dont on retire les galeries. */
function gallery_split_depth(int $delta = 0): int {
    static $depth = 0;
    $depth = max(0, $depth + $delta);
    return $depth;
}

add_filter('render_block_data', function (array $block): array {
    if (($block['blockName'] ?? '') === 'core/post-content') {
        $classes = ' ' . ($block['attrs']['className'] ?? '') . ' ';
        if (str_contains($classes, ' ' . GALLERY_SPLIT_CLASS . ' ')) {
            gallery_split_depth(1);
            $block['attrs']['__spGallerySplit'] = true;
        }
    }
    return $block;
});

add_filter('render_block_core/post-content', function (string $html, array $block): string {
    if (!empty($block['attrs']['__spGallerySplit'])) gallery_split_depth(-1);
    return $html;
}, 10, 2);

add_filter('render_block', function (string $html, array $block): string {
    if (gallery_split_depth() > 0 && in_array($block['blockName'] ?? '', GALLERY_BLOCKS, true)) {
        return '';
    }
    return $html;
}, 10, 2);

/** Le bloc porte-t-il cette classe (réglage « Classes CSS additionnelles ») ? */
function block_has_class(array $block, string $class): bool {
    return str_contains(' ' . ($block['attrs']['className'] ?? '') . ' ', ' ' . $class . ' ');
}

/**
 * Groupe dont le thème remplace le contenu au rendu : sa balise ouvrante (avec
 * les réglages de l'éditeur : ancre, couleurs…), sans les classes de mise en
 * page, puis le contenu donné, puis la balise fermante.
 */
function replace_group_content(string $html, array $block, string $content): string {
    if (!preg_match('/^\s*(<[a-z]+\b[^>]*>)/i', $html, $m)) return $html;
    $tag = new \WP_HTML_Tag_Processor($m[1]);
    if ($tag->next_tag()) {
        foreach (['is-layout-flow', 'wp-block-group-is-layout-flow', 'is-layout-constrained', 'wp-block-group-is-layout-constrained'] as $class) {
            $tag->remove_class($class);
        }
    }
    $name = preg_replace('/[^a-z0-9]/', '', strtolower($block['attrs']['tagName'] ?? 'div')) ?: 'div';
    return $tag->get_updated_html() . $content . '</' . $name . '>';
}

// Groupe « sp-article-galerie » (colonne de droite du modèle d'article) : son
// contenu, un texte d'aide pour l'éditeur, est remplacé par les galeries de
// l'article. Sans galerie, rien n'est affiché.
add_filter('render_block_core/group', function (string $html, array $block): string {
    if (!block_has_class($block, 'sp-article-galerie')) return $html;

    $post_id = is_singular() ? (int) get_queried_object_id() : (int) get_the_ID();
    if (!$post_id) return '';

    $galleries = '';
    foreach (post_gallery_blocks($post_id) as $gallery) {
        $galleries .= render_block($gallery);
    }
    // Le bloc Meow Gallery enregistre un shortcode [gallery ids="…"] que
    // WordPress ne traite d'ordinaire qu'avec le contenu de l'article.
    $galleries = do_shortcode($galleries);
    if (trim($galleries) === '') return '';

    return replace_group_content($html, $block, $galleries);
}, 10, 2);

// « À lire aussi » (requête n° 20 du modèle d'article) : d'abord les articles
// qui partagent à la fois un lieu (étiquette) et une catégorie avec l'article
// affiché, puis ceux qui partagent un lieu, puis ceux de la même catégorie,
// puis les plus récents pour compléter. Dans chaque groupe, du
// plus récent au plus ancien. Sont exclus l'article affiché et les articles
// épinglés, déjà présents dans « À ne pas manquer ».
function related_post_ids(int $post_id, int $count): array {
    $exclude = array_map('intval', array_merge([$post_id], (array) get_option('sticky_posts', [])));
    $ids     = [];
    $base    = [
        'post_type'           => 'post',
        'post_status'         => 'publish',
        'fields'              => 'ids',
        'ignore_sticky_posts' => true,
        'no_found_rows'       => true,
        'orderby'             => 'date',
        'order'               => 'DESC',
    ];
    $add = function (array $args) use (&$ids, $exclude, $count, $base): void {
        $missing = $count - count($ids);
        if ($missing <= 0) return;
        $found = get_posts($args + $base + [
            'post__not_in'   => array_merge($exclude, $ids),
            'posts_per_page' => $missing,
        ]);
        $ids = array_merge($ids, array_map('intval', $found));
    };

    $tags = wp_get_post_terms($post_id, 'post_tag', ['fields' => 'ids']);
    $tags = is_wp_error($tags) ? [] : $tags;
    $cats = wp_get_post_terms($post_id, 'category', ['fields' => 'ids']);
    $cats = is_wp_error($cats) ? [] : $cats;

    if ($tags && $cats) $add(['tag__in' => $tags, 'category__in' => $cats]);
    if ($tags) $add(['tag__in' => $tags]);
    if ($cats) $add(['category__in' => $cats]);

    $add([]);
    return $ids;
}

add_filter('query_loop_block_query_vars', function (array $query, $block): array {
    if ((int) ($block->context['queryId'] ?? 0) !== 20 || !is_singular('post')) return $query;

    $count = (int) ($query['posts_per_page'] ?? 6) ?: 6;
    $ids   = related_post_ids((int) get_queried_object_id(), $count);
    if (!$ids) return $query;

    unset($query['offset'], $query['post__not_in'], $query['tax_query']);
    $query['post__in']            = $ids;
    $query['orderby']             = 'post__in';
    $query['posts_per_page']      = count($ids);
    $query['ignore_sticky_posts'] = true;
    return $query;
}, 10, 2);

// Recherche : idées de mots-clés, affichées sous le champ de recherche quand
// on clique dedans, et sur la page de résultats (groupes sp-search-ideas).
// Source : le réglage « Idées de recherche » (Réglages → Général), sinon le
// filtre spiphoto_fse_search_ideas (l'extension SPIPHOTO Site y fournit la
// liste du club), sinon les neuf étiquettes les plus utilisées.

/** Toutes les idées de recherche, dans l'ordre. */
function all_search_ideas(): array {
    static $ideas = null;
    if (null !== $ideas) return $ideas;
    $lines = preg_split('/\R/', (string) get_option('spiphoto_fse_search_ideas', '')) ?: [];
    $ideas = (array) apply_filters('spiphoto_fse_search_ideas', array_values(array_filter(array_map('trim', $lines))));
    if (!$ideas) {
        $ideas = get_transient('spiphoto_fse_popular_tags');
        if (!is_array($ideas)) {
            $terms = get_terms(['taxonomy' => 'post_tag', 'orderby' => 'count', 'order' => 'DESC', 'number' => 9, 'hide_empty' => true]);
            $ideas = is_array($terms) ? wp_list_pluck($terms, 'name') : [];
            set_transient('spiphoto_fse_popular_tags', $ideas, 12 * HOUR_IN_SECONDS);
        }
    }
    return $ideas = array_values(array_filter($ideas, fn($i) => is_string($i) && '' !== trim($i)));
}

/** Mots-clés à proposer, sans celui qui vient d'être cherché. */
function search_ideas(string $exclude = ''): array {
    $ideas = all_search_ideas();
    $norm  = fn(string $t): string => remove_accents(mb_strtolower(trim($t)));
    $skip  = $norm($exclude);
    return array_values(array_filter($ideas, fn($i) => is_string($i) && $i !== '' && $norm($i) !== $skip));
}

/** Liste de liens vers la recherche, un par mot-clé. */
function search_ideas_list(string $exclude = ''): string {
    $items = '';
    foreach (search_ideas($exclude) as $idea) {
        $items .= sprintf(
            '<li><a class="sp-search-idea" href="%s">%s</a></li>',
            esc_url(add_query_arg('s', rawurlencode($idea), home_url('/'))),
            esc_html($idea)
        );
    }
    return $items === '' ? '' : '<ul class="sp-search-ideas__list">' . $items . '</ul>';
}

// Texte d'exemple des champs de recherche. En-tête : les trois premières idées
// (« Randonnée, Moto, Concert… »), ou le filtre spiphoto_fse_search_placeholder.
// Page 404 : « Rechercher sur <nom du site>… ».
add_filter('render_block_data', function (array $block): array {
    if ('core/search' !== ($block['blockName'] ?? '')) return $block;
    $classes = ' ' . ($block['attrs']['className'] ?? '') . ' ';
    if (str_contains($classes, ' topbar-search ') || str_contains($classes, ' sp-search-mobile ')) {
        $ideas   = array_slice(all_search_ideas(), 0, 3);
        $default = $ideas ? implode(', ', $ideas) . '…' : __('Search…', 'spiphoto-fse');
        $block['attrs']['placeholder'] = (string) apply_filters('spiphoto_fse_search_placeholder', $default);
    } elseif (is_404()) {
        /* translators: %s: site name */
        $block['attrs']['placeholder'] = sprintf(__('Search %s…', 'spiphoto-fse'), get_bloginfo('name'));
    }
    return $block;
});

// Champs de recherche de l'en-tête : un panneau d'idées, masqué, ouvert par
// main.js quand on clique dans le champ encore vide.
add_filter('render_block_core/search', function (string $html, array $block): string {
    $classes = ' ' . ($block['attrs']['className'] ?? '') . ' ';
    if (!str_contains($classes, ' topbar-search ') && !str_contains($classes, ' sp-search-mobile ')) {
        return $html;
    }
    $list = search_ideas_list();
    $pos  = strrpos($html, '</form>');
    if ($list === '' || $pos === false) return $html;

    static $n = 0;
    $panel = sprintf(
        '<div class="sp-search-suggest" id="sp-search-suggest-%d" hidden><p class="sp-search-suggest__label">%s</p>%s</div>',
        ++$n,
        esc_html__('Search ideas', 'spiphoto-fse'),
        $list
    );
    return substr_replace($html, $panel, $pos, 0);
}, 10, 2);

// Groupes « sp-search-ideas » (page de résultats) : leur paragraphe sert de
// libellé, la liste des idées est ajoutée au rendu. Avec la classe
// « sp-search-ideas--results », seulement s'il y a des résultats (sinon le
// groupe placé dans « Aucun résultat » prend le relais).
add_filter('render_block_core/group', function (string $html, array $block): string {
    if (!block_has_class($block, 'sp-search-ideas')) return $html;
    if (block_has_class($block, 'sp-search-ideas--results') && !(int) ($GLOBALS['wp_query']->found_posts ?? 0)) {
        return '';
    }
    $list = search_ideas_list(get_search_query(false));
    if ($list === '') return '';

    $inner = '';
    foreach ($block['innerBlocks'] ?? [] as $inner_block) {
        $inner .= render_block($inner_block);
    }
    return replace_group_content($html, $block, trim($inner) . $list);
}, 10, 2);

// Première image à la une des pages de liste (accueil, archives, recherche) :
// c'est le plus grand élément visible au chargement (LCP). WordPress la marque
// parfois en chargement différé (accueil : elle est dans une seconde boucle
// de requête) ; on la charge tout de suite, en priorité haute. Les suivantes
// restent différées.
// Sa largeur d'affichage (« sizes ») est corrigée : WordPress annonce toute la
// largeur de l'écran, et le navigateur prenait un fichier de 1440 à 1920px.
// Accueil : la carte fait 782px, mais on annonce 768, la taille du fichier
// voulu ; à 782, le navigateur prend le suivant (1440px et plus). Archives et
// recherche : 400px au plus au-dessus de 600px.
add_filter('render_block_core/post-featured-image', function (string $html): string {
    static $done = false;
    if ($done || is_admin() || !(is_home() || is_front_page() || is_archive() || is_search())) return $html;
    if (!str_contains($html, '<img')) return $html;
    $done = true;
    if (is_home() || is_archive() || is_search()) {
        $sizes = is_home() ? '(max-width: 768px) 100vw, 768px' : '(max-width: 600px) 100vw, 400px';
        $html  = preg_replace('/\ssizes="[^"]*"/', ' sizes="' . $sizes . '"', $html, 1);
    }
    if (str_contains($html, 'fetchpriority=')) return $html; // déjà traitée par WordPress
    $html = preg_replace('/\sloading="lazy"/', '', $html, 1);
    $html = preg_replace('/sizes="auto,\s*/', 'sizes="', $html, 1); // « auto » ne vaut qu'en différé
    return preg_replace('/<img\b/', '<img fetchpriority="high"', $html, 1);
});

// ─────────────────────────────────────────────
// 3 ter. RÉGLAGES DU SITE (pied de page, recherche)
// ─────────────────────────────────────────────
// Ce qui est propre à chaque site est réglé dans Réglages → Général, section
// « Thème SPIPHOTO FSE », et non écrit dans les modèles. Chaque valeur passe
// par le filtre spiphoto_fse_<clé> : une extension peut fournir la valeur
// d'un réglage resté vide (l'extension SPIPHOTO Site le fait pour le club).
// Les paragraphes du pied de page y sont liés par une liaison de bloc
// (source spiphoto-fse/site) ; un paragraphe sans valeur n'est pas affiché.

/** Dépôt du thème, en lien dans le pied de page. */
const THEME_REPOSITORY = 'https://github.com/manubarnum/spiphoto_web';

/** Réglages texte : clé => [intitulé, aide, type de champ]. */
function settings_fields(): array {
    return [
        'footer_about'  => [__('Introduction (footer)', 'spiphoto-fse'), __('A few lines under the site name. Leave empty to show nothing.', 'spiphoto-fse'), 'textarea'],
        'founding_year' => [__('Year founded', 'spiphoto-fse'), __('Start of the copyright: “© Site name 2004–2026”.', 'spiphoto-fse'), 'year'],
        'photo_license' => [__('Photo license', 'spiphoto-fse'), __('Notice at the bottom of the footer. Links allowed (a tag).', 'spiphoto-fse'), 'textarea'],
        'search_ideas'  => [__('Search ideas', 'spiphoto-fse'), __('One per line, suggested under the search field. Empty: the most used tags.', 'spiphoto-fse'), 'textarea'],
    ];
}

/** Valeur d'un réglage, après le filtre spiphoto_fse_<clé>. */
function setting(string $key): string {
    return trim((string) apply_filters('spiphoto_fse_' . $key, (string) get_option('spiphoto_fse_' . $key, '')));
}

function sanitize_setting(string $key, $value): string {
    $value = (string) $value;
    return match ($key) {
        'founding_year' => preg_match('/^\d{4}$/', trim($value)) ? trim($value) : '',
        'photo_license' => trim(wp_kses($value, ['a' => ['href' => true, 'rel' => true, 'target' => true], 'em' => [], 'strong' => []])),
        default         => trim(sanitize_textarea_field($value)),
    };
}

add_action('admin_init', function (): void {
    add_settings_section(
        'spiphoto_fse',
        __('SPIPHOTO FSE theme', 'spiphoto-fse'),
        static fn() => print('<p>' . esc_html__('Texts specific to this site, displayed by the theme.', 'spiphoto-fse') . '</p>'),
        'general'
    );
    foreach (settings_fields() as $key => [$label, $help, $type]) {
        $option = 'spiphoto_fse_' . $key;
        register_setting('general', $option, [
            'type'              => 'string',
            'default'           => '',
            'sanitize_callback' => static fn($v) => sanitize_setting($key, $v),
        ]);
        add_settings_field($option, $label, static function () use ($key, $option, $help, $type): void {
            // Valeur fournie par une extension quand le réglage est vide : en exemple.
            $provided = 'search_ideas' === $key
                ? implode("\n", (array) apply_filters('spiphoto_fse_search_ideas', []))
                : (string) apply_filters('spiphoto_fse_' . $key, '');
            $value = (string) get_option($option, '');
            if ('year' === $type) {
                printf('<input type="number" min="1800" max="2100" class="small-text" id="%1$s" name="%1$s" value="%2$s" placeholder="%3$s">',
                    esc_attr($option), esc_attr($value), esc_attr($provided));
            } else {
                printf('<textarea class="large-text" rows="3" id="%1$s" name="%1$s" placeholder="%3$s">%2$s</textarea>',
                    esc_attr($option), esc_textarea($value), esc_attr($provided));
            }
            echo '<p class="description">' . esc_html($help);
            if ('' === $value && '' !== $provided) {
                echo ' ' . esc_html__('Current value provided by a plugin: greyed out in the field.', 'spiphoto-fse');
            }
            echo '</p>';
        }, 'general', 'spiphoto_fse', ['label_for' => $option]);
    }
});

/**
 * Valeur d'une clé de la source de liaison spiphoto-fse/site : footer_about,
 * photo_license, ou copyright (« © Nom 2004–2026 · Propulsé par WordPress ·
 * Thème SPIPHOTO FSE », ce dernier en lien vers le dépôt GitHub, suivi des
 * liens du filtre spiphoto_fse_footer_links ; par défaut, la page de
 * confidentialité de Réglages → Confidentialité).
 */
function site_value(string $key): string {
    if ('footer_about' === $key) {
        return esc_html(setting('footer_about'));
    }
    if ('photo_license' === $key) {
        return sanitize_setting('photo_license', setting('photo_license'));
    }
    if ('copyright' !== $key) {
        return '';
    }
    $year  = (int) wp_date('Y');
    $start = (int) setting('founding_year');
    $years = ($start && $start < $year) ? $start . '–' . $year : (string) $year;
    $parts = [
        esc_html('© ' . get_bloginfo('name') . ' ' . $years),
        esc_html__('Powered by WordPress', 'spiphoto-fse'),
        // Crédit du thème, en dur : le thème est libre et se trouve sur GitHub.
        sprintf('<a href="%s">%s</a>', esc_url(THEME_REPOSITORY), esc_html__('SPIPHOTO FSE theme', 'spiphoto-fse')),
    ];
    $links   = [];
    $privacy = (int) get_option('wp_page_for_privacy_policy');
    if ($privacy && 'publish' === get_post_status($privacy)) {
        $links[] = ['label' => get_the_title($privacy), 'url' => get_permalink($privacy)];
    }
    foreach ((array) apply_filters('spiphoto_fse_footer_links', $links) as $link) {
        if (!empty($link['label']) && !empty($link['url'])) {
            $parts[] = sprintf('<a href="%s">%s</a>', esc_url($link['url']), esc_html($link['label']));
        }
    }
    return implode(' · ', $parts);
}

add_action('init', function (): void {
    if (!function_exists('register_block_bindings_source')) return;
    register_block_bindings_source('spiphoto-fse/site', [
        'label'              => __('Theme settings', 'spiphoto-fse'),
        'get_value_callback' => static fn(array $args): string => site_value((string) ($args['key'] ?? '')),
    ]);
});

// Paragraphe lié à un réglage vide : rien n'est affiché.
add_filter('render_block_core/paragraph', function (string $html, array $block): string {
    $binding = $block['attrs']['metadata']['bindings']['content'] ?? null;
    if (($binding['source'] ?? '') !== 'spiphoto-fse/site') return $html;
    return '' === site_value((string) ($binding['args']['key'] ?? '')) ? '' : $html;
}, 10, 2);

// Bloc « Code court » : WordPress n'exécute pas le shortcode au rendu du bloc,
// mais plus tard, sur le contenu de l'article ou de la partie de modèle. Dans
// une composition (patterns/part-*.php), ce second passage n'a pas lieu : le
// shortcode est donc exécuté ici. Sur le contenu déjà traité, le passage
// suivant de WordPress ne trouve plus rien à faire.
// Extension Planche Contact absente (thème installé sur un autre site) : la
// pellicule de l'en-tête et la colonne « Partenaires » du pied de page ne
// s'affichent pas, au lieu du texte brut « [planche_contact …] ».
add_filter('render_block_core/shortcode', function (string $html, array $block): string {
    if (!shortcode_exists('planche_contact') && str_contains($block['innerHTML'] ?? '', '[planche_contact')) return '';
    // Le bloc a déjà entouré le shortcode d'un paragraphe (wpautop) : on le retire,
    // comme WordPress, pour ne pas placer la pellicule (nav) dans un <p>.
    return do_shortcode(shortcode_unautop($html));
}, 10, 2);
add_filter('render_block_core/column', function (string $html, array $block): string {
    if (shortcode_exists('planche_contact')) return $html;
    return str_contains(' ' . ($block['attrs']['className'] ?? '') . ' ', ' footer-partners ') ? '' : $html;
}, 10, 2);

// Recherche : 9 résultats par page, soit trois rangées complètes sur la
// grille de trois colonnes (patterns/template-search.php). Le réglage général
// « articles par page » (8) reste valable ailleurs : les archives, sur deux
// colonnes, y gardent quatre rangées complètes.
add_action('pre_get_posts', function (\WP_Query $query): void {
    if (!is_admin() && $query->is_main_query() && $query->is_search()) {
        $query->set('posts_per_page', 9);
    }
});

add_filter('body_class', function (array $classes): array {
    if (is_singular('post') && !post_gallery_blocks((int) get_queried_object_id())) {
        $classes[] = 'sp-article-sans-galerie';
    }
    return $classes;
});

// ─────────────────────────────────────────────
// 4. READING TIME
// ─────────────────────────────────────────────
function reading_time(int $post_id = 0): string {
    $post_id   = $post_id ?: get_the_ID();
    $content   = get_post_field('post_content', $post_id);
    $word_count = str_word_count(wp_strip_all_tags($content));
    $minutes   = max(1, (int) round($word_count / 200));

    return sprintf(
        /* translators: %d: minutes */
        _n('%d min read', '%d min read', $minutes, 'spiphoto-fse'),
        $minutes
    );
}

// ─────────────────────────────────────────────
// 5. BREADCRUMBS (no plugin dependency)
// ─────────────────────────────────────────────
function breadcrumbs(): void {
    if (is_front_page()) return;

    $separator = '<span class="breadcrumb-sep" aria-hidden="true">›</span>';
    $output    = '<nav class="breadcrumbs" aria-label="' . esc_attr__('Breadcrumb', 'spiphoto-fse') . '">';
    $output   .= '<ol class="breadcrumb-list" itemscope itemtype="https://schema.org/BreadcrumbList">';

    $pos = 1;

    // Home.
    $output .= '<li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
    $output .= '<a href="' . esc_url(home_url('/')) . '" itemprop="item"><span itemprop="name">' . __('Home', 'spiphoto-fse') . '</span></a>';
    $output .= '<meta itemprop="position" content="' . $pos++ . '">';
    $output .= '</li>';

    if (is_category()) {
        $output .= $separator;
        $output .= '<li class="breadcrumb-item current" aria-current="page" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
        $output .= '<span itemprop="name">' . single_cat_title('', false) . '</span>';
        $output .= '<meta itemprop="position" content="' . $pos . '">';
        $output .= '</li>';
    } elseif (is_tag()) {
        $output .= $separator;
        $output .= '<li class="breadcrumb-item current" aria-current="page">';
        $output .= '<span>' . single_tag_title('', false) . '</span>';
        $output .= '</li>';
    } elseif (is_search()) {
        $output .= $separator;
        $output .= '<li class="breadcrumb-item current" aria-current="page">';
        $output .= '<span>' . sprintf(__('Search: %s', 'spiphoto-fse'), get_search_query()) . '</span>';
        $output .= '</li>';
    } elseif (is_singular()) {
        $post = get_post();

        if ('post' === get_post_type()) {
            $cats = get_the_category($post->ID);
            if ($cats) {
                $output .= $separator;
                $output .= '<li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
                $output .= '<a href="' . esc_url(get_category_link($cats[0]->term_id)) . '" itemprop="item"><span itemprop="name">' . esc_html($cats[0]->name) . '</span></a>';
                $output .= '<meta itemprop="position" content="' . $pos++ . '">';
                $output .= '</li>';
            }
        }

        $output .= $separator;
        $output .= '<li class="breadcrumb-item current" aria-current="page" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
        $output .= '<span itemprop="name">' . esc_html(get_the_title($post->ID)) . '</span>';
        $output .= '<meta itemprop="position" content="' . $pos . '">';
        $output .= '</li>';
    }

    $output .= '</ol></nav>';
    echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

// ─────────────────────────────────────────────
// 6. CUSTOM BLOCK STYLES
// ─────────────────────────────────────────────
// Retires le 24/10/2026 : image 'rounded' et separator 'dots' doublonnaient les
// styles natifs de WordPress (memes noms, CSS fourni par le coeur) ; image
// 'frame', group 'glass' et heading 'section-label' n'avaient aucun CSS.
// Chaque style ci-dessous a ses regles dans style.css (section STYLES DE BLOC).
function register_block_styles(): void {
    $styles = [
        ['core/button',    'outline',      __('Outline',      'spiphoto-fse')],
        ['core/button',    'ghost',        __('Ghost',        'spiphoto-fse')],
        ['core/image',     'shadow',       __('Shadow',       'spiphoto-fse')],
        ['core/group',     'card',         __('Card',         'spiphoto-fse')],
        ['core/quote',     'pull-quote',   __('Pull Quote',   'spiphoto-fse')],
        ['core/list',      'check-list',   __('Check List',   'spiphoto-fse')],
    ];

    foreach ($styles as [$block, $name, $label]) {
        register_block_style($block, ['name' => $name, 'label' => $label]);
    }
}
add_action('init', __NAMESPACE__ . '\\register_block_styles');

// ─────────────────────────────────────────────
// 7. CUSTOM BLOCK PATTERNS
// ─────────────────────────────────────────────
// Les compositions sont dans patterns/ (une par fichier, chargees par WordPress).
// Categorie 'spiphoto-fse-cta' retiree le 24/10/2026 : sa seule composition
// (Rejoindre le club) a ete supprimee, et une categorie vide ne sert a rien.
function register_pattern_categories(): void {
    register_block_pattern_category('spiphoto-fse-headers',  ['label' => __('SPIPHOTO – Headers', 'spiphoto-fse')]);
    register_block_pattern_category('spiphoto-fse-sections', ['label' => __('SPIPHOTO – Sections', 'spiphoto-fse')]);
    register_block_pattern_category('spiphoto-fse-posts',    ['label' => __('SPIPHOTO – Posts', 'spiphoto-fse')]);
}
add_action('init', __NAMESPACE__ . '\\register_pattern_categories');

// ─────────────────────────────────────────────
// 8. CUSTOM BLOCK VARIATIONS
// ─────────────────────────────────────────────
// Retire le 21/10/2026 : assets/js/block-variations.js n'a jamais existe,
// l'enqueue provoquait un 404 a chaque ouverture de l'editeur.
// Pour reactiver : creer le fichier puis restaurer l'enqueue ci-dessous.

// ─────────────────────────────────────────────
// 9. READING PROGRESS (inject HTML)
// ─────────────────────────────────────────────
function inject_ui_elements(): void {
    // Back to top + reading progress (only on front end).
    if (is_admin()) return;
    echo '<div class="reading-progress-bar" id="readingProgress" role="progressbar" aria-label="' . esc_attr__('Reading progress', 'spiphoto-fse') . '" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"></div>';
    echo '<button class="back-to-top" id="backToTop" aria-label="' . esc_attr__('Back to top', 'spiphoto-fse') . '">↑</button>';
    echo '<div class="search-overlay" id="searchOverlay" role="dialog" aria-modal="true" aria-label="' . esc_attr__('Search', 'spiphoto-fse') . '">
        <div class="search-overlay-inner">
            ' . get_search_form(false) . '
        </div>
        <button class="search-overlay-close" id="searchOverlayClose" aria-label="' . esc_attr__('Close search', 'spiphoto-fse') . '">✕</button>
    </div>';
}
add_action('wp_footer', __NAMESPACE__ . '\\inject_ui_elements');

// ─────────────────────────────────────────────
// 10. PERFORMANCE
// ─────────────────────────────────────────────

// Émojis, liens oEmbed, wlwmanifest, RSD et en-têtes de sécurité : retirés du
// thème en 1.8.0 (une extension doit s'en charger ; pour spiphoto.fr,
// l'extension SPIPHOTO Site). Le JSON-LD Article aussi : SEO Engine le produit.

// Resource hints.
// Resource hints Google Fonts retires le 21/10/2026 : polices servies localement.

// Preload des deux polices critiques pour le LCP (latin uniquement).
// L'attribut crossorigin est obligatoire : les requetes de polices sont en mode
// CORS, sans lui le navigateur telechargerait le fichier deux fois.
function preload_critical_fonts(): void {
    $fonts = [
        'playfair-normal-latin.woff2',
        'source-serif-normal-latin.woff2',
    ];
    foreach ($fonts as $font) {
        printf(
            '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
            esc_url(get_template_directory_uri() . '/assets/fonts/' . $font)
        );
    }
}
add_action('wp_head', __NAMESPACE__ . '\\preload_critical_fonts', 2);

// ─────────────────────────────────────────────
// 12. EXCERPT LENGTH
// ─────────────────────────────────────────────
function excerpt_length(): int {
    return 25;
}
add_filter('excerpt_length', __NAMESPACE__ . '\\excerpt_length');

function excerpt_more(string $more): string {
    return '…';
}
add_filter('excerpt_more', __NAMESPACE__ . '\\excerpt_more');

// Section 14 (AJAX load more) retiree le 21/10/2026 : aucun bouton
// [data-action="load-more"] n'existait dans les templates ni en base,
// et template-parts/ etait absent. Utiliser le bloc Requete + Pagination.
