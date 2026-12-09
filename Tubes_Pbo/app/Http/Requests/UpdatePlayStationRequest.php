<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePlayStationRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->role === 'admin'; }
    public function rules(): array
    {
        $id = $this->route('playstation');
        return [
            'play_station_type_id' => ['sometimes', 'exists:play_station_types,id'],
            'code' => ['sometimes', 'string', 'max:30', Rule::unique('play_stations', 'code')->ignore($id)],
            'condition' => ['sometimes', 'in:good,fair,damaged'],
            'hourly_rate' => ['sometimes', 'integer', 'min:0'],
            'status' => ['sometimes', 'in:available,maintenance,inactive'],
        ];
    }
}
