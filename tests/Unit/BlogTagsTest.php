<?php

namespace Selene\CMSBundle\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Selene\CMSBundle\Entity\Blog;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class BlogTagsTest extends TestCase
{
    public function testNewArticleHasNoTags(): void
    {
        $this->assertSame([], (new Blog())->getTags());
    }

    public function testTagsAreNormalized(): void
    {
        $blog = (new Blog())->setTags([' Symfony ', 'symfony', '', null, 'content   management, SEO', 'Éclair', 'éclair', '2026']);

        $this->assertSame(['Symfony', 'content management', 'SEO', 'Éclair', '2026'], $blog->getTags());
    }

    public function testTagsCanBeCleared(): void
    {
        $blog = (new Blog())->setTags(['Symfony']);

        $this->assertSame([], $blog->setTags(null)->getTags());
    }

    public function testMetaTagsAreRendered(): void
    {
        $html = $this->renderMetaTags((new Blog())->setTags(['Symfony', 'CMS']));

        $this->assertStringContainsString('<meta name="keywords" content="Symfony, CMS">', $html);
        $this->assertStringContainsString('<meta property="article:tag" content="Symfony">', $html);
        $this->assertStringContainsString('<meta property="article:tag" content="CMS">', $html);
    }

    public function testMetaTagsAreEscaped(): void
    {
        $html = $this->renderMetaTags((new Blog())->setTags(['"><script>alert(1)</script>']));

        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString('&quot;&gt;&lt;script&gt;', $html);
    }

    public function testNothingIsRenderedWithoutTags(): void
    {
        $this->assertSame('', trim($this->renderMetaTags(new Blog())));
    }

    private function renderMetaTags(Blog $blog): string
    {
        $twig = new Environment(new FilesystemLoader(\dirname(__DIR__, 2).'/templates'), ['strict_variables' => true]);

        return $twig->render('blog/_meta_tags.html.twig', ['blog' => $blog]);
    }
}
