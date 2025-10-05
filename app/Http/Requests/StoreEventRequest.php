<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Ajusta a tu auth real (e.g. Gate para ONG)
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo'                  => ['required','string','max:200'],
            'descripcion'             => ['nullable','string','max:5000'],
            'fechaInicio'             => ['required','date'],
            'fechaFinal'              => ['nullable','date','after_or_equal:fechaInicio'],
            'fechaLimiteInscripcion'  => ['nullable','date','before_or_equal:fechaInicio','after_or_equal:now'],
            'tipoEvento'              => ['required','string','max:50'],
            'ongId'                   => ['required','integer'],
            'capacidadMaxima'         => ['nullable','integer','min:1'],
            'inscripcionAbierta'      => ['required','in:0,1'],
            'estado'                  => ['required','in:borrador,publicado,cancelado'],
            'lat'                     => ['required','numeric'],
            'lng'                     => ['required','numeric'],
            'locacion'                => ['required','string'], // JSON string
            'patrocinadores'          => ['nullable','string'], // JSON ids
            'auspiciadores'           => ['nullable','string'],
            'invitados'               => ['nullable','string'],
            'imagenesPromocionales.*' => ['nullable','image','mimes:jpeg,png,jpg','max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'fechaFinal.after_or_equal'             => 'La Fecha de Finalización debe ser igual o posterior a la de inicio.',
            'fechaLimiteInscripcion.before_or_equal'=> 'La Fecha Límite de Inscripción debe ser igual o anterior a la Fecha de Inicio.',
            'fechaLimiteInscripcion.after_or_equal' => 'La Fecha Límite de Inscripción no puede ser anterior al momento actual.',
        ];
    }
}
