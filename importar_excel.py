#!/usr/bin/env python3
"""Importa Dados_de_Animais e Dados_de_Lotes de um XLSX para o SQLite local."""

import argparse
import datetime as dt
import posixpath
import sqlite3
import sys
import zipfile
import xml.etree.ElementTree as ET
from pathlib import Path

MAIN_NS = "http://schemas.openxmlformats.org/spreadsheetml/2006/main"
DOC_REL_NS = "http://schemas.openxmlformats.org/officeDocument/2006/relationships"
PKG_REL_NS = "http://schemas.openxmlformats.org/package/2006/relationships"
NS = {"main": MAIN_NS}
EXCEL_EPOCH = dt.datetime(1899, 12, 30)


def column_number(cell_reference):
    letters = "".join(char for char in cell_reference if char.isalpha())
    number = 0
    for char in letters.upper():
        number = number * 26 + ord(char) - ord("A") + 1
    return number


def read_workbook(path):
    with zipfile.ZipFile(path) as workbook:
        shared_strings = []
        if "xl/sharedStrings.xml" in workbook.namelist():
            root = ET.fromstring(workbook.read("xl/sharedStrings.xml"))
            for item in root.findall(f"{{{MAIN_NS}}}si"):
                shared_strings.append("".join(node.text or "" for node in item.iter(f"{{{MAIN_NS}}}t")))

        workbook_xml = ET.fromstring(workbook.read("xl/workbook.xml"))
        relationships = ET.fromstring(workbook.read("xl/_rels/workbook.xml.rels"))
        targets = {
            relation.attrib["Id"]: relation.attrib["Target"]
            for relation in relationships.findall(f"{{{PKG_REL_NS}}}Relationship")
        }
        sheets = {}
        for sheet in workbook_xml.findall(".//main:sheet", NS):
            relation_id = sheet.attrib[f"{{{DOC_REL_NS}}}id"]
            target = targets[relation_id].lstrip("/")
            if not target.startswith("xl/"):
                target = posixpath.normpath(posixpath.join("xl", target))
            root = ET.fromstring(workbook.read(target))
            rows = []
            for row in root.findall(".//main:sheetData/main:row", NS):
                values = {}
                for cell in row.findall("main:c", NS):
                    cell_type = cell.attrib.get("t")
                    value_node = cell.find("main:v", NS)
                    value = value_node.text if value_node is not None else ""
                    if cell_type == "s" and value:
                        value = shared_strings[int(value)]
                    elif cell_type == "inlineStr":
                        value = "".join(node.text or "" for node in cell.iter(f"{{{MAIN_NS}}}t"))
                    values[column_number(cell.attrib["r"])] = value
                rows.append(values)
            sheets[sheet.attrib["name"]] = rows
        return sheets


def text(value):
    if value is None:
        return None
    result = str(value).strip()
    return result or None


def date_value(value):
    value = text(value)
    if not value:
        return None
    try:
        return (EXCEL_EPOCH + dt.timedelta(days=float(value))).date().isoformat()
    except (ValueError, OverflowError):
        for date_format in ("%Y-%m-%d", "%d-%m-%Y", "%d/%m/%Y", "%Y/%m/%d"):
            try:
                return dt.datetime.strptime(value[:10], date_format).date().isoformat()
            except ValueError:
                continue
        raise ValueError(f"Data inválida na planilha: {value!r}") from None


def rows_as_dicts(rows):
    if not rows:
        return []
    headers = {column: text(value) for column, value in rows[0].items()}
    records = []
    for row in rows[1:]:
        record = {headers.get(column): value for column, value in row.items() if headers.get(column)}
        if any(text(value) for value in record.values()):
            records.append(record)
    return records


def clean_number(value):
    value = text(value)
    if not value:
        raise ValueError("Foi encontrada uma linha de animal sem número/brinco.")
    if value.endswith(".0") and value[:-2].isdigit():
        value = value[:-2]
    if value.isdigit():
        value = value.zfill(3)
    return value


