<?php

namespace App\Services;

use App\Helpers\Helper;
use App\Models\Region;
use App\Repositories\UserAddressRepository;
use App\Models\UserAddress;
use Illuminate\Validation\ValidationException;

class UserAddressService
{
    public function __construct(private UserAddressRepository $repo)
    {
    }

    public function getUserAddresses(int $userId)
    {
        $addresses = $this->repo->getAllByUserId($userId);

        return $addresses->map(function ($address) {
            return $this->transformAddress($address);
        });
    }

    public function createAddress(array $data, int $userId)
    {
        $data['user_id'] = $userId;
        $data = $this->applyRegion($data, $data['city'], null);

        $address = $this->repo->create($data);

        return $this->transformAddress($address);
    }

    public function updateAddress(int $addressId, array $data, int $userId)
    {
        $address = $this->repo->findByIdAndUserId($addressId, $userId);

        if (!$address) {
            return null;
        }

        if (array_key_exists('city', $data) || array_key_exists('region', $data) || array_key_exists('region_id', $data)) {
            $data = $this->applyRegion($data, $data['city'] ?? $address->city, $address);
        }

        $updatedAddress = $this->repo->update($address, $data);
        return $this->transformAddress($updatedAddress);
    }

    private function applyRegion(array $data, string $city, ?UserAddress $address): array
    {
        $regionId = $data['region_id'] ?? null;
        if ($regionId === null && !array_key_exists('region', $data)) {
            $regionId = $address?->region_id;
        }

        $code = Helper::convert((string) ($data['region'] ?? $address?->region ?? ''));
        $regions = Region::whereHas('city', fn ($query) => $query->where('title', trim($city)));
        $region = $regionId !== null
            ? $regions->find($regionId)
            : $regions->where('code', $code)->first();

        if (!$region) {
            throw ValidationException::withMessages([
                'region' => ['منطقه انتخاب شده معتبر نیست.'],
            ]);
        }

        $data['region_id'] = $region->id;
        $data['region'] = (string) ($region->code ?? $region->title);

        return $data;
    }

    public function deleteAddress(int $addressId, int $userId)
    {
        $address = $this->repo->findByIdAndUserId($addressId, $userId);

        if (!$address) {
            return false;
        }

        return $this->repo->delete($address);
    }

    public function getAddressById(int $addressId, int $userId)
    {
        $address = $this->repo->findByIdAndUserId($addressId, $userId);

        if (!$address) {
            return null;
        }

        return $this->transformAddress($address);
    }

    public function getAddressesCount(int $userId)
    {
        return $this->repo->countByUserId($userId);
    }

    private function transformAddress(UserAddress $address)
    {
        return [
            'id' => $address->id,
            'title' => $address->title,
            'fname' => $address->fname,
            'lname' => $address->lname,
            'unit' => $address->unit,
            'number' => $address->number,
            'floor' => $address->floor,
            'room' => $address->room,
            'full_name' => $address->fname . ' ' . $address->lname,
            'telephone' => $address->telephone,
            'mobile' => $address->mobile,
            'city' => $address->city,
            'region' => $address->region,
            'latitude' => $address->latitude,
            'longitude' => $address->longitude,
            'address' => $address->address,
            'created_at' => $address->created_at,
            'updated_at' => $address->updated_at,
        ];
    }
}
