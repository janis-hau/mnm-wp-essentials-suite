<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$languages = $root . DIRECTORY_SEPARATOR . 'languages';
$domain = 'mnm-wp-essentials-suite';

$main_source = file_get_contents($root . DIRECTORY_SEPARATOR . 'mnm-wp-essentials-suite.php');
preg_match('/^\s*\*\s*Description:\s*(.+)$/m', $main_source, $description_match);
$plugin_description = trim($description_match[1] ?? '');

$de = [
    'MNM WP Essentials Suite' => 'MNM WP Essentials Suite',
    'Block External Connections' => 'Externe Verbindungen blockieren',
    'Enable to block external connections.' => 'Aktivieren, um externe Verbindungen zu blockieren.',
    'Enable' => 'Aktivieren',
    'Whitelist (one host per line)' => 'Positivliste (ein Host pro Zeile)',
    'Hosts that should not be blocked.' => 'Hosts, die nicht blockiert werden sollen.',
    'Block XML-RPC' => 'XML-RPC blockieren',
    'Disables the XML-RPC interface.' => 'Deaktiviert die XML-RPC-Schnittstelle.',
    'Add the following code to .htaccess to block direct XML-RPC access:' => 'Füge den folgenden Code zur .htaccess hinzu, um direkten XML-RPC-Zugriff zu blockieren:',
    'Restrict REST API Users' => 'REST-API-Benutzer beschränken',
    'Hides WordPress REST user endpoints from unauthenticated visitors to reduce user enumeration.' => 'Blendet WordPress-REST-Benutzerendpunkte für nicht angemeldete Besucher aus, um Benutzeraufzählung zu erschweren.',
    'Return the default REST no-route response for /wp/v2/users requests unless the visitor is logged in.' => 'Gibt für /wp/v2/users die standardmäßige REST-Antwort „Route nicht gefunden“ zurück, solange der Besucher nicht angemeldet ist.',
    'Disable WP Embed Scripts' => 'WP-Embed-Skripte deaktivieren',
    'Disables WP Embed Scripts to improve performance and security.' => 'Deaktiviert WP-Embed-Skripte, um Leistung und Sicherheit zu verbessern.',
    'HTML Compression' => 'HTML-Komprimierung',
    'Enables HTML compression.' => 'Aktiviert die HTML-Komprimierung.',
    'Enables compression of the HTML output.' => 'Aktiviert die Komprimierung der HTML-Ausgabe.',
    'Keep whitespace between tags' => 'Leerraum zwischen Tags beibehalten',
    'Keeps whitespace between HTML tags.' => 'Behält Leerraum zwischen HTML-Tags bei.',
    'Remove comments' => 'Kommentare entfernen',
    'Removes HTML comments.' => 'Entfernt HTML-Kommentare.',
    'Add info comment' => 'Info-Kommentar hinzufügen',
    'Adds compression information at the end of the HTML output.' => 'Fügt am Ende der HTML-Ausgabe Informationen zur Komprimierung hinzu.',
    'Remove Emoji Scripts' => 'Emoji-Skripte entfernen',
    'Removes emoji scripts and styles from the frontend and admin area.' => 'Entfernt Emoji-Skripte und -Styles aus Frontend und Administrationsbereich.',
    'Remove Inline Comment Styles' => 'Inline-Kommentar-Styles entfernen',
    'Removes inline styles added by the recent comments widget.' => 'Entfernt Inline-Styles des Widgets für aktuelle Kommentare.',
    'Disable Responsive Images' => 'Responsive Bilder deaktivieren',
    'Disables automatic srcset and sizes attributes for content images.' => 'Deaktiviert automatische srcset- und sizes-Attribute für Inhaltsbilder.',
    'Disable RSS Feeds' => 'RSS-Feeds deaktivieren',
    'Control the availability of RSS feeds on your website.' => 'Steuert die Verfügbarkeit von RSS-Feeds auf deiner Website.',
    'Disable Message' => 'Hinweis bei deaktiviertem Feed',
    'Custom message shown when a disabled feed is requested.' => 'Eigener Hinweis, der beim Aufruf eines deaktivierten Feeds angezeigt wird.',
    'Feed not available. Please visit the homepage.' => 'Feed nicht verfügbar. Bitte besuche die Startseite.',
    'Standard Feed' => 'Standard-Feed',
    'RDF Feed' => 'RDF-Feed',
    'RSS Feed' => 'RSS-Feed',
    'RSS2 Feed' => 'RSS2-Feed',
    'Atom Feed' => 'Atom-Feed',
    'RSS2 Comment Feed' => 'RSS2-Kommentar-Feed',
    'Atom Comment Feed' => 'Atom-Kommentar-Feed',
    'Configure Heartbeat API' => 'Heartbeat-API konfigurieren',
    'Adjust the settings of the Heartbeat API.' => 'Passt die Einstellungen der Heartbeat-API an.',
    'Heartbeat Frequency' => 'Heartbeat-Intervall',
    'Set the Heartbeat API interval in seconds.' => 'Legt das Intervall der Heartbeat-API in Sekunden fest.',
    'Disable on specific pages' => 'Auf bestimmten Seiten deaktivieren',
    'Disable the Heartbeat API except while editing posts and pages.' => 'Deaktiviert die Heartbeat-API außer beim Bearbeiten von Beiträgen und Seiten.',
    'Tidy Up WordPress Head' => 'WordPress-Head aufräumen',
    'Select which elements should be removed from the WordPress head section.' => 'Wähle aus, welche Elemente aus dem WordPress-Head entfernt werden sollen.',
    'Remove RSD Links' => 'RSD-Links entfernen',
    'Removes the Really Simple Discovery link.' => 'Entfernt den Really-Simple-Discovery-Link.',
    'Remove WordPress Version' => 'WordPress-Version entfernen',
    'Removes the WordPress version meta tag.' => 'Entfernt den Meta-Tag mit der WordPress-Version.',
    'Remove Index Relationship Link' => 'Index-Beziehungslink entfernen',
    'Removes the index relationship link.' => 'Entfernt den Index-Beziehungslink.',
    'Remove WLW Manifest Link' => 'WLW-Manifest-Link entfernen',
    'Removes the Windows Live Writer manifest link.' => 'Entfernt den Manifest-Link für Windows Live Writer.',
    'Remove Feed Links' => 'Feed-Links entfernen',
    'Removes the general feed links.' => 'Entfernt die allgemeinen Feed-Links.',
    'Remove Extra Feed Links' => 'Zusätzliche Feed-Links entfernen',
    'Removes extra feed links for categories, tags, and other archives.' => 'Entfernt zusätzliche Feed-Links für Kategorien, Schlagwörter und andere Archive.',
    'Remove Parent Post Relationship Links' => 'Beziehungslinks zum übergeordneten Beitrag entfernen',
    'Removes parent post relationship links.' => 'Entfernt Beziehungslinks zum übergeordneten Beitrag.',
    'Remove Start Post Relationship Links' => 'Beziehungslinks zum Startbeitrag entfernen',
    'Removes start post relationship links.' => 'Entfernt Beziehungslinks zum Startbeitrag.',
    'Remove Previous/Next Post Relationship Links' => 'Beziehungslinks zu vorherigen/nächsten Beiträgen entfernen',
    'Removes links to previous and next posts.' => 'Entfernt Links zu vorherigen und nächsten Beiträgen.',
    'Remove WordPress Shortlink' => 'WordPress-Shortlink entfernen',
    'Removes the WordPress shortlink from the head section.' => 'Entfernt den WordPress-Shortlink aus dem Head-Bereich.',
    'This request was blocked.' => 'Diese Anfrage wurde blockiert.',
    '<!-- HTML Minify | https://my-new.me | Size reduced by %1$s%% | From %2$d bytes to %3$d bytes -->' => '<!-- HTML-Minify | https://my-new.me | Größe um %1$s%% reduziert | Von %2$d auf %3$d Bytes -->',
    'Main Page' => 'Hauptseite',
    'You do not have permission to access this page.' => 'Du hast keine Berechtigung, diese Seite aufzurufen.',
    'Settings saved.' => 'Einstellungen gespeichert.',
    'Save Settings' => 'Einstellungen speichern',
    'You do not have permission to perform this action.' => 'Du hast keine Berechtigung, diese Aktion auszuführen.',
    'MNM Example Template' => 'MNM-Beispieltemplate',
];

