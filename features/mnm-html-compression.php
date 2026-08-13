<?php

class MNMWPES_HTML_Compression
{
    protected $compress_html;
    protected $keep_whitespaces_between_tags;
    protected $compress_inline_css;
    protected $compress_inline_js;
    protected $remove_comments;
    protected $info_comment;
    protected $html;

    public function __construct($html, $options = [])
    {
        $this->compress_html = $options['is_active'] ?? false;
        $this->compress_inline_css = $options['compress_inline_css'] ?? false;
        $this->compress_inline_js = $options['compress_inline_js'] ?? false;
        $this->remove_comments = $options['remove_comments'] ?? false;
        $this->info_comment = $options['info_comment'] ?? false;
        $this->keep_whitespaces_between_tags = $options['keep_whitespaces_between_tags'] ?? false;
        $this->html = (string) $html;

        if ($this->html !== '') {
            $this->parseHTML($this->html);
        }
    }

    public function __toString()
    {
        return $this->html;
    }

    protected function minifyHTML($html)
    {
        $raw_blocks = [];

        $html = preg_replace_callback(
            '/<(script|style|pre|textarea)\b[^>]*>.*?<\/\1\s*>/is',
            function ($matches) use (&$raw_blocks) {
                $id = uniqid('mnmwpes_raw_', true);
                $raw_blocks[$id] = $matches[0];
                return $id;
            },
            $html
        );

        if ($this->remove_comments) {
            $html = preg_replace('/<!--(?!\s*(?:\[if [^\]]+]|<!|>))(?:(?!-->).)*-->/s', '', $html);
        }

        if ($this->compress_html) {
            $html = $this->removeWhiteSpace($html);
        }

        foreach ($raw_blocks as $id => $raw_block) {
            $html = str_replace($id, $raw_block, $html);
        }

        return $html;
    }

    protected function removeWhiteSpace($html)
    {
        $html = preg_replace(['/\s{2,}/', '/[\t\n]/'], ' ', $html);
        if (!$this->keep_whitespaces_between_tags) {
            $html = preg_replace('/> </', '><', $html);
        }
        return $html;
    }

    public function parseHTML($html)
    {
        $this->html = $this->minifyHTML($html);
        if ($this->info_comment) {
            $this->html .= "\n" . $this->bottomComment($html, $this->html);
        }
    }

    protected function bottomComment($raw, $compressed)
    {
        $raw_size = strlen($raw);
        $compressed_size = strlen($compressed);
        $savings = $raw_size > 0 ? round(($raw_size - $compressed_size) / $raw_size * 100, 2) : 0;

        return sprintf(
            __('<!-- HTML Minify | https://my-new.me | Size reduced by %1$s%% | From %2$d bytes to %3$d bytes -->', 'mnm-wp-essentials-suite'),
            $savings,
            $raw_size,
            $compressed_size
        );
    }
}

function mnmwpes_html_compression_start()
{
    $feature_settings = get_mnm_feature_setting('html_compression');
    if (empty($feature_settings['is_active']) || empty($feature_settings['settings'])) {
        return;
    }

    $options = $feature_settings['settings'];
    ob_start(function ($html) use ($options) {
        return (string) new MNMWPES_HTML_Compression($html, $options);
    });
}

add_action('template_redirect', 'mnmwpes_html_compression_start', 0);
