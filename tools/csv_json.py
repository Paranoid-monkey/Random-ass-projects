#!/usr/bin/env python3
"""Simple CSV <-> JSON converter.

Two functions:
    csv_to_json(csv_text)  -> JSON string (list of objects)
    json_to_csv(json_text) -> CSV string

CLI usage:
    python3 csv_json.py to-json data.csv  > data.json
    python3 csv_json.py to-csv  data.json > data.csv
    python3 csv_json.py to-json -         # read from stdin
"""

import csv
import io
import json
import sys


def csv_to_json(csv_text, indent=None):
    """Convert CSV text into a JSON string.

    Each CSV row becomes an object keyed by the header row.
    Cells are kept as strings; the header row is required.
    """
    reader = csv.DictReader(io.StringIO(csv_text.lstrip("\ufeff")))
    if reader.fieldnames is None:
        return "[]"
    rows = [row for row in reader]
    return json.dumps(rows, indent=indent, ensure_ascii=False)


def json_to_csv(json_text):
    """Convert a JSON array of objects into CSV text.

    Column order follows the keys of the first object (plus any
    new keys found later). Non-string values are JSON-encoded.
    """
    data = json.loads(json_text)
    if isinstance(data, dict):
        data = [data]
    if not isinstance(data, list):
        raise ValueError("JSON must be an object or an array of objects")

    # Collect all keys in order of first appearance.
    fieldnames = []
    for item in data:
        if not isinstance(item, dict):
            raise ValueError("Every JSON item must be an object")
        for key in item:
            if key not in fieldnames:
                fieldnames.append(key)

    out = io.StringIO()
    writer = csv.DictWriter(out, fieldnames=fieldnames, extrasaction="ignore")
    writer.writeheader()
    for item in data:
        row = {}
        for key in fieldnames:
            value = item.get(key, "")
            if isinstance(value, (dict, list)):
                row[key] = json.dumps(value, ensure_ascii=False)
            elif value is None:
                row[key] = ""
            else:
                row[key] = value
        writer.writerow(row)
    return out.getvalue()


def _read(path):
    if path == "-":
        return sys.stdin.read()
    with open(path, "r", encoding="utf-8", newline="") as f:
        return f.read()


def main(argv):
    if len(argv) != 3 or argv[1] not in ("to-json", "to-csv"):
        sys.stderr.write(__doc__)
        return 2

    mode, path = argv[1], argv[2]
    text = _read(path)

    if mode == "to-json":
        result = csv_to_json(text, indent=2)
    else:
        result = json_to_csv(text)

    sys.stdout.write(result)
    if not result.endswith("\n"):
        sys.stdout.write("\n")
    return 0


if __name__ == "__main__":
    raise SystemExit(main(sys.argv))
