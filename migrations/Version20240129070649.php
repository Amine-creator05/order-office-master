<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240129070649 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE depositor ADD depositor_code VARCHAR(255) NOT NULL, DROP depositor_postal_code, DROP depositor_country');
        $this->addSql('ALTER TABLE entry_bag ADD lot_number VARCHAR(255) NOT NULL, ADD receipt_date DATE NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE depositor ADD depositor_postal_code VARCHAR(255) DEFAULT NULL, ADD depositor_country VARCHAR(255) DEFAULT NULL, DROP depositor_code');
        $this->addSql('ALTER TABLE entry_bag DROP lot_number, DROP receipt_date');
    }
}
