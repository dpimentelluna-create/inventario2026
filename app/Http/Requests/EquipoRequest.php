<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EquipoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {

        $accesorios = collect($this->input('accesorios', []))
            ->map(function ($fila) {
                $fila['estado'] = $this->normalizarEstado($fila['estado'] ?? null);
                return $fila;
            })
            ->all();

        $this->merge([
            'marca' => $this->aMayusculas($this->marca),
            'modelo' => $this->aMayusculas($this->modelo),
            'num_serie' => $this->aMayusculas($this->num_serie),
            'procesador' => $this->aMayusculas($this->procesador),
            'ram' => $this->aMayusculas($this->ram),
            'disco_duro' => $this->aMayusculas($this->disco_duro),
            'sistema_operativo' => $this->aMayusculas($this->sistema_operativo),
            'color_laptop' => $this->aMayusculas($this->color_laptop),
            'color_equipo' => $this->aMayusculas($this->color_equipo),
            'descripcion' => $this->aMayusculas($this->descripcion),
            'observaciones_laptop' => $this->aMayusculas($this->observaciones_laptop),
            'observaciones_equipo' => $this->aMayusculas($this->observaciones_equipo),
            'estado_laptop' => $this->normalizarEstado($this->estado_laptop),
            'estado_equipo' => $this->normalizarEstado($this->estado_equipo),
            'accesorios' => $accesorios,
        ]);
    }

    public function rules(): array
    {
        return [
            'tipo_equipo_id' => [
                'nullable',
                'required_without:nuevo_tipo_equipo',
                'exists:tipos_equipo,id',
            ],
            'nuevo_tipo_equipo' => [
                'nullable',
                'string',
                'max:100',
                'required_without:tipo_equipo_id',
                Rule::unique('tipos_equipo', 'nombre'),
            ],
            'marca' => ['required', 'string', 'max:80'],
            'modelo' => ['required', 'string', 'max:100'],
            'num_serie' => [
                'required',
                'string',
                'max:100',
                Rule::unique('equipos', 'num_serie')->ignore($this->route('equipo')),
            ],

            'ubicacion_id' => ['required', 'exists:ubicaciones,id'],
            'fecha_registro' => ['required', 'date'],

            'procesador' => ['nullable', 'string'],
            'ram' => ['nullable', 'string'],
            'disco_duro' => ['nullable', 'string'],
            'sistema_operativo' => ['nullable', 'string', 'max:100'],
            'color_laptop' => ['nullable', 'string'],
            'estado_laptop' => ['nullable', Rule::in(['BUENO', 'REGULAR', 'MALOGRADO'])],
            'observaciones_laptop' => ['nullable', 'string'],

            'descripcion' => ['nullable', 'string'],
            'color_equipo' => ['nullable', 'string'],
            'estado_equipo' => ['nullable', Rule::in(['BUENO', 'REGULAR', 'MALOGRADO'])],
            'observaciones_equipo' => ['nullable', 'string'],

            'accesorios' => ['nullable', 'array'],
            'accesorios.*.tipo' => ['nullable', 'string', 'max:100'],
            'accesorios.*.tipo_personalizado' => ['nullable', 'string', 'max:100', 'required_if:accesorios.*.tipo,OTRO'],
            'accesorios.*.marca' => ['nullable', 'string', 'max:80', 'required_with:accesorios.*.tipo'],
            'accesorios.*.num_serie' => ['nullable', 'string', 'max:100', 'required_with:accesorios.*.tipo'],
            'accesorios.*.estado' => ['nullable', Rule::in(['BUENO', 'REGULAR', 'MALOGRADO']), 'required_with:accesorios.*.tipo'],
            'accesorios.*.observaciones' => ['nullable', 'string'],

            // Accesorios existentes seleccionados desde el inventario (#ACCESORIO_EXISTENTE)
            'accesorios_existentes' => ['nullable', 'array'],
            'accesorios_existentes.*' => ['integer', 'distinct', 'exists:accesorios_equipo,id'],
        ];
    }

    /**
     * #ACCESORIO_EXISTENTE
     * Valida que cada accesorio existente seleccionado esté disponible:
     * - sin asociación a otro equipo,
     * - no dado de baja (baja VIGENTE o equipo DE_BAJA),
     * - sin préstamo ACTIVO.
     * Los accesorios que ya pertenecen a este mismo equipo se aceptan sin más.
     */
    private function validarAccesoriosExistentes($validator): void
    {
        $ids = collect($this->input('accesorios_existentes', []))
            ->filter(fn ($id) => ctype_digit((string) $id))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return;
        }

        $equipoRuta = $this->route('equipo');
        $equipoId = $equipoRuta instanceof \App\Models\Equipo
            ? $equipoRuta->id
            : ($equipoRuta !== null ? (int) $equipoRuta : null);

        $accesorios = \App\Models\AccesoriosEquipo::with('equipo:id,situacion_administrativa')
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');

        foreach ($ids as $posicion => $id) {
            $accesorio = $accesorios->get($id);

            if (!$accesorio) {
                continue; // La regla "exists" ya informa este caso.
            }

            // Ya pertenece a este mismo equipo: se conserva la relación actual.
            if ($equipoId !== null && (int) $accesorio->equipo_id === $equipoId) {
                continue;
            }

            $nombre = 'ID ' . $accesorio->id
                . ($accesorio->num_serie ? ' (' . $accesorio->num_serie . ')' : '');

            if ($accesorio->equipo_id !== null) {
                $validator->errors()->add(
                    "accesorios_existentes.$posicion",
                    "El accesorio $nombre ya está asociado a otro equipo."
                );
                continue;
            }

            $deBaja = \Illuminate\Support\Facades\DB::table('baja_equipo_accesorios')
                ->join('bajas_equipos', 'bajas_equipos.id', '=', 'baja_equipo_accesorios.baja_equipo_id')
                ->where('baja_equipo_accesorios.accesorio_equipo_id', $accesorio->id)
                ->where('bajas_equipos.estado', 'VIGENTE')
                ->exists();

            if ($deBaja) {
                $validator->errors()->add(
                    "accesorios_existentes.$posicion",
                    "El accesorio $nombre está dado de baja y no puede asociarse."
                );
                continue;
            }

            $prestamoActivo = \App\Models\PrestamoAccesorio::query()
                ->where('accesorio_equipo_id', $accesorio->id)
                ->whereHas('prestamoEquipo.prestamo', fn ($q) => $q->where('estado', 'ACTIVO'))
                ->exists();

            if ($prestamoActivo) {
                $validator->errors()->add(
                    "accesorios_existentes.$posicion",
                    "El accesorio $nombre tiene un préstamo activo y no puede asociarse."
                );
            }
        }
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            foreach ($this->input('accesorios', []) as $i => $fila) {
                $tipo = trim((string) ($fila['tipo'] ?? ''));
                $marca = trim((string) ($fila['marca'] ?? ''));
                $serie = trim((string) ($fila['num_serie'] ?? ''));
                if ($tipo === '' && $marca === '' && $serie === '') {
                    $validator->errors()->add(
                        "accesorios.$i.tipo",
                        'Complete el accesorio o elimínelo antes de guardar.'
                    );
                }

                $serie = mb_strtoupper(trim((string) ($fila['num_serie'] ?? '')), 'UTF-8');
                if ($serie !== '') {
                    $id = $fila['id'] ?? null;
                    $existe = \App\Models\AccesoriosEquipo::query()
                        ->where('num_serie', $serie)
                        ->when($id, fn($q) => $q->where('id', '!=', $id))
                        ->exists();
                    if ($existe) {
                        $validator->errors()->add("accesorios.$i.num_serie", 'Este número de serie de accesorio ya está registrado.');
                    }
                }

                $tipoTxt = mb_strtoupper(trim((string) ($fila['tipo'] ?? '')), 'UTF-8');
                if ($tipoTxt !== '' && $tipoTxt !== 'OTRO') {
                    $permitido = \App\Models\AccesoriosEquipo::query()
                        ->whereRaw('UPPER(tipo) = ?', [$tipoTxt])
                        ->exists();
                    if (!$permitido) {
                        $validator->errors()->add(
                            "accesorios.$i.tipo",
                            'Seleccione un tipo de la lista o regístrelo con OTRO.'
                        );
                    }
                }
                if ($tipoTxt === 'OTRO' && trim((string) ($fila['tipo_personalizado'] ?? '')) === '') {
                    $validator->errors()->add("accesorios.$i.tipo_personalizado", 'Especifique el tipo de accesorio.');
                }
            }

            // #ACCESORIO_EXISTENTE
            $this->validarAccesoriosExistentes($validator);
        });
    }

    public function messages(): array
    {
        return [
            'estado_laptop.in' => 'El estado solo puede ser BUENO, REGULAR o MALOGRADO.',
            'estado_equipo.in' => 'El estado solo puede ser BUENO, REGULAR o MALOGRADO.',
            'num_serie.required' => 'El número de serie es obligatorio.',
            'num_serie.unique' => 'Este número de serie ya está registrado.',
            'marca.required' => 'La marca es obligatoria.',
            'modelo.required' => 'El modelo es obligatorio.',
            'tipo_equipo_id.required_without' => 'Seleccione un tipo de equipo o registre uno nuevo.',
            'nuevo_tipo_equipo.required_without' => 'Especifique el nuevo tipo de equipo.',
            'accesorios.*.marca.required_with' => 'La marca del accesorio es obligatoria.',
            'accesorios.*.num_serie.required_with' => 'El número de serie del accesorio es obligatorio.',
            'accesorios.*.estado.required_with' => 'El estado del accesorio es obligatorio.',
            'accesorios.*.tipo_personalizado.required_if' => 'Especifique el tipo de accesorio.',
            'accesorios_existentes.*.exists' => 'Uno de los accesorios seleccionados ya no existe en el inventario.',
            'accesorios_existentes.*.distinct' => 'Un accesorio existente fue seleccionado más de una vez.',
        ];
    }

    private function aMayusculas($valor): ?string
    {
        if ($valor === null || trim((string) $valor) === '') {
            return null;
        }
        return mb_strtoupper(trim((string) $valor), 'UTF-8');
    }

    private function normalizarEstado($estado): ?string
    {
        if ($estado === null || trim((string) $estado) === '') {
            return null;
        }

        $valor = mb_strtoupper(trim((string) $estado), 'UTF-8');

        if (str_contains($valor, 'MALO')) {
            return 'MALOGRADO';
        }

        if (str_contains($valor, 'REG')) {
            return 'REGULAR';
        }

        return 'BUENO';
    }
}
