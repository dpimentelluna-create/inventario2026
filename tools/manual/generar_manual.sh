#!/usr/bin/env bash
# Genera DOCX (docs/manual) y PDF (resources/manual) desde resources/manual/manual.json.
set -e
cd "$(dirname "$0")"
SALIDA="../../docs/manual"
mkdir -p "$SALIDA"
python3 build_docx.py "$SALIDA/Manual_Usuario_Inventario2026_V1.0.docx"
mv -f "$SALIDA/Manual_Usuario_Inventario2026_V1.0.pdf" ../../resources/manual/
echo "Listo: DOCX en docs/manual y PDF en resources/manual."
