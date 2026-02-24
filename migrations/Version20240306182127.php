<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240306182127 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE exit_bag (id INT AUTO_INCREMENT NOT NULL, lot_code VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, destination_document VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE parcel ADD exit_bag_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE parcel ADD CONSTRAINT FK_C99B5D607C425C05 FOREIGN KEY (exit_bag_id) REFERENCES exit_bag (id)');
        $this->addSql('CREATE INDEX IDX_C99B5D607C425C05 ON parcel (exit_bag_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE parcel DROP FOREIGN KEY FK_C99B5D607C425C05');
        $this->addSql('DROP TABLE exit_bag');
        $this->addSql('DROP INDEX IDX_C99B5D607C425C05 ON parcel');
        $this->addSql('ALTER TABLE parcel DROP exit_bag_id');
    }
}