$ru = [
    'MNM WP Essentials Suite' => 'MNM WP Essentials Suite',
    'Block External Connections' => 'Блокировать внешние подключения',
    'Enable to block external connections.' => 'Включите, чтобы блокировать внешние подключения.',
    'Enable' => 'Включить',
    'Whitelist (one host per line)' => 'Белый список (один хост в строке)',
    'Hosts that should not be blocked.' => 'Хосты, которые не следует блокировать.',
    'Block XML-RPC' => 'Блокировать XML-RPC',
    'Disables the XML-RPC interface.' => 'Отключает интерфейс XML-RPC.',
    'Add the following code to .htaccess to block direct XML-RPC access:' => 'Добавьте следующий код в .htaccess, чтобы заблокировать прямой доступ к XML-RPC:',
    'Restrict REST API Users' => 'Ограничить пользователей REST API',
    'Hides WordPress REST user endpoints from unauthenticated visitors to reduce user enumeration.' => 'Скрывает пользовательские конечные точки WordPress REST от неавторизованных посетителей, чтобы затруднить перебор пользователей.',
    'Return the default REST no-route response for /wp/v2/users requests unless the visitor is logged in.' => 'Возвращает стандартный ответ REST об отсутствии маршрута для запросов /wp/v2/users, если посетитель не авторизован.',
    'Disable WP Embed Scripts' => 'Отключить скрипты WP Embed',
    'Disables WP Embed Scripts to improve performance and security.' => 'Отключает скрипты WP Embed для повышения производительности и безопасности.',
    'HTML Compression' => 'Сжатие HTML',
    'Enables HTML compression.' => 'Включает сжатие HTML.',
    'Enables compression of the HTML output.' => 'Включает сжатие HTML-вывода.',
    'Keep whitespace between tags' => 'Сохранять пробелы между тегами',
    'Keeps whitespace between HTML tags.' => 'Сохраняет пробелы между HTML-тегами.',
    'Remove comments' => 'Удалять комментарии',
    'Removes HTML comments.' => 'Удаляет HTML-комментарии.',
    'Add info comment' => 'Добавлять информационный комментарий',
    'Adds compression information at the end of the HTML output.' => 'Добавляет сведения о сжатии в конец HTML-вывода.',
    'Remove Emoji Scripts' => 'Удалить скрипты эмодзи',
    'Removes emoji scripts and styles from the frontend and admin area.' => 'Удаляет скрипты и стили эмодзи из публичной и административной частей.',
    'Remove Inline Comment Styles' => 'Удалить встроенные стили комментариев',
    'Removes inline styles added by the recent comments widget.' => 'Удаляет встроенные стили, добавленные виджетом последних комментариев.',
    'Disable Responsive Images' => 'Отключить адаптивные изображения',
    'Disables automatic srcset and sizes attributes for content images.' => 'Отключает автоматические атрибуты srcset и sizes для изображений в содержимом.',
    'Disable RSS Feeds' => 'Отключить RSS-ленты',
    'Control the availability of RSS feeds on your website.' => 'Управляет доступностью RSS-лент на сайте.',
    'Disable Message' => 'Сообщение об отключении',
    'Custom message shown when a disabled feed is requested.' => 'Пользовательское сообщение при запросе отключённой ленты.',
    'Feed not available. Please visit the homepage.' => 'Лента недоступна. Перейдите на главную страницу.',
    'Standard Feed' => 'Стандартная лента',
    'RDF Feed' => 'Лента RDF',
    'RSS Feed' => 'Лента RSS',
    'RSS2 Feed' => 'Лента RSS2',
    'Atom Feed' => 'Лента Atom',
    'RSS2 Comment Feed' => 'Лента комментариев RSS2',
    'Atom Comment Feed' => 'Лента комментариев Atom',
    'Configure Heartbeat API' => 'Настроить Heartbeat API',
    'Adjust the settings of the Heartbeat API.' => 'Изменяет параметры Heartbeat API.',
    'Heartbeat Frequency' => 'Интервал Heartbeat',
    'Set the Heartbeat API interval in seconds.' => 'Задаёт интервал Heartbeat API в секундах.',
    'Disable on specific pages' => 'Отключить на определённых страницах',
    'Disable the Heartbeat API except while editing posts and pages.' => 'Отключает Heartbeat API, кроме режима редактирования записей и страниц.',
    'Tidy Up WordPress Head' => 'Очистить секцию head WordPress',
    'Select which elements should be removed from the WordPress head section.' => 'Выберите элементы, которые нужно удалить из секции head WordPress.',
    'Remove RSD Links' => 'Удалить ссылки RSD',
    'Removes the Really Simple Discovery link.' => 'Удаляет ссылку Really Simple Discovery.',
    'Remove WordPress Version' => 'Удалить версию WordPress',
    'Removes the WordPress version meta tag.' => 'Удаляет метатег с версией WordPress.',
    'Remove Index Relationship Link' => 'Удалить ссылку отношения index',
    'Removes the index relationship link.' => 'Удаляет ссылку отношения index.',
    'Remove WLW Manifest Link' => 'Удалить ссылку манифеста WLW',
    'Removes the Windows Live Writer manifest link.' => 'Удаляет ссылку манифеста Windows Live Writer.',
    'Remove Feed Links' => 'Удалить ссылки лент',
    'Removes the general feed links.' => 'Удаляет общие ссылки лент.',
    'Remove Extra Feed Links' => 'Удалить дополнительные ссылки лент',
    'Removes extra feed links for categories, tags, and other archives.' => 'Удаляет дополнительные ссылки лент для рубрик, меток и других архивов.',
    'Remove Parent Post Relationship Links' => 'Удалить ссылки на родительскую запись',
    'Removes parent post relationship links.' => 'Удаляет ссылки отношения к родительской записи.',
    'Remove Start Post Relationship Links' => 'Удалить ссылки на начальную запись',
    'Removes start post relationship links.' => 'Удаляет ссылки отношения к начальной записи.',
    'Remove Previous/Next Post Relationship Links' => 'Удалить ссылки на предыдущую/следующую запись',
    'Removes links to previous and next posts.' => 'Удаляет ссылки на предыдущую и следующую записи.',
    'Remove WordPress Shortlink' => 'Удалить короткую ссылку WordPress',
    'Removes the WordPress shortlink from the head section.' => 'Удаляет короткую ссылку WordPress из секции head.',
    'This request was blocked.' => 'Этот запрос был заблокирован.',
    '<!-- HTML Minify | https://my-new.me | Size reduced by %1$s%% | From %2$d bytes to %3$d bytes -->' => '<!-- HTML Minify | https://my-new.me | Размер уменьшен на %1$s%% | С %2$d до %3$d байт -->',
    'Main Page' => 'Главная страница',
    'You do not have permission to access this page.' => 'У вас нет прав для доступа к этой странице.',
    'Settings saved.' => 'Настройки сохранены.',
    'Save Settings' => 'Сохранить настройки',
    'You do not have permission to perform this action.' => 'У вас нет прав для выполнения этого действия.',
    'MNM Example Template' => 'Пример шаблона MNM',
];

