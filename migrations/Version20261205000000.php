<?php

declare(strict_types=1);

namespace Selene\CMSBundle\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\DBAL\Types\Types;
use Doctrine\Migrations\AbstractMigration;

final class Version20261205000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Selene CMS: add tags to blog articles';
    }

    public function up(Schema $schema): void
    {
        $this->abortIf(!$schema->hasTable('blog'), 'The "blog" table does not exist.');

        $blog = $schema->getTable('blog');
        $this->skipIf($blog->hasColumn('tags'), 'The "blog.tags" column already exists.');

        $blog->addColumn('tags', Types::JSON, ['notnull' => false]);
    }

    public function down(Schema $schema): void
    {
        $this->skipIf(!$schema->getTable('blog')->hasColumn('tags'), 'The "blog.tags" column does not exist.');

        $schema->getTable('blog')->dropColumn('tags');
    }
}
