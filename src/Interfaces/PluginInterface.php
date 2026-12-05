<?php

namespace Selene\CMSBundle\Interfaces;

/**
 * Identifies a Selene CMS plugin.
 *
 * Autoconfigured services implementing this interface are added to the plugin registry.
 */
interface PluginInterface
{
    /**
     * Unique machine name of the plugin, for example "acme_gallery".
     */
    public function getName(): string;

    /**
     * Human readable name of the plugin.
     */
    public function getLabel(): string;
}
