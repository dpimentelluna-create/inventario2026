@echo off
REM Genera el DOCX y el PDF del manual desde resources\manual\manual.json (Windows).
REM Requisitos: Python 3 en el PATH, "pip install -r requirements.txt" y LibreOffice instalado.
cd /d "%~dp0"
set SALIDA=%~dp0..\..\docs\manual
if not exist "%SALIDA%" mkdir "%SALIDA%"
python build_docx.py "%SALIDA%\Manual_Usuario_Inventario2026_V1.0.docx"
if errorlevel 1 (echo Ocurrio un error. Revise los requisitos. & pause & exit /b 1)
REM El PDF se guarda en resources\manual (fuera de public: solo se abre con sesion desde /manual-usuario/pdf).
move /Y "%SALIDA%\Manual_Usuario_Inventario2026_V1.0.pdf" "%~dp0..\..\resources\manual\Manual_Usuario_Inventario2026_V1.0.pdf"
echo Listo. DOCX en docs\manual y PDF en resources\manual.
pause
