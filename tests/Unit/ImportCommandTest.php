<?php

declare(strict_types=1);

namespace Tests\Unit;

use Infrastructure\Console\ImportCommand;
use PHPUnit\Framework\TestCase;

final class ImportCommandTest extends TestCase
{
    public function testConstructorExists(): void
    {
        $reflection = new \ReflectionClass(ImportCommand::class);
        $constructor = $reflection->getConstructor();
        
        $this->assertNotNull($constructor);
        $this->assertCount(1, $constructor->getParameters());
    }

    public function testHandleMethodExists(): void
    {
        $this->assertTrue(method_exists(ImportCommand::class, 'handle'));
    }

    public function testHandleReturnsInt(): void
    {
        $reflection = new \ReflectionClass(ImportCommand::class);
        $method = $reflection->getMethod('handle');
        
        $this->assertSame('int', $method->getReturnType()->getName());
    }

    public function testClassIsFinal(): void
    {
        $reflection = new \ReflectionClass(ImportCommand::class);
        
        $this->assertTrue($reflection->isFinal());
    }
}

