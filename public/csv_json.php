<?php
/**
 * CSV <-> JSON converter
 *
 * Pure-PHP implementation of the helpers in tools/csv_json.py.
 * The web page (converter.php) and the PHP CLI share these functions.
 */

if (!function_exists('csv_to_json')) {

    function csv_to_json(string $csvText, int $indent = 2): string
    {
        $csvText = ltrim($csvText, "\xEF\xBB\xBF"); // strip UTF-8 BOM
        $lines = preg_split('/\r\n|\n|\r/', trim($csvText));
        if ($lines === false || trim($lines[0] ?? '') === '') {
            return '[]';
        }

        $header = parse_csv_line(array_shift($lines));
        $rows = [];

        foreach ($lines as $line) {
            if ($line === '') {
                continue;
            }
            $cells = parse_csv_line($line);
            $row = [];
            foreach ($header as $i => $key) {
                $row[$key] = $cells[$i] ?? '';
            }
            $rows[] = $row;
        }

        $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT;
        return json_encode($rows, $flags) ?: '[]';
    }

    function json_to_csv(string $jsonText): string
    {
        $decoded = json_decode($jsonText, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new InvalidArgumentException('Invalid JSON: ' . json_last_error_msg());
        }

        if (is_array($decoded) && !array_is_list($decoded)) {
            $decoded = [$decoded];
        }
        if (!is_array($decoded)) {
            throw new InvalidArgumentException('JSON must be an object or an array of objects');
        }

        $fieldnames = [];
        foreach ($decoded as $item) {
            if (!is_array($item)) {
                throw new InvalidArgumentException('Every JSON item must be an object');
            }
            foreach (array_keys($item) as $key) {
                if (!in_array($key, $fieldnames, true)) {
                    $fieldnames[] = $key;
                }
            }
        }

        $out = '';
        if ($fieldnames) {
            $out .= encode_csv_line($fieldnames);
        }
        foreach ($decoded as $item) {
            $line = [];
            foreach ($fieldnames as $key) {
                $value = $item[$key] ?? '';
                if (is_array($value) || is_object($value)) {
                    $value = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                } elseif ($value === null) {
                    $value = '';
                } elseif (is_bool($value)) {
                    $value = $value ? 'true' : 'false';
                }
                $line[] = (string) $value;
            }
            $out .= encode_csv_line($line);
        }

        return $out;
    }

    /** Split a single CSV line into cells, honouring "quoted, fields". */
    function parse_csv_line(string $line): array
    {
        $cells = [];
        $current = '';
        $inQuotes = false;
        $length = strlen($line);

        for ($i = 0; $i < $length; $i++) {
            $char = $line[$i];
            if ($inQuotes) {
                if ($char === '"') {
                    if (($line[$i + 1] ?? '') === '"') {
                        $current .= '"';
                        $i++;
                    } else {
                        $inQuotes = false;
                    }
                } else {
                    $current .= $char;
                }
            } else {
                if ($char === '"') {
                    $inQuotes = true;
                } elseif ($char === ',') {
                    $cells[] = $current;
                    $current = '';
                } else {
                    $current .= $char;
                }
            }
        }
        $cells[] = $current;

        return $cells;
    }

    /** Quote a single CSV cell when it needs it. */
    function normalise_csv_cell(string $value): string
    {
        if ($value === '' || strpbrk($value, ",\"\r\n") !== false) {
            return '"' . str_replace('"', '""', $value) . '"';
        }
        return $value;
    }

    function encode_csv_line(array $cells): string
    {
        return implode(',', array_map('normalise_csv_cell', $cells)) . "\n";
    }
}