if ($plugin_description === '') {
    fwrite(STDERR, "Plugin description could not be extracted.\n");
    exit(1);
}
$de[$plugin_description] = 'Die MNM WP Essentials Suite verbessert die Leistung und Sicherheit von WordPress-Websites mit Optimierungen und Werkzeugen für eine übersichtliche Website-Verwaltung. Alle Einstellungen lassen sich bequem über eine eigene Administrationsseite anpassen.';
$ru[$plugin_description] = 'MNM WP Essentials Suite повышает производительность и безопасность сайтов WordPress с помощью набора оптимизаций и инструментов для удобного управления. Все параметры можно настроить на отдельной странице администрирования.';

function mnmwpes_po_escape(string $value): string
{
    return str_replace(["\\", '"', "\n", "\r", "\t"], ["\\\\", '\\"', '\\n', '\\r', '\\t'], $value);
}

function mnmwpes_metadata(string $language): string
{
    $plural_forms = $language === 'ru_RU'
        ? 'nplurals=3; plural=(n%10==1 && n%100!=11 ? 0 : n%10>=2 && n%10<=4 && (n%100<10 || n%100>=20) ? 1 : 2);'
        : 'nplurals=2; plural=(n != 1);';

    return "Project-Id-Version: MNM WP Essentials Suite 1.0.2\n"
        . "Report-Msgid-Bugs-To: \n"
        . "POT-Creation-Date: 2026-08-13 00:00+0000\n"
        . "PO-Revision-Date: 2026-08-13 00:00+0000\n"
        . "Language: {$language}\n"
        . "MIME-Version: 1.0\n"
        . "Content-Type: text/plain; charset=UTF-8\n"
        . "Content-Transfer-Encoding: 8bit\n"
        . "Plural-Forms: {$plural_forms}\n";
}

