<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Manual del usuario: la vista web se construye a partir de
 * resources/manual/manual.json (fuente única del contenido).
 */
class ManualController extends Controller
{
    private const RUTA_JSON = 'resources/manual/manual.json';
    // El PDF está fuera de public/ a propósito: solo se entrega por la ruta protegida manual.pdf.
    // Manual anterior: movido fuera de public/ para que solo se entregue con sesión.
    private const PDF_ANTERIOR = 'resources/manual/anterior/manual_usuario.pdf';
    private const PDF = 'resources/manual/Manual_Usuario_Inventario2026_V1.0.pdf';
    // #DEMO Versión de demostración: solo texto, sin capturas ni espacios para ellas
    // (se genera con: python tools/manual/build_docx.py --sin-capturas).
    // Si este archivo existe, «Abrir PDF» lo entrega; si se borra, vuelve a entregarse el PDF oficial.
    private const PDF_DEMO = 'resources/manual/Manual_Usuario_Inventario2026_V1.0_demo.pdf';

    public function index(): View
    {
        $manual = $this->cargarManual();

        return view('manual.web', [
            'manual' => $manual,
            'hayPdf' => is_file($this->rutaPdfVigente()),
        ]);
    }

    /** Abre (o descarga con ?descargar=1) el PDF del manual, solo para usuarios autenticados. */
    public function pdf(): BinaryFileResponse|Response
    {
        // #DEMO Se conserva el nombre oficial del archivo al mostrarlo o descargarlo.
        return $this->entregarPdf($this->rutaPdfVigente(), basename(self::PDF));
    }

    /** #DEMO PDF que entrega el botón «Abrir PDF»: la versión de demostración si existe; si no, la oficial. */
    private function rutaPdfVigente(): string
    {
        $demo = base_path(self::PDF_DEMO);

        return is_file($demo) ? $demo : base_path(self::PDF);
    }

    /** PDF del manual anterior (conservado sin cambios), también solo con sesión iniciada. */
    public function pdfAnterior(): BinaryFileResponse|Response
    {
        return $this->entregarPdf(base_path(self::PDF_ANTERIOR));
    }

    private function entregarPdf(string $ruta, ?string $nombre = null): BinaryFileResponse|Response
    {
        abort_unless(is_file($ruta), 404, 'El PDF del manual todavía no está disponible.');

        $nombre = $nombre ?? basename($ruta);

        if (request()->boolean('descargar')) {
            return response()->download($ruta, $nombre);
        }

        return response()->file($ruta, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $nombre . '"',
        ]);
    }

    /** Convierte el **texto en negrita** del JSON a HTML, escapando todo lo demás. */
    public static function formato(?string $texto): string
    {
        $seguro = e((string) $texto);

        return preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $seguro);
    }

    /** Lee y valida el JSON; si falta o está dañado devuelve una estructura vacía con aviso. */
    private function cargarManual(): array
    {
        $ruta = base_path(self::RUTA_JSON);
        $datos = is_file($ruta) ? json_decode((string) file_get_contents($ruta), true) : null;

        if (! is_array($datos) || empty($datos['capitulos']) || empty($datos['meta'])) {
            return [
                'error' => 'No se pudo leer el contenido del manual (resources/manual/manual.json).',
                'meta' => [],
                'capitulos' => [],
                'apartados_modulo' => [],
            ];
        }

        $datos['apartados_modulo'] = $datos['apartados_modulo'] ?? [];

        return $datos;
    }
}
