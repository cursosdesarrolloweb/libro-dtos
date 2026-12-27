<?php

namespace App\DataTransferObjects\Orders;

final readonly class AddressData
{
    public function __construct(
        public string $street,
        public string $city,
        public string $zip,
    ) {}

    /** @param  array<string, string>  $data */
    public static function fromArray(array $data): self
    {
        return new self(
            street: $data['street'],
            city: $data['city'],
            zip: $data['zip'],
        );
    }

    /** @return array<string, string> */
    public function toArray(): array
    {
        return [
            'street' => $this->street,
            'city' => $this->city,
            'zip' => $this->zip,
        ];
    }

    public function toLine(): string
    {
        return "{$this->street}, {$this->zip} {$this->city}";
    }
}
