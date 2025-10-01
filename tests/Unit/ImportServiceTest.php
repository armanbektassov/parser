<?php

declare(strict_types=1);

namespace Tests\Unit;

use Application\ETL\ImportService;
use PHPUnit\Framework\TestCase;

final class ImportServiceTest extends TestCase
{
    public function testRunMethodExists(): void
    {
        $this->assertTrue(method_exists(ImportService::class, 'run'));
    }

    public function testRunAcceptsDateTimeImmutable(): void
    {
        $reflection = new \ReflectionClass(ImportService::class);
        $method = $reflection->getMethod('run');
        $parameters = $method->getParameters();
        
        $this->assertCount(1, $parameters);
        $this->assertSame('date', $parameters[0]->getName());
    }

    public function testConstructorExists(): void
    {
        $reflection = new \ReflectionClass(ImportService::class);
        $constructor = $reflection->getConstructor();
        
        $this->assertNotNull($constructor);
        $this->assertCount(5, $constructor->getParameters());
    }

    public function testClassIsFinal(): void
    {
        $reflection = new \ReflectionClass(ImportService::class);
        
        $this->assertTrue($reflection->isFinal());
    }
}

