<?php

namespace Selene\CMSBundle\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Selene\CMSBundle\Interfaces\PluginInterface;
use Selene\CMSBundle\Plugin\PluginRegistry;

class PluginRegistryTest extends TestCase
{
    public function testEmptyRegistry(): void
    {
        $registry = new PluginRegistry();

        $this->assertSame([], $registry->all());
        $this->assertFalse($registry->has('missing'));
    }

    public function testPluginsAreIndexedByName(): void
    {
        $plugin = $this->createPlugin('gallery');
        // A generator can only be read once, so this also covers repeated lookups.
        $registry = new PluginRegistry((static fn () => yield $plugin)());

        $this->assertTrue($registry->has('gallery'));
        $this->assertSame($plugin, $registry->get('gallery'));
        $this->assertSame(['gallery' => $plugin], $registry->all());
    }

    public function testUnknownPluginThrows(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        (new PluginRegistry())->get('missing');
    }

    public function testDuplicateNameThrows(): void
    {
        $registry = new PluginRegistry([$this->createPlugin('gallery'), $this->createPlugin('gallery')]);

        $this->expectException(\LogicException::class);

        $registry->all();
    }

    private function createPlugin(string $name): PluginInterface
    {
        $plugin = $this->createMock(PluginInterface::class);
        $plugin->method('getName')->willReturn($name);

        return $plugin;
    }
}
