<?php

namespace Selene\CMSBundle\Twig;

use Selene\CMSBundle\Entity\Blog;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class BlogMetaExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [
            new TwigFunction('getBlogMetaTags', [$this, 'getBlogMetaTags'], ['is_safe' => ['html']]),
        ];
    }

    /**
     * Builds the SEO meta tags for an article, to be placed in the HTML header.
     * Returns an empty string when the article has no tags.
     */
    public function getBlogMetaTags(Blog $blog): string
    {
        $tags = $blog->getTags();

        if ([] === $tags) {
            return '';
        }

        $lines = [sprintf('<meta name="keywords" content="%s">', $this->escape(implode(', ', $tags)))];
        foreach ($tags as $tag) {
            $lines[] = sprintf('<meta property="article:tag" content="%s">', $this->escape($tag));
        }

        return implode("\n", $lines);
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, \ENT_QUOTES | \ENT_SUBSTITUTE, 'UTF-8');
    }
}
