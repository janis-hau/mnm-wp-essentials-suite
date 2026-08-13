<?php

declare(strict_types=1);

define('WPINC', 'wp-includes');
define('ABSPATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);
define('ARRAY_A', 'ARRAY_A');

$GLOBALS['mnm_test_actions'] = [];
$GLOBALS['mnm_test_filters'] = [];
$GLOBALS['mnm_test_activation_hooks'] = [];
$GLOBALS['mnm_test_removed_actions'] = [];
$GLOBALS['mnm_test_removed_filters'] = [];
$GLOBALS['mnm_test_enqueued_scripts'] = [];
$GLOBALS['mnm_test_enqueued_styles'] = [];
$GLOBALS['mnm_test_deregistered_scripts'] = [];
$GLOBALS['mnm_test_feature_rows'] = [];
$GLOBALS['mnm_test_logged_in'] = false;
$GLOBALS['mnm_test_db_delta_queries'] = [];
$GLOBALS['mnm_test_textdomains'] = [];
$GLOBALS['mnm_test_translations'] = [];

final class MNM_Test_WPDB
{
    public string $prefix = 'wp_';
    private string $feature_name = '';

    public function prepare(string $query, ...$args): string
    {
        $this->feature_name = (string) end($args);
        return $query;
    }

    public function get_row(string $query, string $output)
    {
        unset($query, $output);
        return $GLOBALS['mnm_test_feature_rows'][$this->feature_name] ?? null;
    }

    public function get_charset_collate(): string
    {
        return 'DEFAULT CHARACTER SET utf8mb4';
    }
}

final class MNM_Test_WP_Die extends RuntimeException
{
}

final class WP_Error
{
    public string $code;
    public string $message;

    public function __construct(string $code, string $message = '')
    {
        $this->code = $code;
        $this->message = $message;
    }
}

$GLOBALS['wpdb'] = new MNM_Test_WPDB();

function get_file_data(string $file, array $headers): array
{
    unset($file, $headers);
    return [
        'Name' => 'MNM WP Essentials Suite',
        'PluginURI' => 'https://example.test/mnm-wp-essentials-suite',
        'Version' => '1.0.2',
        'Description' => 'Test loader data',
        'Author' => 'my-new.me',
        'AuthorURI' => 'https://example.test',
        'TextDomain' => 'mnm-wp-essentials-suite',
        'DomainPath' => '/languages',
        'Network' => '',
        'namespace' => 'mnmwpes',
    ];
}

function plugin_dir_path(string $file): string
{
    return rtrim(dirname($file), '\\/') . DIRECTORY_SEPARATOR;
}

function plugin_dir_url(string $file): string
{
    unset($file);
    return 'https://example.test/wp-content/plugins/mnm-wp-essentials-suite/';
}

function plugin_basename(string $file): string
{
    return 'mnm-wp-essentials-suite/' . basename($file);
}

function load_plugin_textdomain(string $domain, bool $deprecated = false, string $path = ''): bool
{
    $GLOBALS['mnm_test_textdomains'][] = compact('domain', 'deprecated', 'path');
    return true;
}

function admin_url(string $path = ''): string
{
    return 'https://example.test/wp-admin/' . ltrim($path, '/');
}

function __(string $text, ?string $domain = null): string
{
    $GLOBALS['mnm_test_translations'][] = compact('text', 'domain');
    return $text;
}

function esc_html__(string $text, ?string $domain = null): string
{
    return __($text, $domain);
}

function maybe_unserialize($value)
{
    if (!is_string($value)) {
        return $value;
    }

    $unserialized = @unserialize($value);
    return $unserialized === false && $value !== 'b:0;' ? $value : $unserialized;
}

function add_action(string $hook, $callback, int $priority = 10, int $accepted_args = 1): void
{
    $GLOBALS['mnm_test_actions'][] = compact('hook', 'callback', 'priority', 'accepted_args');
}

function add_filter(string $hook, $callback, int $priority = 10, int $accepted_args = 1): void
{
    $GLOBALS['mnm_test_filters'][] = compact('hook', 'callback', 'priority', 'accepted_args');
}

function remove_action(string $hook, $callback, int $priority = 10): void
{
    $GLOBALS['mnm_test_removed_actions'][] = compact('hook', 'callback', 'priority');
}

function remove_filter(string $hook, $callback, int $priority = 10): void
{
    $GLOBALS['mnm_test_removed_filters'][] = compact('hook', 'callback', 'priority');
}

function register_activation_hook(string $file, $callback): void
{
    $GLOBALS['mnm_test_activation_hooks'][] = compact('file', 'callback');
}

function dbDelta(string $query): void
{
    $GLOBALS['mnm_test_db_delta_queries'][] = $query;
}

function is_user_logged_in(): bool
{
    return $GLOBALS['mnm_test_logged_in'];
}

function is_admin(): bool
{
    return false;
}

function wp_parse_url(string $url, int $component = -1)
{
    return parse_url($url, $component);
}

function wp_enqueue_script(string $handle, string $src = ''): void
{
    $GLOBALS['mnm_test_enqueued_scripts'][$handle] = $src;
}

function wp_enqueue_style(string $handle, string $src = ''): void
{
    $GLOBALS['mnm_test_enqueued_styles'][$handle] = $src;
}

function wp_localize_script(string $handle, string $name, array $data): void
{
    unset($handle, $name, $data);
}

function wp_deregister_script(string $handle): void
{
    $GLOBALS['mnm_test_deregistered_scripts'][] = $handle;
}

function wp_die(string $message): void
{
    throw new MNM_Test_WP_Die($message);
}

function mnm_test_assert(bool $condition, string $message): void
{
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

function mnm_test_has_hook(array $hooks, string $hook, string $callback, int $priority): bool
{
    foreach ($hooks as $registration) {
        if (
            $registration['hook'] === $hook
            && $registration['callback'] === $callback
            && $registration['priority'] === $priority
        ) {
            return true;
        }
    }

    return false;
}

function mnm_test_find_hook(array $hooks, string $hook, int $priority)
{
    foreach (array_reverse($hooks) as $registration) {
        if ($registration['hook'] === $hook && $registration['priority'] === $priority) {
            return $registration['callback'];
        }
    }

    return null;
}

function mnm_test_po_entries(string $file): array
{
    $contents = file_get_contents($file);
    preg_match_all('/^msgid "((?:\\\\.|[^"])*)"\Rmsgstr "((?:\\\\.|[^"])*)"/m', $contents, $matches, PREG_SET_ORDER);

    $entries = [];
    foreach ($matches as $match) {
        $msgid = stripcslashes($match[1]);
        if ($msgid !== '') {
            $entries[$msgid] = stripcslashes($match[2]);
        }
    }
    return $entries;
}

function mnm_test_load_plugin_in_activation_scope(): void
{
    require dirname(__DIR__) . '/mnm-wp-essentials-suite.php';
}

mnm_test_load_plugin_in_activation_scope();

$main_file = dirname(__DIR__) . '/mnm-wp-essentials-suite.php';
$main_source = file_get_contents($main_file);
mnm_test_assert(strpos($main_source, 'Text Domain: mnm-wp-essentials-suite') !== false, 'The plugin header must use the canonical text domain.');
mnm_test_assert(strpos($main_source, 'Domain Path: /languages') !== false, 'The plugin header must declare the languages directory.');
mnm_test_assert(defined('MNMWPES_PATH'), 'The main loader must define MNMWPES_PATH before loading dependent files.');
mnm_test_assert(($GLOBALS['mnm_namespace_function'] ?? null) === 'mnmwpes', 'The namespace must survive WordPress activation-scope loading.');
mnm_test_assert(
    count($GLOBALS['mnm_test_activation_hooks']) === 1
    && basename($GLOBALS['mnm_test_activation_hooks'][0]['file']) === 'mnm-wp-essentials-suite.php'
    && $GLOBALS['mnm_test_activation_hooks'][0]['callback'] === 'mnm_create_update_database_tables',
    'The database installer must be registered from the main plugin file.'
);
mnm_create_update_database_tables();
mnm_test_assert(
    count($GLOBALS['mnm_test_db_delta_queries']) === 1
    && strpos($GLOBALS['mnm_test_db_delta_queries'][0], 'CREATE TABLE wp_mnmwpes_feature_settings') === 0,
    'The activation callback must create the feature settings table from WordPress activation scope.'
);
mnm_test_assert(
    strpos($GLOBALS['mnm_test_db_delta_queries'][0], "\n") !== false
    && strpos($GLOBALS['mnm_test_db_delta_queries'][0], 'PRIMARY KEY  (id)') !== false,
    'The activation schema must use dbDelta-compatible field and primary-key formatting.'
);

mnm_test_assert(
    mnm_test_has_hook($GLOBALS['mnm_test_actions'], 'init', 'mnmwpes_load_textdomain', 10),
    'The translation path must be registered on init.'
);
mnmwpes_load_textdomain();
mnm_test_assert(
    $GLOBALS['mnm_test_textdomains'] === [[
        'domain' => 'mnm-wp-essentials-suite',
        'deprecated' => false,
        'path' => 'mnm-wp-essentials-suite/languages',
    ]],
    'The text domain loader must use the canonical domain and a plugin-relative path.'
);

mnm_test_assert(function_exists('mnm_restrict_rest_api_user_endpoints'), 'The main loader must load the REST user restriction feature.');
mnm_test_assert(
    mnm_test_has_hook($GLOBALS['mnm_test_filters'], 'rest_endpoints', 'mnm_restrict_rest_api_user_endpoints', 100),
    'The REST user restriction must be registered at priority 100.'
);

$endpoints = [
    '/wp/v2/users' => ['collection'],
    '/wp/v2/users/(?P<id>[\\d]+)' => ['item'],
    '/wp/v2/users/me' => ['current-user'],
    '/wp/v2/posts' => ['posts'],
    '/mnm/v1/ping' => ['custom'],
    '/wp/v2/users-meta' => ['prefix-control'],
];

mnm_test_assert(mnm_restrict_rest_api_user_endpoints($endpoints) === $endpoints, 'Missing settings must leave REST routes unchanged.');
$GLOBALS['mnm_test_feature_rows']['restrict_rest_api_users'] = ['is_active' => '0', 'settings' => serialize(['is_active' => '0'])];
mnm_test_assert(mnm_restrict_rest_api_user_endpoints($endpoints) === $endpoints, 'A disabled REST feature must be inert.');
$GLOBALS['mnm_test_feature_rows']['restrict_rest_api_users'] = ['is_active' => '1', 'settings' => serialize(['is_active' => '1'])];
$public_endpoints = mnm_restrict_rest_api_user_endpoints($endpoints);
mnm_test_assert(!isset($public_endpoints['/wp/v2/users']), 'The public user collection route must be removed.');
mnm_test_assert(!isset($public_endpoints['/wp/v2/users/(?P<id>[\\d]+)']), 'Public user item routes must be removed.');
mnm_test_assert(!isset($public_endpoints['/wp/v2/users/me']), 'The public current-user route must be removed.');
mnm_test_assert(isset($public_endpoints['/wp/v2/posts'], $public_endpoints['/mnm/v1/ping'], $public_endpoints['/wp/v2/users-meta']), 'Unrelated REST routes must remain available.');
$GLOBALS['mnm_test_logged_in'] = true;
mnm_test_assert(mnm_restrict_rest_api_user_endpoints($endpoints) === $endpoints, 'Authenticated requests must retain user routes.');
$GLOBALS['mnm_test_logged_in'] = false;

mnm_register_scripts_and_styles();
mnm_test_assert($GLOBALS['mnm_test_enqueued_scripts'] === [], 'The suite must not enqueue global frontend scripts by default.');
mnm_test_assert($GLOBALS['mnm_test_enqueued_styles'] === [], 'The suite must not enqueue global frontend styles by default.');

mnm_test_assert(mnm_test_has_hook($GLOBALS['mnm_test_actions'], 'init', 'mnm_maybe_remove_emoji', 10), 'Emoji removal must be feature-controlled.');
mnm_test_assert(!function_exists('remove_emoji'), 'The suite must not expose the generic remove_emoji function.');
$GLOBALS['mnm_test_feature_rows']['remove_emoji'] = ['is_active' => '0', 'settings' => serialize(['is_active' => '0'])];
mnm_maybe_remove_emoji();
mnm_test_assert($GLOBALS['mnm_test_removed_actions'] === [] && $GLOBALS['mnm_test_removed_filters'] === [], 'Disabled emoji removal must be inert.');
$GLOBALS['mnm_test_feature_rows']['remove_emoji']['is_active'] = '1';
mnm_maybe_remove_emoji();
mnm_test_assert($GLOBALS['mnm_test_removed_actions'] !== [] && $GLOBALS['mnm_test_removed_filters'] !== [], 'Enabled emoji removal must remove WordPress hooks.');

$request_url = 'https://open.tiktokapis.com/v2/post/publish/';
mnm_test_assert(mnm_pre_http_request_block(false, [], $request_url) === false, 'The disabled external request blocker must be inert.');
$GLOBALS['mnm_test_feature_rows']['block_external_connections'] = ['is_active' => '1', 'settings' => serialize(['is_active' => '1', 'whitelist' => ''])];
mnm_test_assert(mnm_pre_http_request_block(false, [], $request_url) instanceof WP_Error, 'An empty active whitelist must block requests.');
$GLOBALS['mnm_test_feature_rows']['block_external_connections']['settings'] = serialize(['is_active' => '1', 'whitelist' => "open.tiktokapis.com\n"]);
mnm_test_assert(mnm_pre_http_request_block(false, [], $request_url) === false, 'An exact whitelisted host must remain reachable.');
mnm_test_assert(mnm_pre_http_request_block(false, [], 'https://api.open.tiktokapis.com/v2/test') === false, 'A whitelisted subdomain must remain reachable.');
mnm_test_assert(mnm_pre_http_request_block(false, [], 'https://open.tiktokapis.com.attacker.test/') instanceof WP_Error, 'A substring hostname must remain blocked.');

$actions_before_feed = count($GLOBALS['mnm_test_actions']);
$GLOBALS['mnm_test_feature_rows']['rss_feed_turn_off'] = [
    'is_active' => '0',
    'settings' => serialize(['disable_message' => '', 'do_feed_rss2' => '1']),
];
$translations_before_feed = count($GLOBALS['mnm_test_translations']);
mnm_configure_feed_settings();
mnm_test_assert(count($GLOBALS['mnm_test_translations']) === $translations_before_feed + 1, 'The RSS fallback must be translated only when its init callback runs.');
mnm_test_assert(mnm_test_has_hook($GLOBALS['mnm_test_actions'], 'init', 'mnm_configure_feed_settings', 20), 'RSS configuration must run after the init textdomain loader.');
$GLOBALS['mnm_test_actions'] = array_slice($GLOBALS['mnm_test_actions'], 0, $actions_before_feed);
$GLOBALS['mnm_test_feature_rows']['rss_feed_turn_off'] = [
    'is_active' => '0',
    'settings' => serialize(['disable_message' => 'Test feed disabled', 'do_feed_rss2' => '1', 'do_feed_atom' => '0']),
];
mnm_configure_feed_settings();
mnm_test_assert(count($GLOBALS['mnm_test_actions']) === $actions_before_feed + 1, 'Nested RSS settings must register only enabled feeds.');
$rss_callback = mnm_test_find_hook($GLOBALS['mnm_test_actions'], 'do_feed_rss2', 1);
try {
    $rss_callback();
    mnm_test_assert(false, 'The disabled RSS callback must stop the request.');
} catch (MNM_Test_WP_Die $exception) {
    mnm_test_assert($exception->getMessage() === 'Test feed disabled', 'The RSS callback must use the configured message.');
}

$GLOBALS['mnm_test_feature_rows']['heartbeat_api'] = [
    'is_active' => '0',
    'settings' => serialize(['heartbeat_frequency' => '30', 'disable_on_pages' => '1']),
];
mnm_configure_heartbeat_api();
mnm_test_assert(mnm_test_has_hook($GLOBALS['mnm_test_actions'], 'init', 'mnm_disable_heartbeat_except_for_post_edit_pages', 10), 'Nested Heartbeat settings must register page control.');
mnm_test_assert(mnm_test_has_hook($GLOBALS['mnm_test_filters'], 'heartbeat_settings', 'mnm_custom_heartbeat_frequency', 10), 'A non-default Heartbeat frequency must register its filter.');
mnm_test_assert(mnm_custom_heartbeat_frequency([])['interval'] === 30, 'Heartbeat frequency must be returned as an integer.');
$GLOBALS['pagenow'] = 'index.php';
mnm_disable_heartbeat_except_for_post_edit_pages();
mnm_test_assert(in_array('heartbeat', $GLOBALS['mnm_test_deregistered_scripts'], true), 'Heartbeat must be disabled outside post editing.');
$deregister_count = count($GLOBALS['mnm_test_deregistered_scripts']);
$GLOBALS['pagenow'] = 'post.php';
mnm_disable_heartbeat_except_for_post_edit_pages();
mnm_test_assert(count($GLOBALS['mnm_test_deregistered_scripts']) === $deregister_count, 'Heartbeat must remain enabled while editing a post.');

$json_ld = '<script type="application/ld+json">{"@context":"https://schema.org","url":"https://urbremen.com/a//b"}</script>';
$preformatted = "<pre>line  1\n line 2</pre>";
$textarea = "<textarea>value  1\n value 2</textarea>";
$styled = "<style>.control::before { content: 'a  b'; }</style>";
$compressed = (string) new MNMWPES_HTML_Compression('<main>  Test </main>' . $json_ld . $preformatted . $textarea . $styled, [
    'is_active' => '1',
    'compress_inline_js' => '1',
    'compress_inline_css' => '1',
    'remove_comments' => '1',
]);
mnm_test_assert(strpos($compressed, $json_ld) !== false, 'Legacy inline-JavaScript settings must not corrupt URLs or JSON-LD.');
mnm_test_assert(strpos($compressed, $preformatted) !== false, 'HTML compression must preserve preformatted content.');
mnm_test_assert(strpos($compressed, $textarea) !== false, 'HTML compression must preserve textarea content.');
mnm_test_assert(strpos($compressed, $styled) !== false, 'Legacy inline-CSS settings must not corrupt CSS strings.');
mnm_test_assert(!class_exists('WP_HTML_Compression', false), 'The suite must not expose the generic WP_HTML_Compression class.');
mnm_test_assert(!function_exists('wp_html_compression_start'), 'The suite must not expose the generic compression bootstrap.');
mnm_test_assert(!function_exists('block_wp_embed'), 'The suite must not expose the generic embed blocker.');
mnm_test_assert(!function_exists('register_plugin_pages'), 'The suite must not expose the generic admin-page registrar.');

$GLOBALS['mnm_test_translations'] = [];
$localized_features = mnm_get_features_settings_structure();
mnmwpes_get_pages_config();
mnmwpes_get_template_config();
foreach ($GLOBALS['mnm_test_translations'] as $translation) {
    mnm_test_assert($translation['domain'] === 'mnm-wp-essentials-suite', 'Every runtime UI string must use the canonical text domain.');
}
mnm_test_assert(count($GLOBALS['mnm_test_translations']) >= 70, 'The localized configuration must expose the complete UI string set.');
mnm_test_assert(
    $localized_features['rss_feed_turn_off']['fields']['disable_message']['default'] === ''
    && $localized_features['rss_feed_turn_off']['fields']['disable_message']['attributes']['placeholder'] === 'Feed not available. Please visit the homepage.',
    'The localized RSS fallback must remain a placeholder and must not be persisted as a locale-specific default.'
);

$languages = dirname(__DIR__) . '/languages';
$pot = $languages . '/mnm-wp-essentials-suite.pot';
$de_po = $languages . '/mnm-wp-essentials-suite-de_DE.po';
$ru_po = $languages . '/mnm-wp-essentials-suite-ru_RU.po';
mnm_test_assert(is_file($pot) && is_file($de_po) && is_file($ru_po), 'POT, German PO, and Russian PO catalogs must exist.');
$pot_entries = mnm_test_po_entries($pot);
$de_entries = mnm_test_po_entries($de_po);
$ru_entries = mnm_test_po_entries($ru_po);
mnm_test_assert(count($pot_entries) >= 70, 'The POT catalog must contain the complete source string set.');
foreach ($pot_entries as $msgid => $_empty_translation) {
    mnm_test_assert(isset($de_entries[$msgid]) && $de_entries[$msgid] !== '', "German translation missing: {$msgid}");
    mnm_test_assert(isset($ru_entries[$msgid]) && $ru_entries[$msgid] !== '', "Russian translation missing: {$msgid}");
}
foreach (['de_DE', 'ru_RU'] as $locale) {
    $mo_file = $languages . '/mnm-wp-essentials-suite-' . $locale . '.mo';
    $mo_header = is_file($mo_file) ? file_get_contents($mo_file, false, null, 0, 28) : '';
    mnm_test_assert(strlen($mo_header) === 28 && substr($mo_header, 0, 4) === "\xDE\x12\x04\x95", "{$locale} MO catalog must be a compiled little-endian GNU MO file.");
    $mo_data = unpack('Vmagic/Vrevision/Vcount/Voriginals/Vtranslations/Vhash_length/Vhash_offset', $mo_header);
    mnm_test_assert($mo_data['count'] === count($pot_entries) + 1, "{$locale} MO catalog must contain every translation plus its metadata header.");
    mnm_test_assert(
        $mo_data['hash_length'] === 0
        && $mo_data['hash_offset'] === $mo_data['translations'] + ($mo_data['count'] * 8),
        "{$locale} MO hash metadata must be accepted by the WordPress POMO loader."
    );

    $pomo_root = dirname(__DIR__, 4) . '/wp-includes/pomo';
    if (is_file($pomo_root . '/mo.php')) {
        require_once $pomo_root . '/translations.php';
        require_once $pomo_root . '/plural-forms.php';
        require_once $pomo_root . '/entry.php';
        require_once $pomo_root . '/streams.php';
        require_once $pomo_root . '/mo.php';
        $mo = new MO();
        mnm_test_assert($mo->import_from_file($mo_file), "{$locale} MO catalog must load through WordPress POMO.");
        $expected = $locale === 'de_DE' ? 'Einstellungen speichern' : 'Сохранить настройки';
        mnm_test_assert($mo->translate('Save Settings') === $expected, "{$locale} MO catalog must return its runtime translation.");
    }
}

fwrite(STDOUT, "PASS: MNM WP Essentials Suite standalone regression\n");
