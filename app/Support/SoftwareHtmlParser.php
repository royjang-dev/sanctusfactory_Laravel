<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMXPath;

/**
 * Reads the old Software page HTML (a list of ".text_wrap" boxes, each with an
 * image, an <h4> title, author/venue lines and PDF/GitHub icon links) into
 * plain records, so the modern theme can lay them out as cards. Icons without
 * a link (the old page had many) are dropped.
 */
class SoftwareHtmlParser
{
    /** @return list<array{image: ?string, title: string, authors: ?string, venue: ?string, links: list<array{label: string, url: string}>}> */
    public static function parse(string $html): array
    {
        if (trim($html) === '') {
            return [];
        }

        $doc = new DOMDocument;
        libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8"><div>'.$html.'</div>');
        libxml_clear_errors();
        $xp = new DOMXPath($doc);

        $items = [];
        foreach ($xp->query('//div[contains(concat(" ", normalize-space(@class), " "), " text_wrap ")]') as $box) {
            $title = trim((string) $xp->evaluate('string(.//h4)', $box));
            if ($title === '') {
                continue;
            }

            $img = $xp->query('.//div[contains(@class, "img")]//img', $box)->item(0);
            $lines = [];
            foreach ($xp->query('.//div[contains(@class, "txt")]//p', $box) as $p) {
                $text = trim(preg_replace('/\s+/u', ' ', $p->textContent));
                if ($text !== '') {
                    $lines[] = $text;
                }
            }

            $links = [];
            foreach ($xp->query('.//a[@href]', $box) as $a) {
                /** @var DOMElement $a */
                $url = trim($a->getAttribute('href'));
                if ($url === '' || $url === '#') {
                    continue;
                }
                $alt = strtolower((string) $xp->evaluate('string(.//img/@alt)', $a));
                $label = match (true) {
                    str_contains($alt, 'git') || str_contains($url, 'github.com') => 'Code',
                    str_contains($alt, 'pdf') || str_contains($url, 'arxiv.org') || str_ends_with(strtolower($url), '.pdf') => 'Paper',
                    default => trim($a->textContent) ?: 'Link',
                };
                $links[] = ['label' => $label, 'url' => $url];
            }

            $items[] = [
                'image' => $img instanceof DOMElement ? self::localUrl($img->getAttribute('src')) : null,
                'title' => $title,
                'authors' => $lines[0] ?? null,
                'venue' => $lines[1] ?? null,
                'links' => $links,
            ];
        }

        return $items;
    }

    /** Old absolute links to the live site become site-relative, so uploads come from this server. */
    private static function localUrl(string $src): ?string
    {
        $src = trim($src);
        if ($src === '') {
            return null;
        }

        return preg_replace('#^https?://(?:www\.)?sanctusfactory\.com(?=/)#i', '', $src);
    }
}
