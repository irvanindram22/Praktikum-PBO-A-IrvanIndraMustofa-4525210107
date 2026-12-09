<?php

namespace App\Repositories\Eloquent;

use App\Models\PlayStation;
use App\Repositories\Contracts\PlayStationRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentPlayStationRepository implements PlayStationRepositoryInterface
{
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        return PlayStation::query()->with('type')
            ->when($filters['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($filters['type_id'] ?? null, fn ($q, $v) => $q->where('play_station_type_id', $v))
            ->when($filters['search'] ?? null, fn ($q, $v) => $q->where('code', 'like', "%{$v}%"))
            ->orderBy($filters['sort'] ?? 'code', ($filters['direction'] ?? 'asc') === 'desc' ? 'desc' : 'asc')
            ->paginate(min((int) ($filters['per_page'] ?? 15), 100));
    }

    public function findOrFail(int $id): PlayStation { return PlayStation::with('type')->findOrFail($id); }
    public function create(array $data): PlayStation { return PlayStation::create($data); }
    public function update(PlayStation $unit, array $data): PlayStation { $unit->update($data); return $unit->refresh(); }
    public function delete(PlayStation $unit): void { $unit->delete(); }
}
