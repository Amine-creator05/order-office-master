<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240208080930 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE account ADD city_id INT DEFAULT NULL, ADD postal_code_id INT DEFAULT NULL, ADD account_address VARCHAR(255) DEFAULT NULL, ADD account_phone_number VARCHAR(255) DEFAULT NULL, ADD account_email VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE account ADD CONSTRAINT FK_7D3656A48BAC62AF FOREIGN KEY (city_id) REFERENCES city (id)');
        $this->addSql('ALTER TABLE account ADD CONSTRAINT FK_7D3656A4BDBA6A61 FOREIGN KEY (postal_code_id) REFERENCES postal_code (id)');
        $this->addSql('CREATE INDEX IDX_7D3656A48BAC62AF ON account (city_id)');
        $this->addSql('CREATE INDEX IDX_7D3656A4BDBA6A61 ON account (postal_code_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE account DROP FOREIGN KEY FK_7D3656A48BAC62AF');
        $this->addSql('ALTER TABLE account DROP FOREIGN KEY FK_7D3656A4BDBA6A61');
        $this->addSql('DROP INDEX IDX_7D3656A48BAC62AF ON account');
        $this->addSql('DROP INDEX IDX_7D3656A4BDBA6A61 ON account');
        $this->addSql('ALTER TABLE account DROP city_id, DROP postal_code_id, DROP account_address, DROP account_phone_number, DROP account_email');
    }
}
