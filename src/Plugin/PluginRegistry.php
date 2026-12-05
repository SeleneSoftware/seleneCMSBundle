<?php

namespace Selene\CMSBundle\Plugin;

use Selene\CMSBundle\Interfaces\PluginInterface;

/**
 * Gives access to the installed Selene CMS plugins, indexed by name.
 */
class PluginRegistry
{
    /**
     * @var array<string, PluginInterface>|null
     */
    private ?array $indexed = null;

    /**
     * @param iterable<PluginInterface> $plugins
     */
    public function __construct(private readonly iterable $plugins = [])
    {
    }

    /**
     * @return array<string, PluginInterface>
     */
    public function all(): array
    {
        if (null !== $this->indexed) {
            return $this->indexed;
        }

        $indexed = [];
        foreach ($this->plugins as $plugin) {
            $name = $plugin->getName();

            if (isset($indexed[$name])) {
                throw new \LogicException(sprintf('The plugin name "%s" is used by both "%s" and "%s".', $name, get_debug_type($indexed[$name]), get_debug_type($plugin)));
            }

            $indexed[$name] = $plugin;
        }

        return $this->indexed = $indexed;
    }

    public function has(string $name): bool
    {
        return isset($this->all()[$name]);
    }

    public function get(string $name): PluginInterface
    {
        return $this->all()[$name] ?? throw new \InvalidArgumentException(sprintf('There is no plugin named "%s".', $name));
    }
}
