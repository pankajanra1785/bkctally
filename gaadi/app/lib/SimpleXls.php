<?php
declare(strict_types=1);

/**
 * Minimal BIFF5/BIFF8 .xls reader (OLE compound document).
 * Enough for inventory templates: strings, numbers, dates, shared strings.
 */
class SimpleXls
{
    private array $sheets = []; // name => rows[r][c]
    private array $sst = [];
    private string $data = '';
    private int $pos = 0;
    private int $codepage = 1252;

    public static function parse(string $path): self
    {
        $bin = file_get_contents($path);
        if ($bin === false || strlen($bin) < 512) {
            throw new RuntimeException('Cannot read XLS file.');
        }
        // SpreadsheetML
        if (str_starts_with(ltrim($bin), '<?xml') || str_contains(substr($bin, 0, 200), 'Spreadsheet')) {
            throw new RuntimeException('XML_SPREADSHEET');
        }
        $xls = new self();
        $xls->loadOle($bin);
        return $xls;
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
        // prefer "my work"
        foreach ($this->sheets as $name => $rows) {
            if (strcasecmp(trim($name), 'my work') === 0) {
                return $rows;
            }
        }
        return $this->sheets ? reset($this->sheets) : [];
    }

    private function loadOle(string $bin): void
    {
        // OLE signature
        if (substr($bin, 0, 8) !== "\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1") {
            throw new RuntimeException('Not a valid binary XLS (OLE) file.');
        }
        $sectorSize = 1 << unpack('v', substr($bin, 0x1E, 2))[1];
        $miniSectorSize = 1 << unpack('v', substr($bin, 0x20, 2))[1];
        $numFatSectors = unpack('V', substr($bin, 0x2C, 4))[1];
        $dirFirst = unpack('V', substr($bin, 0x30, 4))[1];
        $miniFatFirst = unpack('V', substr($bin, 0x3C, 4))[1];
        $numDifat = unpack('V', substr($bin, 0x48, 4))[1];

        $fat = [];
        // First 109 DIFAT entries in header
        for ($i = 0; $i < 109; $i++) {
            $sec = unpack('V', substr($bin, 0x4C + $i * 4, 4))[1];
            if ($sec === 0xFFFFFFFE || $sec === 0xFFFFFFFF) {
                continue;
            }
            $offset = 512 + $sec * $sectorSize;
            for ($j = 0; $j < $sectorSize / 4; $j++) {
                $fat[] = unpack('V', substr($bin, $offset + $j * 4, 4))[1];
            }
        }
        // Extra DIFAT (rare for our files) — skip for simplicity if numDifat>0 partially handled
        if ($numDifat > 0) {
            $difatSec = unpack('V', substr($bin, 0x44, 4))[1];
            $left = $numDifat;
            while ($left > 0 && $difatSec < 0xFFFFFFFE) {
                $offset = 512 + $difatSec * $sectorSize;
                $entries = (int) ($sectorSize / 4) - 1;
                for ($j = 0; $j < $entries && $left > 0; $j++, $left--) {
                    $sec = unpack('V', substr($bin, $offset + $j * 4, 4))[1];
                    if ($sec >= 0xFFFFFFFE) {
                        continue;
                    }
                    $fatOff = 512 + $sec * $sectorSize;
                    for ($k = 0; $k < $sectorSize / 4; $k++) {
                        $fat[] = unpack('V', substr($bin, $fatOff + $k * 4, 4))[1];
                    }
                }
                $difatSec = unpack('V', substr($bin, $offset + $entries * 4, 4))[1];
            }
        }

        $readChain = function (int $start, int $size) use ($bin, $fat, $sectorSize): string {
            $out = '';
            $sec = $start;
            $remaining = $size > 0 ? $size : PHP_INT_MAX;
            $guard = 0;
            while ($sec < 0xFFFFFFFE && $remaining > 0 && $guard++ < 100000) {
                $chunk = substr($bin, 512 + $sec * $sectorSize, $sectorSize);
                if ($size > 0) {
                    $take = min($sectorSize, $remaining);
                    $out .= substr($chunk, 0, $take);
                    $remaining -= $take;
                } else {
                    $out .= $chunk;
                }
                $sec = $fat[$sec] ?? 0xFFFFFFFE;
            }
            return $out;
        };

        // Directory entries
        $dirData = $readChain($dirFirst, 0);
        $entries = [];
        $entryCount = (int) floor(strlen($dirData) / 128);
        for ($i = 0; $i < $entryCount; $i++) {
            $e = substr($dirData, $i * 128, 128);
            $nameLen = unpack('v', substr($e, 64, 2))[1];
            $nameRaw = substr($e, 0, min(64, max(0, $nameLen - 2)));
            $name = @iconv('UTF-16LE', 'UTF-8//IGNORE', $nameRaw) ?: '';
            $type = ord($e[66]);
            $startSec = unpack('V', substr($e, 116, 4))[1];
            $streamSize = unpack('V', substr($e, 120, 4))[1];
            $entries[] = compact('name', 'type', 'startSec', 'streamSize');
        }

        $workbook = null;
        foreach ($entries as $ent) {
            if (strcasecmp($ent['name'], 'Workbook') === 0 || strcasecmp($ent['name'], 'Book') === 0) {
                $workbook = $ent;
                break;
            }
        }
        if (!$workbook) {
            throw new RuntimeException('Workbook stream not found in XLS.');
        }

        // Mini stream if needed
        $miniCutoff = unpack('V', substr($bin, 0x38, 4))[1] ?: 4096;
        if ($workbook['streamSize'] < $miniCutoff) {
            $root = $entries[0] ?? null;
            if (!$root) {
                throw new RuntimeException('Invalid OLE directory.');
            }
            $miniStream = $readChain($root['startSec'], $root['streamSize']);
            // build mini FAT
            $miniFat = [];
            if ($miniFatFirst < 0xFFFFFFFE) {
                $mf = $readChain($miniFatFirst, 0);
                for ($i = 0; $i + 4 <= strlen($mf); $i += 4) {
                    $miniFat[] = unpack('V', substr($mf, $i, 4))[1];
                }
            }
            $out = '';
            $sec = $workbook['startSec'];
            $left = $workbook['streamSize'];
            $guard = 0;
            while ($sec < 0xFFFFFFFE && $left > 0 && $guard++ < 100000) {
                $take = min($miniSectorSize, $left);
                $out .= substr($miniStream, $sec * $miniSectorSize, $take);
                $left -= $take;
                $sec = $miniFat[$sec] ?? 0xFFFFFFFE;
            }
            $this->data = $out;
        } else {
            $this->data = $readChain($workbook['startSec'], $workbook['streamSize']);
        }

        $this->parseBiff();
    }

