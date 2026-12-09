<?php

if (! function_exists('tgl_id')) {
    function tgl_id(?string $dt): string
    {
        if (! $dt) {
            return '';
        }
        $b = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $t = strtotime($dt);

        return date('j', $t) . ' ' . $b[(int) date('n', $t)] . ' ' . date('Y', $t);
    }
}

if (! function_exists('ringkas')) {
    function ringkas(array $row, int $n = 130): string
    {
        $s = trim((string) ($row['excerpt'] ?? ''));
        if ($s === '') {
            $s = trim(preg_replace('/\s+/', ' ', strip_tags((string) ($row['content'] ?? ''))));
        }

        return mb_strimwidth($s, 0, $n, '…');
    }
}

// Menyaring HTML konten: hanya atribut href/src/alt, tanpa javascript: dan on*=
if (! function_exists('clean_html')) {
    function clean_html(string $html): string
    {
        if (trim($html) === '') {
            return '';
        }
        $d = new DOMDocument();
        libxml_use_internal_errors(true);
        $d->loadHTML('<?xml encoding="utf-8"?><div>' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        foreach ((new DOMXPath($d))->query('//*') as $el) {
            foreach (iterator_to_array($el->attributes) as $a) {
                $n = strtolower($a->name);
                $v = preg_replace('/[\x00-\x20]+/', '', $a->value);
                $bad = preg_match('/^(javascript|vbscript|data):/i', $v) && ! preg_match('#^data:image/(png|jpe?g|gif|webp)#i', $v);
                if (! in_array($n, ['href', 'src', 'alt'], true) || $bad) {
                    $el->removeAttribute($a->name);
                }
            }
            if ($el->nodeName === 'a' && $el->hasAttribute('href')) {
                $el->setAttribute('rel', 'noopener nofollow');
            }
        }

        $out = '';
        $box = $d->getElementsByTagName('div')->item(0);
        foreach ($box->childNodes as $c) {
            $out .= $d->saveHTML($c);
        }

        return $out;
    }
}
