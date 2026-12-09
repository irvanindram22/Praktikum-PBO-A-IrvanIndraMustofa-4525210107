<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePlayStationRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->role === 'admin'; }
    public function rules(): array
    {
        return [
            'play_station_type_id' => ['required', 'exists:play_station_types,id'],
            'code' => ['required', 'string', 'max:30', 'unique:play_stations,code'],
            'condition' => ['required', 'in:good,fair,damaged'],
            'hourly_rate' => ['required', 'integer', 'min:0'],
            'status' => ['sometimes', 'in:available,maintenance,inactive'],
        ];
    }
}