    private function parseBiff(): void
    {
        $this->pos = 0;
        $len = strlen($this->data);
        $sheetOffsets = []; // name => offset in workbook stream
        $sheetNames = [];
        $boundsheets = [];

        while ($this->pos + 4 <= $len) {
            $code = unpack('v', substr($this->data, $this->pos, 2))[1];
            $recLen = unpack('v', substr($this->data, $this->pos + 2, 2))[1];
            $this->pos += 4;
            $rec = substr($this->data, $this->pos, $recLen);
            $this->pos += $recLen;

            if ($code === 0x000A) { // EOF
                break;
            }
            if ($code === 0x0042) { // CODEPAGE
                $this->codepage = unpack('v', substr($rec, 0, 2))[1];
            }
            if ($code === 0x00FC) { // SST
                $this->parseSst($rec, $len);
            }
            if ($code === 0x0085) { // BOUNDSHEET
                $offset = unpack('V', substr($rec, 0, 4))[1];
                $nameLen = ord($rec[6]);
                $opt = ord($rec[7]);
                if ($opt === 0) { // compressed unicode
                    $name = substr($rec, 8, $nameLen);
                } else {
                    $name = @iconv('UTF-16LE', 'UTF-8//IGNORE', substr($rec, 8, $nameLen * 2)) ?: '';
                }
                $boundsheets[] = ['offset' => $offset, 'name' => $name];
            }
        }

        if (!$boundsheets) {
            // single sheet fallback: parse whole as one sheet
            $this->sheets['Sheet1'] = $this->parseSheet($this->data);
            return;
        }

        foreach ($boundsheets as $bs) {
            $this->sheets[$bs['name']] = $this->parseSheetFrom($bs['offset']);
        }
    }

