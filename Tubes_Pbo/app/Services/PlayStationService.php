<?php

namespace App\Services;

use App\Models\PlayStation;
use App\Repositories\Contracts\PlayStationRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PlayStationService
{
    public function __construct(private readonly PlayStationRepositoryInterface $repository) {}

    public function list(array $filters = []): LengthAwarePaginator { return $this->repository->paginate($filters); }
    public function detail(int $id): PlayStation { return $this->repository->findOrFail($id); }
    public function create(array $data): PlayStation { return $this->repository->create($data); }
    public function update(int $id, array $data): PlayStation { return $this->repository->update($this->detail($id), $data); }
    public function delete(int $id): void { $this->repository->delete($this->detail($id)); }
}
