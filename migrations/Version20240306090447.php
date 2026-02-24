<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240306090447 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE entry_bag ADD lot_code VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE parcel DROP FOREIGN KEY FK_C99B5D60506C9E29');
        $this->addSql('ALTER TABLE parcel ADD CONSTRAINT FK_C99B5D60506C9E29 FOREIGN KEY (entry_bag_id) REFERENCES entry_bag (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE parcel DROP FOREIGN KEY FK_C99B5D60506C9E29');
        $this->addSql('ALTER TABLE parcel ADD CONSTRAINT FK_C99B5D60506C9E29 FOREIGN KEY (entry_bag_id) REFERENCES entry_bag (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE entry_bag DROP lot_code');
    }
}