def import_data(source, database):
    sheets = read_workbook(source)
    required = ("Dados_de_Animais", "Dados_de_Lotes")
    missing = [name for name in required if name not in sheets]
    if missing:
        raise ValueError("A planilha não contém as abas: " + ", ".join(missing))

    database.parent.mkdir(parents=True, exist_ok=True)
    connection = sqlite3.connect(database)
    connection.execute("PRAGMA foreign_keys = ON")
    schema = Path(__file__).parent / "database" / "schema.sql"
    connection.executescript(schema.read_text(encoding="utf-8"))
    lots = rows_as_dicts(sheets["Dados_de_Lotes"])
    animals = rows_as_dicts(sheets["Dados_de_Animais"])
    lot_ids = {}
    inserted_lots = 0
    inserted_animals = 0

    try:
        with connection:
            for lot in lots:
                name = text(lot.get("Lote"))
                if not name:
                    continue
                quantity = int(float(text(lot.get("Quantidade")) or 0))
                total = text(lot.get("Peso_Total"))
                average = text(lot.get("Peso_medio"))
                if average is None and quantity > 0 and total:
                    average = round(float(total) / quantity, 2)
                cursor = connection.execute(
                    """INSERT OR IGNORE INTO lotes
                    (nome_lote,genero,quantidade,entrada,status,peso_total,peso_medio,
                     ultima_pesagem,ultima_vacina,observacoes)
                    VALUES (?,?,?,?,?,?,?,?,?,?)""",
                    (
                        name, text(lot.get("Genero")), quantity, date_value(lot.get("Entrada")),
                        text(lot.get("Status")), float(total) if total else None,
                        float(average) if average else None, date_value(lot.get("Ultima_pesagem")),
                        date_value(lot.get("Ultima_vacina")), text(lot.get("Observações")),
                    ),
                )
                inserted_lots += cursor.rowcount
                existing = connection.execute("SELECT id FROM lotes WHERE nome_lote=?", (name,)).fetchone()
                lot_ids[name] = existing[0]

            for animal in animals:
                number = clean_number(animal.get("Numero"))
                raw_lot = text(animal.get("Lote"))
                lot_id = lot_ids.get(raw_lot)
                if lot_id is None and raw_lot:
                    found = connection.execute("SELECT id FROM lotes WHERE nome_lote=?", (raw_lot,)).fetchone()
                    lot_id = found[0] if found else None
                cursor = connection.execute(
                    """INSERT OR IGNORE INTO animais
                    (numero,lote_id,genero,cor_raca,marca,nascimento,faixa_idade,entrada,
                     origem,status,observacoes)
                    VALUES (?,?,?,?,?,?,?,?,?,?,?)""",
                    (
                        number, lot_id, text(animal.get("Genero")) or "FEMEA",
                        text(animal.get("Cor_Raca")), text(animal.get("Marca")),
                        date_value(animal.get("Nascimento")), text(animal.get("Idade")),
                        date_value(animal.get("Entrada")), text(animal.get("Origem")),
                        text(animal.get("Status")) or "VIVO", text(animal.get("Observações")),
                    ),
                )
                inserted_animals += cursor.rowcount
    except Exception:
        connection.rollback()
        raise
    finally:
        connection.close()

    return len(lots), inserted_lots, len(animals), inserted_animals


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("arquivo", nargs="?", default="ModeloCadastro_Dados.xlsx", help="arquivo .xlsx de origem")
    parser.add_argument("--db", default="database/fazenda.sqlite", help="caminho do banco SQLite")
    args = parser.parse_args()
    source = Path(args.arquivo)
    if not source.is_file():
        parser.error(f"arquivo não encontrado: {source}")
    try:
        result = import_data(source, Path(args.db))
    except (OSError, ValueError, zipfile.BadZipFile, sqlite3.Error) as error:
        print(f"Erro na importação: {error}", file=sys.stderr)
        return 1
    print(f"Lotes: {result[1]}/{result[0]} importados; animais: {result[3]}/{result[2]} importados.")
    print("Linhas já existentes (mesmo nome de lote ou número) foram preservadas.")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
