# Generación del manual de usuario (DOCX + PDF)

**Fuente única del contenido:** `resources/manual/manual.json`.
La vista web `/manual-usuario` y los documentos DOCX/PDF se generan desde ese archivo.
Los cambios hechos directamente en el DOCX o en el PDF **no** modifican el manual: edite el JSON y vuelva a generar.

## Dónde queda cada archivo
| Archivo | Ruta |
|---|---|
| Contenido (fuente) | `resources/manual/manual.json` |
| DOCX | `docs/manual/Manual_Usuario_Inventario2026_V1.0.docx` |
| Lista de capturas pendientes | `docs/manual/Capturas_pendientes.md` (la regenera el generador) |
| PDF (lo entrega el sistema) | `resources/manual/Manual_Usuario_Inventario2026_V1.0.pdf` — fuera de `public/` a propósito: solo se abre con sesión iniciada desde `/manual-usuario/pdf` |
| Capturas reales | `public/manual/img/` (las imágenes son públicas por diseño) |
| Generador | `tools/manual/` |

## Requisitos (Windows + XAMPP)
1. Python 3.10 o superior (marcar «Add Python to PATH»).
2. LibreOffice instalado (convierte el DOCX a PDF).
3. `pip install -r tools/manual/requirements.txt`

## Generar
- Windows: doble clic en `tools/manual/generar_manual.bat`.
- Linux/macOS: `tools/manual/generar_manual.sh`.

Variables opcionales: `MANUAL_JSON` (otro JSON) y `SOFFICE` (ruta de LibreOffice si no está en la ubicación habitual).

## Formato de manual.json
`meta` (título, versión, fecha), `apartados_modulo` (los seis apartados de cada módulo) y `capitulos`.
Cada capítulo puede tener `bloques`, `secciones[]` (con `bloques`) o `modulos[]` (con `apartados`: una lista de bloques por cada apartado).
Bloques: `p`, `ul`, `ol`, `sub`, `tabla`, `nota` (importante | consejo) y `captura` (pie y pantalla a capturar).

## Capturas reales
Mientras no exista la imagen, cada bloque `captura` se muestra como «Captura pendiente». Cuando haya una imagen real,
guárdela en `public/manual/img/` y agregue su nombre en el bloque (campo `archivo`) — ver estado en `docs/manual/Capturas_pendientes.md`.