    private function parseSst(string $firstRec, int $totalLen): void
    {
        // Build list of SST fragments: first record + CONTINUE payloads (raw)
        $parts = [$firstRec];
        while ($this->pos + 4 <= $totalLen) {
            $code = unpack('v', substr($this->data, $this->pos, 2))[1];
            if ($code !== 0x003C) {
                break;
            }
            $recLen = unpack('v', substr($this->data, $this->pos + 2, 2))[1];
            $this->pos += 4;
            $parts[] = substr($this->data, $this->pos, $recLen);
            $this->pos += $recLen;
        }

        $buf = new class ($parts) {
            public array $parts;
            public int $pi = 0;
            public int $po = 0;
            public function __construct(array $parts)
            {
                $this->parts = array_values(array_filter($parts, fn($p) => $p !== '' && $p !== false));
            }
            public function left(): int
            {
                $n = 0;
                for ($i = $this->pi; $i < count($this->parts); $i++) {
                    $n += strlen($this->parts[$i]) - ($i === $this->pi ? $this->po : 0);
                }
                return $n;
            }
            public function read(int $n): string
            {
                $out = '';
                while ($n > 0 && $this->pi < count($this->parts)) {
                    $chunk = $this->parts[$this->pi];
                    $avail = strlen($chunk) - $this->po;
                    if ($avail <= 0) {
                        $this->pi++;
                        $this->po = 0;
                        continue;
                    }
                    $take = min($n, $avail);
                    $out .= substr($chunk, $this->po, $take);
                    $this->po += $take;
                    $n -= $take;
                    if ($this->po >= strlen($chunk)) {
                        $this->pi++;
                        $this->po = 0;
                    }
                }
                return $out;
            }
            /** Read $charCount characters honoring CONTINUE encoding flag bytes mid-string */
            public function readChars(int $charCount, bool &$compressed): string
            {
                $raw = '';
                $charsLeft = $charCount;
                while ($charsLeft > 0 && $this->pi < count($this->parts)) {
                    $chunk = $this->parts[$this->pi];
                    $avail = strlen($chunk) - $this->po;
                    if ($avail <= 0) {
                        $this->pi++;
                        $this->po = 0;
                        // New CONTINUE record: first byte is encoding flag for remainder
                        if ($this->pi < count($this->parts) && $charsLeft > 0) {
                            $flag = ord($this->parts[$this->pi][0] ?? "\x00");
                            $this->po = 1;
                            $compressed = ($flag & 1) === 0;
                        }
                        continue;
                    }
                    $need = $compressed ? $charsLeft : $charsLeft * 2;
                    $take = min($need, $avail);
                    // align utf16
                    if (!$compressed && ($take % 2) === 1) {
                        $take--;
                    }
                    if ($take <= 0) {
                        // force advance to next part for CONTINUE flag
                        $this->pi++;
                        $this->po = 0;
                        if ($this->pi < count($this->parts) && $charsLeft > 0) {
                            $flag = ord($this->parts[$this->pi][0] ?? "\x00");
                            $this->po = 1;
                            $compressed = ($flag & 1) === 0;
                        }
                        continue;
                    }
                    $raw .= substr($chunk, $this->po, $take);
                    $this->po += $take;
                    $charsLeft -= $compressed ? $take : (int) ($take / 2);
                    if ($this->po >= strlen($chunk)) {
                        $this->pi++;
                        $this->po = 0;
                        if ($this->pi < count($this->parts) && $charsLeft > 0) {
                            $flag = ord($this->parts[$this->pi][0] ?? "\x00");
                            $this->po = 1;
                            $compressed = ($flag & 1) === 0;
                        }
                    }
                }
                if ($compressed) {
                    return function_exists('mb_convert_encoding')
                        ? (@mb_convert_encoding($raw, 'UTF-8', 'Windows-1252') ?: $raw)
                        : $raw;
                }
                return @iconv('UTF-16LE', 'UTF-8//IGNORE', $raw) ?: '';
            }
        };

        if ($buf->left() < 8) {
            return;
        }
        $hdr = $buf->read(8);
        $unique = unpack('V', substr($hdr, 4, 4))[1];
        for ($i = 0; $i < $unique; $i++) {
            if ($buf->left() < 3) {
                break;
            }
            $head = $buf->read(3);
            $charCount = unpack('v', substr($head, 0, 2))[1];
            $flags = ord($head[2]);
            $rt = 0;
            $sz = 0;
            if ($flags & 0x08) {
                $rt = unpack('v', $buf->read(2))[1];
            }
            if ($flags & 0x04) {
                $sz = unpack('V', $buf->read(4))[1];
            }
            $compressed = ($flags & 0x01) === 0;
            $str = $buf->readChars($charCount, $compressed);
            if ($rt > 0) {
                $buf->read($rt * 4); // rich runs
            }
            if ($sz > 0) {
                $buf->read($sz); // phonetic
            }
            $this->sst[] = $str;
        }
    }

    private function parseSheetFrom(int $offset): array
    {
        $rows = [];
        $pos = $offset;
        $len = strlen($this->data);
        while ($pos + 4 <= $len) {
            $code = unpack('v', substr($this->data, $pos, 2))[1];
            $recLen = unpack('v', substr($this->data, $pos + 2, 2))[1];
            $pos += 4;
            $rec = substr($this->data, $pos, $recLen);
            $pos += $recLen;

            if ($code === 0x000A) { // EOF sheet
                break;
            }
            $this->applyCellRecord($code, $rec, $rows);
        }
        return $this->normalizeRows($rows);
    }

