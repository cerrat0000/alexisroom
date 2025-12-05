<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApartmentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'          => ['required','string','min:5','max:120'],
            'owner_id'       => ['required','exists:owners,id'],
            'monthly_rent'   => ['required','numeric','min:1000','max:200000'],
            'address'        => ['required','string','min:6','max:200'],
            'lat'            => ['nullable','numeric','between:-90,90'],
            'lng'            => ['nullable','numeric','between:-180,180'],
            'available_from' => ['required','date','after_or_equal:today'],
            'is_furnished'   => ['required','in:0,1'],
            'status'         => ['required','in:activo,inactivo'],
            'description'    => ['required','string','min:20','max:3000'],

            // fotos múltiples (1–6). Requeridas al crear, opcionales al editar.
            'photos'         => [$this->route('apartment') ? 'nullable':'required','array','min:1','max:6'],
            'photos.*'       => ['file','image','mimes:jpg,jpeg,png,webp','max:4096'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title'=>'título','owner_id'=>'dueño','monthly_rent'=>'renta mensual',
            'address'=>'dirección','available_from'=>'fecha de disponibilidad',
            'is_furnished'=>'amueblado','status'=>'estado','description'=>'descripción',
            'photos'=>'fotos','photos.*'=>'foto'
        ];
    }
}
