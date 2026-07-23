<?php

namespace App\Modules\Contacts\Contracts;

use App\Modules\Contacts\Models\Contact;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ContactRepositoryInterface
{
    public function getPaginated(int $perPage = 20, array $filters = []): LengthAwarePaginator;

    public function findById(int|string $id): ?Contact;

    public function create(array $data): Contact;

    public function update(Contact $contact, array $data): Contact;

    public function delete(Contact $contact): bool;

    public function upsertChunk(array $chunk, array $uniqueKeys, array $updateColumns): void;
}
