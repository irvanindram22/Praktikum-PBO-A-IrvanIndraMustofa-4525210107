<?php

namespace App\Repositories\Contracts;

use App\Models\PlayStation;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface PlayStationRepositoryInterface
{
    public function paginate(array $filters = []): LengthAwarePaginator;
    public function findOrFail(int $id): PlayStation;
    public function create(array $data): PlayStation;
    public function update(PlayStation $unit, array $data): PlayStation;
    public function delete(PlayStation $unit): void;
}
