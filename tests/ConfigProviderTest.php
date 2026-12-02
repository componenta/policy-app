<?php
declare(strict_types=1);

use Componenta\Config\ConfigFactory;
use Componenta\Config\Environment;
use Componenta\Policy\App\ConfigProvider;
use Componenta\Policy\ConfigProvider as PolicyConfigProvider;

it('leaves application configuration unchanged during migration', function (): void {
    $composition = (new ConfigFactory())->create(
        new Environment([]),
        static fn (): array => ['kept' => true],
        new ConfigProvider(),
    );
    expect($composition->config->toArray())->toBe(['kept' => true])
        ->and($composition->dependencies->sections)->toBe([]);
});

it('preserves the native Policy provider configuration and service registrations', function (): void {
    $nativeConfig = (new PolicyConfigProvider())();
    $native = static fn (): array => $nativeConfig;
    $factory = new ConfigFactory();
    $environment = new Environment([]);
    $baseline = $factory->create($environment, $native);
    $migrated = $factory->create($environment, $native, new ConfigProvider());

    expect($baseline->dependencies->sections)->not->toBe([])
        ->and($migrated->config->toArray())->toBe($baseline->config->toArray())
        ->and($migrated->dependencies->sections)->toBe($baseline->dependencies->sections);
});
