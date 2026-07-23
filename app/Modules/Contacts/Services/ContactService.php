<?php

namespace App\Modules\Contacts\Services;

use App\Modules\Contacts\Contracts\ContactRepositoryInterface;
use App\Modules\Contacts\Models\Contact;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ContactService
{
    public function __construct(
        protected ContactRepositoryInterface $contactRepo
    ) {}

    public function getPaginatedContacts(int $perPage = 20, array $filters = []): LengthAwarePaginator
    {
        return $this->contactRepo->getPaginated($perPage, $filters);
    }

    public function createContact(array $data): Contact
    {
        return $this->contactRepo->create($data);
    }

    public function updateContact(Contact $contact, array $data): Contact
    {
        return $this->contactRepo->update($contact, $data);
    }

    public function deleteContact(Contact $contact): bool
    {
        return $this->contactRepo->delete($contact);
    }
}
