<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMXPath;

/**
 * Reads the old hand-written people pages (members, alumni, research associate professors,
 * visiting students) and returns one array per person.
 */
class PeopleHtmlParser
{
    public static function parse(string $html): array
    {
        if (trim($html) === '') {
            return [];
        }

        $doc = new DOMDocument;
        libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="utf-8"?><div id="root">'.$html.'</div>');
        libxml_clear_errors();
        $xp = new DOMXPath($doc);

        $people = [];
        $group = null;
        $isItem = 'contains(concat(" ", normalize-space(@class), " "), " item ")';
        // People are ".item" boxes, or (interns) a bare <p class="name"> followed by its "item_tit" lines.
        $nodes = $xp->query("//h3 | //*[$isItem] | //p[contains(@class, 'name')][not(ancestor::*[$isItem])]");
        foreach ($nodes as $node) {
            /** @var DOMElement $node */
            if ($node->nodeName === 'h3') {
                $group = self::clean($node->textContent) ?: null;

                continue;
            }
            if ($node->nodeName === 'p') {
                $people[] = self::loosePerson($node, $group);

                continue;
            }
            $nameNode = $xp->query('.//p[contains(@class, "name")]', $node)->item(0);
            if (! $nameNode) {
                continue;
            }
            [$name, $note] = self::splitName(self::clean($nameNode->textContent));
            if ($name === '') {
                continue;
            }

            $person = ['group' => $group, 'name' => $name, 'note' => $note];
            if ($img = $xp->query('.//img', $node)->item(0)) {
                $person['photo'] = $img->getAttribute('src') ?: null;
                $a = $img->parentNode;
                if ($a instanceof DOMElement && $a->nodeName === 'a') {
                    $person['homepage'] = $a->getAttribute('href') ?: null;
                }
            }

            // "? Label" paragraphs are followed by the value (a <span>, sometimes wrapped in <p>).
            foreach ($xp->query('.//p[contains(@class, "item_tit")]', $node) as $tit) {
                $label = self::clean(preg_replace('/^[^\p{L}\d]+/u', '', $tit->textContent));
                $value = self::valueAfter($tit);
                if (preg_match('/^email address\s*:?\s*(.*)$/i', $label, $m)) {
                    $person['email'] = $m[1] !== '' ? $m[1] : $value;
                } elseif (stripos($label, 'research interest') === 0) {
                    $person['research_interest'] = $value;
                } elseif (stripos($label, 'thesis') === 0) {
                    $person['thesis'] = $value;
                } elseif (stripos($label, 'office') === 0) {
                    $person['affiliation'] = $value;
                } elseif (preg_match('/\d{4}/', $label)) {
                    $person['note'] = trim(($person['note'] ?? '').' '.$label) ?: null;
                }
            }

            // Visiting students: just a name and a bare <span> with the university.
            if (empty($person['affiliation']) && ! $xp->query('.//p[contains(@class, "item_tit")]', $node)->length) {
                $span = $xp->query('./span', $node)->item(0);
                $person['affiliation'] = $span ? (self::clean($span->textContent) ?: null) : null;
            }

            $people[] = array_map(fn ($v) => $v === '' ? null : $v, $person);
        }

        return $people;
    }

    private static function loosePerson(DOMElement $nameNode, ?string $group): array
    {
        [$name, $note] = self::splitName(self::clean($nameNode->textContent));
        $person = ['group' => $group, 'name' => $name, 'note' => $note];
        for ($n = $nameNode->nextSibling; $n; $n = $n->nextSibling) {
            if (! $n instanceof DOMElement) {
                continue;
            }
            if ($n->nodeName === 'h3' || str_contains($n->getAttribute('class'), 'name')) {
                break;
            }
            $text = self::clean(preg_replace('/^[^\p{L}\d]+/u', '', $n->textContent));
            if (preg_match('/^email address\s*:?\s*(.*)$/i', $text, $m)) {
                $person['email'] = $m[1] ?: null;
            } elseif (preg_match('/\d{4}/', $text)) {
                $person['note'] = trim(($person['note'] ?? '').' '.$text);
            }
        }

        return array_map(fn ($v) => $v === '' ? null : $v, $person);
    }

    private static function valueAfter(DOMElement $tit): ?string
    {
        for ($n = $tit->nextSibling; $n; $n = $n->nextSibling) {
            if ($n instanceof DOMElement) {
                if (str_contains($n->getAttribute('class'), 'item_tit')) {
                    return null;
                }
                $text = self::clean($n->textContent);
                if ($text !== '') {
                    return $text;
                }
            }
        }

        return null;
    }

    /** "Ji Woo Hong (Lab Leader)" => ["Ji Woo Hong", "Lab Leader"]; "Jin Soo Seo Ph.D. (2005)" => ["Jin Soo Seo", "Ph.D. (2005)"]. */
    private static function splitName(string $text): array
    {
        if (preg_match('/^(.*?)\s+((?:Ph\.?\s?D\.?|M\.?\s?S\.?)\s*\(.*\))$/i', $text, $m)) {
            return [trim($m[1]), trim($m[2])];
        }
        if (preg_match('/^(.*?)\s*\((.*)\)\s*$/', $text, $m)) {
            return [trim($m[1]), trim($m[2])];
        }

        return [$text, null];
    }

    private static function clean(string $s): string
    {
        return trim(preg_replace('/\s+/u', ' ', str_replace("\u{a0}", ' ', $s)));
    }
}
