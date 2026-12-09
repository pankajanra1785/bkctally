<?php
declare(strict_types=1);

/**
 * Minimal .xlsx reader using ZipArchive + SharedStrings + worksheet XML.
 */
class SimpleXlsx
{
    private array $sheets = [];

    public static function parse(string $path): self
    {
        if (!class_exists('ZipArchive')) {
            throw new RuntimeException('PHP zip extension required for XLSX.');
        }
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new RuntimeException('Cannot open XLSX file.');
        }
        $shared = [];
        $sstXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sstXml !== false) {
            $sx = @simplexml_load_string($sstXml);
            if ($sx) {
                foreach ($sx->si as $si) {
                    if (isset($si->t)) {
                        $shared[] = (string) $si->t;
                    } else {
                        $text = '';
                        foreach ($si->r as $r) {
                            $text .= (string) $r->t;
                        }
                        $shared[] = $text;
                    }
                }
            }
        }

        $wb = $zip->getFromName('xl/workbook.xml');
        $rels = $zip->getFromName('xl/_rels/workbook.xml.rels');
        $sheetMap = []; // name => target
        if ($wb !== false && $rels !== false) {
            $rx = @simplexml_load_string($rels);
            $idToTarget = [];
            if ($rx) {
                foreach ($rx->Relationship as $rel) {
                    $idToTarget[(string) $rel['Id']] = (string) $rel['Target'];
                }
            }
            $wx = @simplexml_load_string($wb);
            if ($wx) {
                $wx->registerXPathNamespace('m', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
                $wx->registerXPathNamespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');
                foreach ($wx->sheets->sheet as $sh) {
                    $name = (string) $sh['name'];
                    $rid = (string) $sh->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships')['id'];
                    $target = $idToTarget[$rid] ?? '';
                    if ($target && !str_starts_with($target, '/')) {
                        $target = 'xl/' . ltrim($target, '/');
                    } elseif (str_starts_with($target, '/')) {
                        $target = ltrim($target, '/');
                    }
                    if ($target) {
                        $sheetMap[$name] = $target;
                    }
                }
            }
        }
        if (!$sheetMap) {
            $sheetMap['Sheet1'] = 'xl/worksheets/sheet1.xml';
        }

        $obj = new self();
        foreach ($sheetMap as $name => $target) {
            $xml = $zip->getFromName($target);
            if ($xml === false) {
                // try alternate path
                $xml = $zip->getFromName(ltrim(str_replace('xl/', '', $target), '/'));
            }
            if ($xml === false) {
                continue;
            }
            $obj->sheets[$name] = self::parseSheetXml($xml, $shared);
        }
        $zip->close();
        return $obj;
    }

    public function sheetNames(): array
    {
        return array_keys($this->sheets);
    }

    public function rows(?string $sheetName = null): array
    {
        if ($sheetName !== null && isset($this->sheets[$sheetName])) {
            return $this->sheets[$sheetName];
        }
        foreach ($this->sheets as $name => $rows) {
            if (strcasecmp(trim($name), 'my work') === 0) {
                return $rows;
            }
        }
        return $this->sheets ? reset($this->sheets) : [];
    }

    private static function parseSheetXml(string $xml, array $shared): array
    {
        $sx = @simplexml_load_string($xml);
        if (!$sx) {
            return [];
        }
        $sx->registerXPathNamespace('m', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
        $sparse = [];
        $maxR = 0;
        $maxC = 0;
        foreach ($sx->sheetData->row as $row) {
            $rIdx = ((int) $row['r']) - 1;
            $maxR = max($maxR, $rIdx);
            foreach ($row->c as $c) {
                $ref = (string) $c['r'];
                $col = self::colIndex($ref);
                $maxC = max($maxC, $col);
                $type = (string) $c['t'];
                $val = '';
                if ($type === 's') {
                    $idx = (int) $c->v;
                    $val = $shared[$idx] ?? '';
                } elseif ($type === 'inlineStr') {
                    $val = (string) ($c->is->t ?? '');
                } elseif ($type === 'b') {
                    $val = ((string) $c->v) === '1' ? '1' : '0';
                } else {
                    $raw = (string) ($c->v ?? '');
                    $val = is_numeric($raw) ? (str_contains($raw, '.') ? (float) $raw : (0 + $raw)) : $raw;
                }
                $sparse[$rIdx][$col] = $val;
            }
        }
        $out = [];
        for ($r = 0; $r <= $maxR; $r++) {
            $row = [];
            for ($c = 0; $c <= $maxC; $c++) {
                $row[] = $sparse[$r][$c] ?? '';
            }
            $out[] = $row;
        }
        return $out;
    }

    private static function colIndex(string $cellRef): int
    {
        if (!preg_match('/^([A-Z]+)/i', $cellRef, $m)) {
            return 0;
        }
        $letters = strtoupper($m[1]);
        $n = 0;
        for ($i = 0; $i < strlen($letters); $i++) {
            $n = $n * 26 + (ord($letters[$i]) - 64);
        }
        return $n - 1;
    }
}
