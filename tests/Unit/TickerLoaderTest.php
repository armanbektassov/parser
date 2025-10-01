<?php

declare(strict_types=1);

namespace Tests\Unit;

use Application\ETL\Load\TickerLoader;
use Application\ETL\Transform\Dto\TickerRowDto;
use DateTimeImmutable;
use Domain\Repository\FundamentalsRepository;
use Domain\Repository\TickerRepository;
use Mockery;
use PHPUnit\Framework\TestCase;

final class TickerLoaderTest extends TestCase
{
    private TickerRepository $tickerRepo;
    private FundamentalsRepository $fundamentalsRepo;
    private TickerLoader $loader;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->tickerRepo = Mockery::mock(TickerRepository::class);
        $this->fundamentalsRepo = Mockery::mock(FundamentalsRepository::class);
        
        $this->loader = new TickerLoader(
            $this->tickerRepo,
            $this->fundamentalsRepo
        );
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function testConstructorSetsRepositories(): void
    {
        $this->assertInstanceOf(TickerLoader::class, $this->loader);
    }

    public function testUpsertCreatesNewTickerWhenNotFound(): void
    {
        $symbol = 'AAPL';
        $date = new DateTimeImmutable('2024-01-15');
        $dto = new TickerRowDto($symbol, $date, 1000000.0, 1000000);
        $tickerId = 123;

        $this->tickerRepo->shouldReceive('findIdBySymbol')
            ->once()
            ->with($symbol)
            ->andReturn(null);

        $this->tickerRepo->shouldReceive('create')
            ->once()
            ->with($symbol)
            ->andReturn($tickerId);

        $this->fundamentalsRepo->shouldReceive('upsert')
            ->once()
            ->with($tickerId, $date, 1000000.0, 1000000);

        $result = $this->loader->upsert($dto);

        $this->assertSame($tickerId, $result);
    }

    public function testUpsertUsesExistingTickerWhenFound(): void
    {
        $symbol = 'GOOGL';
        $date = new DateTimeImmutable('2024-01-15');
        $dto = new TickerRowDto($symbol, $date, 2000000.0, 2000000);
        $tickerId = 456;

        $this->tickerRepo->shouldReceive('findIdBySymbol')
            ->once()
            ->with($symbol)
            ->andReturn($tickerId);

        $this->tickerRepo->shouldNotReceive('create');

        $this->fundamentalsRepo->shouldReceive('upsert')
            ->once()
            ->with($tickerId, $date, 2000000.0, 2000000);

        $result = $this->loader->upsert($dto);

        $this->assertSame($tickerId, $result);
    }

    public function testUpsertMethodExists(): void
    {
        $this->assertTrue(method_exists(TickerLoader::class, 'upsert'));
    }

    public function testUpsertReturnsInt(): void
    {
        $reflection = new \ReflectionClass(TickerLoader::class);
        $method = $reflection->getMethod('upsert');
        
        $this->assertSame('int', $method->getReturnType()->getName());
    }

    public function testUpsertAcceptsTickerRowDto(): void
    {
        $reflection = new \ReflectionClass(TickerLoader::class);
        $method = $reflection->getMethod('upsert');
        $parameters = $method->getParameters();
        
        $this->assertCount(1, $parameters);
        $this->assertSame('dto', $parameters[0]->getName());
        $this->assertSame('Application\\ETL\\Transform\\Dto\\TickerRowDto', $parameters[0]->getType()->getName());
    }
}
