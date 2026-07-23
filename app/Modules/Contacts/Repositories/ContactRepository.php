<?php

namespace App\Modules\Contacts\Repositories;

use App\Modules\Contacts\Contracts\ContactRepositoryInterface;
use App\Modules\Contacts\Models\Contact;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ContactRepository implements ContactRepositoryInterface
{
    public function getPaginated(int $perPage = 20, array $filters = []): LengthAwarePaginator
    {
        $query = Contact::query();

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('phone_number', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['status']) && in_array($filters['status'], ['active', 'opted_out'])) {
            $query->where('status', $filters['status']);
        }

        return $query->latest()->paginate($perPage)->withQueryString();
    }

    public function findById(int|string $id): ?Contact
    {
        return Contact::find($id);
    }

    public function create(array $data): Contact
    {
        return Contact::create($data);
    }

    public function update(Contact $contact, array $data): Contact
    {
        $contact->update($data);
        return $contact->fresh();
    }

    public function delete(Contact $contact): bool
    {
        return (bool) $contact->delete();
    }

    public function upsertChunk(array $chunk, array $uniqueKeys, array $updateColumns): void
    {
        Contact::upsert($chunk, $uniqueKeys, $updateColumns);
    }
}