function mnmwpes_po_document(array $translations, string $language, bool $template = false): string
{
    $metadata = $template ? mnmwpes_metadata('') : mnmwpes_metadata($language);
    $output = "msgid \"\"\nmsgstr \"\"\n";
    foreach (explode("\n", $metadata) as $line) {
        if ($line !== '') {
            $output .= '"' . mnmwpes_po_escape($line . "\n") . "\"\n";
        }
    }
    $output .= "\n";

    foreach ($translations as $msgid => $msgstr) {
        $output .= 'msgid "' . mnmwpes_po_escape($msgid) . "\"\n";
        $output .= 'msgstr "' . mnmwpes_po_escape($template ? '' : $msgstr) . "\"\n\n";
    }
    return rtrim($output) . "\n";
}

function mnmwpes_compile_mo(array $translations, string $metadata): string
{
    $entries = ['' => $metadata] + $translations;
    ksort($entries, SORT_STRING);

    $count = count($entries);
    $original_table_offset = 28;
    $translation_table_offset = $original_table_offset + ($count * 8);
    $string_offset = $translation_table_offset + ($count * 8);
    $originals = '';
    $translated = '';
    $original_table = '';
    $translation_table = '';

    foreach (array_keys($entries) as $msgid) {
        $original_table .= pack('VV', strlen($msgid), $string_offset + strlen($originals));
        $originals .= $msgid . "\0";
    }
    $translation_offset = $string_offset + strlen($originals);
    foreach ($entries as $msgstr) {
        $translation_table .= pack('VV', strlen($msgstr), $translation_offset + strlen($translated));
        $translated .= $msgstr . "\0";
    }

    return pack('V7', 0x950412de, 0, $count, $original_table_offset, $translation_table_offset, 0, $string_offset)
        . $original_table
        . $translation_table
        . $originals
        . $translated;
}

