<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251027075943 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE programs CHANGE progname progname VARCHAR(255) NOT NULL, CHANGE progdesc progdesc VARCHAR(2500) NOT NULL, CHANGE image image VARCHAR(255) NOT NULL, CHANGE status status INT NOT NULL');
        $this->addSql('ALTER TABLE tamlabs CHANGE startupname startupname VARCHAR(255) NOT NULL, CHANGE productname productname VARCHAR(255) NOT NULL, CHANGE productdescription productdescription VARCHAR(1500) NOT NULL, CHANGE image image VARCHAR(255) NOT NULL, CHANGE status status INT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE programs CHANGE progname progname VARCHAR(255) DEFAULT NULL, CHANGE progdesc progdesc VARCHAR(2500) DEFAULT NULL, CHANGE image image VARCHAR(255) DEFAULT NULL, CHANGE status status INT DEFAULT NULL');
        $this->addSql('ALTER TABLE tamlabs CHANGE startupname startupname VARCHAR(255) DEFAULT NULL, CHANGE productname productname VARCHAR(255) DEFAULT NULL, CHANGE productdescription productdescription VARCHAR(1500) DEFAULT NULL, CHANGE image image VARCHAR(255) DEFAULT NULL, CHANGE status status INT DEFAULT NULL');
    }
}
