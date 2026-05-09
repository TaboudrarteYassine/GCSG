<?php

namespace App\Services;

use App\Models\Licence;
use App\Models\Client;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Str;

class LicenceService
{
    public function generateLicenceKey(): string
    {
        return strtoupper(implode('-', str_split(Str::random(20), 5)));
    }

    public function createLicence(array $data): Licence
    {
        $data['status'] = $this->computeStatus($data['expiry_date']);
        return Licence::create($data);
    }

    public function updateLicence(Licence $licence, array $data): Licence
    {
        $data['status'] = $this->computeStatus($data['expiry_date']);
        $licence->update($data);
        return $licence->fresh();
    }

    public function deleteLicence(Licence $licence): void
    {
        $licence->delete();
    }

    public function computeStatus(string $expiryDate): string
    {
        $expiry = Carbon::parse($expiryDate);
        if ($expiry->isPast()) {
            return 'expired';
        }
        if ($expiry->diffInDays(now()) <= 30) {
            return 'expiring_soon';
        }
        return 'active';
    }

    public function updateAllStatuses(): void
    {
        Licence::chunk(100, function ($licences) {
            foreach ($licences as $licence) {
                $newStatus = $licence->computeStatus();
                if ($newStatus !== $licence->status) {
                    $licence->update(['status' => $newStatus]);
                }
            }
        });
    }

    public function getPaginatedLicences(array $filters = [], int $perPage = 15)
    {
        $query = Licence::with(['client', 'product']);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['client_id'])) {
            $query->where('client_id', $filters['client_id']);
        }

        if (!empty($filters['product_id'])) {
            $query->where('product_id', $filters['product_id']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('licence_key', 'like', "%{$search}%")
                  ->orWhereHas('client', fn($c) => $c->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('product', fn($p) => $p->where('name', 'like', "%{$search}%"));
            });
        }

        return $query->latest()->paginate($perPage);
    }
}