function mnmwpes_extracted_msgids(string $root, string $domain): array
{
    $msgids = [];
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
    foreach ($iterator as $file) {
        $path = $file->getPathname();
        if (
            !$file->isFile()
            || $file->getExtension() !== 'php'
            || strpos($path, DIRECTORY_SEPARATOR . 'tests' . DIRECTORY_SEPARATOR) !== false
            || strpos($path, DIRECTORY_SEPARATOR . 'tools' . DIRECTORY_SEPARATOR) !== false
        ) {
            continue;
        }
        $source = file_get_contents($path);
        $pattern = '/(?:__|esc_html__)\(\s*([\'\"])((?:\\\\.|(?!\1).)*)\1\s*,\s*[\'\"]' . preg_quote($domain, '/') . '[\'\"]\s*\)/s';
        preg_match_all($pattern, $source, $matches);
        foreach ($matches[2] as $msgid) {
            $msgids[stripcslashes($msgid)] = true;
        }
    }
    return array_keys($msgids);
}

if (array_keys($de) !== array_keys($ru)) {
    fwrite(STDERR, "Translation maps do not contain the same source strings.\n");
    exit(1);
}

foreach (mnmwpes_extracted_msgids($root, $domain) as $msgid) {
    if (!isset($de[$msgid]) || $de[$msgid] === '' || !isset($ru[$msgid]) || $ru[$msgid] === '') {
        fwrite(STDERR, "Missing translation for: {$msgid}\n");
        exit(1);
    }
}

$extracted_msgids = mnmwpes_extracted_msgids($root, $domain);
$catalog_only_msgids = array_diff(array_keys($de), array_merge($extracted_msgids, [$plugin_description]));
if ($catalog_only_msgids !== []) {
    fwrite(STDERR, "Catalog contains obsolete source strings: " . implode(', ', $catalog_only_msgids) . "\n");
    exit(1);
}

ksort($de, SORT_STRING);
ksort($ru, SORT_STRING);
file_put_contents($languages . DIRECTORY_SEPARATOR . $domain . '.pot', mnmwpes_po_document($de, '', true));
file_put_contents($languages . DIRECTORY_SEPARATOR . $domain . '-de_DE.po', mnmwpes_po_document($de, 'de_DE'));
file_put_contents($languages . DIRECTORY_SEPARATOR . $domain . '-ru_RU.po', mnmwpes_po_document($ru, 'ru_RU'));
file_put_contents($languages . DIRECTORY_SEPARATOR . $domain . '-de_DE.mo', mnmwpes_compile_mo($de, mnmwpes_metadata('de_DE')));
file_put_contents($languages . DIRECTORY_SEPARATOR . $domain . '-ru_RU.mo', mnmwpes_compile_mo($ru, mnmwpes_metadata('ru_RU')));

fwrite(STDOUT, "Built {$domain} catalogs for de_DE and ru_RU.\n");
