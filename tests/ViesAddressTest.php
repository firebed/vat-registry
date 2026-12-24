<?php

namespace Tests;

use Firebed\VatRegistry\VatEntity;
use Firebed\VatRegistry\VIES;
use PHPUnit\Framework\TestCase;

class ViesAddressTest extends TestCase
{
    public function test_greek_address_is_split_and_kept_whole()
    {
        $entity = $this->entityWithAddress("ΑΙΟΛΟΥ 86 10559 - ΑΘΗΝΑ\n");

        $this->assertSame('ΑΙΟΛΟΥ 86 10559 - ΑΘΗΝΑ', $entity->address);
        $this->assertSame('ΑΙΟΛΟΥ', $entity->street);
        $this->assertSame('86', $entity->streetNumber);
        $this->assertSame('10559', $entity->postcode);
        $this->assertSame('ΑΘΗΝΑ', $entity->city);
    }

    public function test_foreign_address_is_kept_as_returned()
    {
        $entity = $this->entityWithAddress("Rue de la Loi 12\n1000 Bruxelles");

        $this->assertSame("Rue de la Loi 12\n1000 Bruxelles", $entity->address);
    }

    private function entityWithAddress(string $address): VatEntity
    {
        $vies = new class extends VIES {
            public string $address;

            protected function request(string $countryCode, string $vatNumber)
            {
                return (object) [
                    'countryCode' => $countryCode,
                    'vatNumber'   => $vatNumber,
                    'valid'       => true,
                    'name'        => 'TEST',
                    'address'     => $this->address,
                ];
            }
        };
        $vies->address = $address;

        return $vies->handle('BE', '0123456789');
    }
}