    private function parseSheet(string $data): array
    {
        // unused fallback
        return [];
    }

    private function applyCellRecord(int $code, string $rec, array &$rows): void
    {
        // LABEL SST 0x00FD
        if ($code === 0x00FD && strlen($rec) >= 10) {
            $r = unpack('v', substr($rec, 0, 2))[1];
            $c = unpack('v', substr($rec, 2, 2))[1];
            $idx = unpack('V', substr($rec, 6, 4))[1];
            $rows[$r][$c] = $this->sst[$idx] ?? '';
            return;
        }
        // LABEL 0x0204
        if ($code === 0x0204 && strlen($rec) >= 8) {
            $r = unpack('v', substr($rec, 0, 2))[1];
            $c = unpack('v', substr($rec, 2, 2))[1];
            $strLen = unpack('v', substr($rec, 6, 2))[1];
            $rows[$r][$c] = substr($rec, 8, $strLen);
            return;
        }
        // NUMBER 0x0203
        if ($code === 0x0203 && strlen($rec) >= 14) {
            $r = unpack('v', substr($rec, 0, 2))[1];
            $c = unpack('v', substr($rec, 2, 2))[1];
            $num = unpack('d', substr($rec, 6, 8))[1];
            $rows[$r][$c] = $num;
            return;
        }
        // RK 0x027E
        if ($code === 0x027E && strlen($rec) >= 10) {
            $r = unpack('v', substr($rec, 0, 2))[1];
            $c = unpack('v', substr($rec, 2, 2))[1];
            $rk = unpack('V', substr($rec, 6, 4))[1];
            $rows[$r][$c] = $this->decodeRk($rk);
            return;
        }
        // MULRK 0x00BD
        if ($code === 0x00BD && strlen($rec) >= 6) {
            $r = unpack('v', substr($rec, 0, 2))[1];
            $fc = unpack('v', substr($rec, 2, 2))[1];
            $p = 4;
            while ($p + 6 <= strlen($rec) - 2) {
                $rk = unpack('V', substr($rec, $p + 2, 4))[1];
                $rows[$r][$fc] = $this->decodeRk($rk);
                $fc++;
                $p += 6;
            }
            return;
        }
        // BOOLERR 0x0205
        if ($code === 0x0205 && strlen($rec) >= 8) {
            $r = unpack('v', substr($rec, 0, 2))[1];
            $c = unpack('v', substr($rec, 2, 2))[1];
            $rows[$r][$c] = ord($rec[6]) ? '1' : '0';
            return;
        }
        // FORMULA 0x0006 / 0x0406 — cached value
        if (($code === 0x0006 || $code === 0x0406) && strlen($rec) >= 22) {
            $r = unpack('v', substr($rec, 0, 2))[1];
            $c = unpack('v', substr($rec, 2, 2))[1];
            $bytes = substr($rec, 6, 8);
            // if not string/bool/error flag pattern
            if (substr($bytes, 6, 2) === "\xFF\xFF") {
                $t = ord($bytes[0]);
                if ($t === 0) {
                    $rows[$r][$c] = ''; // string follows in STRING record - leave
                } elseif ($t === 1) {
                    $rows[$r][$c] = ord($bytes[2]) ? '1' : '0';
                } else {
                    $rows[$r][$c] = '';
                }
            } else {
                $rows[$r][$c] = unpack('d', $bytes)[1];
            }
            return;
        }
    }

    private function decodeRk(int $rk): float
    {
        $div100 = ($rk & 1) !== 0;
        if ($rk & 2) {
            $val = (float) ($rk >> 2);
        } else {
            $high = ($rk & 0xFFFFFFFC);
            $val = unpack('d', pack('VV', 0, $high))[1];
        }
        return $div100 ? $val / 100.0 : $val;
    }

    private function normalizeRows(array $sparse): array
    {
        if (!$sparse) {
            return [];
        }
        $maxR = max(array_keys($sparse));
        $maxC = 0;
        foreach ($sparse as $cols) {
            if ($cols) {
                $maxC = max($maxC, max(array_keys($cols)));
            }
        }
        $out = [];
        for ($r = 0; $r <= $maxR; $r++) {
            $row = [];
            for ($c = 0; $c <= $maxC; $c++) {
                $v = $sparse[$r][$c] ?? '';
                if (is_float($v) || is_int($v)) {
                    // keep numeric for date conversion later
                    $row[] = $v;
                } else {
                    $row[] = is_string($v) ? $v : (string) $v;
                }
            }
            $out[] = $row;
        }
        return $out;
    }
}
