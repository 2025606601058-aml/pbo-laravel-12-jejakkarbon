<?php

namespace Tests\Unit;

use App\Domain\Emission\ElectricityEmission;
use App\Domain\Emission\EmissionSource;
use App\Domain\Emission\TransportEmission;
use App\Domain\Offset\RecyclingOffset;
use App\Domain\Offset\TreePlantingOffset;
use App\Exceptions\InvalidEmissionInputException;
use PHPUnit\Framework\TestCase;

class EmissionPolymorphismTest extends TestCase
{
    public function test_transport_dibagi_penumpang(): void
    {
        $this->assertEquals(10.0, (new TransportEmission(100, 0.2, 2))->calculate());
    }

    public function test_listrik_dikurangi_energi_terbarukan(): void
    {
        $this->assertEquals(5.0, (new ElectricityEmission(10, 1.0, 50))->calculate());
    }

    public function test_polymorphism_lewat_parent(): void
    {
        foreach ([new TransportEmission(10, 0.1), new ElectricityEmission(10, 0.1)] as $source) {
            $this->assertInstanceOf(EmissionSource::class, $source);
            $this->assertGreaterThan(0, $source->calculate());
        }
    }

    public function test_abstract_class_tidak_bisa_diinstansiasi(): void
    {
        $this->expectException(\Error::class);
        $class = EmissionSource::class;
        new $class(1, 1);
    }
    public function test_input_negatif_melempar_exception(): void
    {
        $this->expectException(InvalidEmissionInputException::class);
        new TransportEmission(-5, 0.1);
    }

    public function test_implementasi_interface_offset(): void
    {
        $this->assertEquals(3.0, (new RecyclingOffset())->calculateOffset(2));
        $this->assertEquals(42.0, (new TreePlantingOffset())->calculateOffset(2));
    }
}
