<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251114055207 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE programs CHANGE progdesc progdesc LONGTEXT NOT NULL');
        $this->addSql('ALTER TABLE tamlabs CHANGE productdescription productdescription LONGTEXT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE programs CHANGE progdesc progdesc VARCHAR(2500) NOT NULL');
        $this->addSql('ALTER TABLE tamlabs CHANGE productdescription productdescription VARCHAR(1500) NOT NULL');
    }
}
