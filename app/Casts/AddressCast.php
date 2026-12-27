<?php

namespace App\Casts;

use App\DataTransferObjects\Orders\AddressData;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Contracts\Database\Eloquent\ComparesCastableAttributes;
use Illuminate\Database\Eloquent\Model;

/** @implements CastsAttributes<AddressData, AddressData> */
class AddressCast implements CastsAttributes, ComparesCastableAttributes
{
    public function get(
        Model $model, string $key,
        mixed $value, array $attributes,
    ): ?AddressData {
        return $value === null
            ? null
            : AddressData::fromArray(json_decode($value, true));
    }

    public function set(
        Model $model, string $key,
        mixed $value, array $attributes,
    ): ?string {
        return $value === null
            ? null
            : json_encode($value->toArray());
    }

    public function compare(
        Model $model, string $key,
        mixed $firstValue, mixed $secondValue,
    ): bool {
        $first = $this->get($model, $key, $firstValue, []);
        $second = $this->get($model, $key, $secondValue, []);

        return $first?->toArray() === $second?->toArray();
    }
}
