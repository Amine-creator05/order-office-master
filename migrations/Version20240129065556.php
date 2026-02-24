<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240129065556 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE account (id INT AUTO_INCREMENT NOT NULL, account_name VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE city (id INT AUTO_INCREMENT NOT NULL, country_id INT NOT NULL, city_name VARCHAR(255) NOT NULL, city_postal_code VARCHAR(255) NOT NULL, INDEX IDX_2D5B0234F92F3E70 (country_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE country (id INT AUTO_INCREMENT NOT NULL, country_name VARCHAR(255) NOT NULL, country_short VARCHAR(255) NOT NULL, country_code VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE depositor (id INT AUTO_INCREMENT NOT NULL, city_id INT DEFAULT NULL, depositor_name VARCHAR(255) NOT NULL, depositor_phone_number VARCHAR(255) DEFAULT NULL, depositor_email VARCHAR(255) DEFAULT NULL, depositor_address VARCHAR(255) DEFAULT NULL, depositor_postal_code VARCHAR(255) DEFAULT NULL, depositor_country VARCHAR(255) DEFAULT NULL, INDEX IDX_9D8D821F8BAC62AF (city_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE entry_bag (id INT AUTO_INCREMENT NOT NULL, depositor_id INT NOT NULL, entry_bag_code VARCHAR(255) NOT NULL, INDEX IDX_E89E1627EB8724B4 (depositor_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE parcel (id INT AUTO_INCREMENT NOT NULL, entry_bag_id INT NOT NULL, recipient_id INT NOT NULL, parcel_bar_code VARCHAR(255) NOT NULL, INDEX IDX_C99B5D60506C9E29 (entry_bag_id), INDEX IDX_C99B5D60E92F8F78 (recipient_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE recipient (id INT AUTO_INCREMENT NOT NULL, account_id INT NOT NULL, city_id INT NOT NULL, recipient_code VARCHAR(255) NOT NULL, recipient_name VARCHAR(255) NOT NULL, recipient_address VARCHAR(255) NOT NULL, recipient_phone_number VARCHAR(255) DEFAULT NULL, recipient_email VARCHAR(255) DEFAULT NULL, INDEX IDX_6804FB499B6B5FBA (account_id), INDEX IDX_6804FB498BAC62AF (city_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE city ADD CONSTRAINT FK_2D5B0234F92F3E70 FOREIGN KEY (country_id) REFERENCES country (id)');
        $this->addSql('ALTER TABLE depositor ADD CONSTRAINT FK_9D8D821F8BAC62AF FOREIGN KEY (city_id) REFERENCES city (id)');
        $this->addSql('ALTER TABLE entry_bag ADD CONSTRAINT FK_E89E1627EB8724B4 FOREIGN KEY (depositor_id) REFERENCES depositor (id)');
        $this->addSql('ALTER TABLE parcel ADD CONSTRAINT FK_C99B5D60506C9E29 FOREIGN KEY (entry_bag_id) REFERENCES entry_bag (id)');
        $this->addSql('ALTER TABLE parcel ADD CONSTRAINT FK_C99B5D60E92F8F78 FOREIGN KEY (recipient_id) REFERENCES recipient (id)');
        $this->addSql('ALTER TABLE recipient ADD CONSTRAINT FK_6804FB499B6B5FBA FOREIGN KEY (account_id) REFERENCES account (id)');
        $this->addSql('ALTER TABLE recipient ADD CONSTRAINT FK_6804FB498BAC62AF FOREIGN KEY (city_id) REFERENCES city (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE city DROP FOREIGN KEY FK_2D5B0234F92F3E70');
        $this->addSql('ALTER TABLE depositor DROP FOREIGN KEY FK_9D8D821F8BAC62AF');
        $this->addSql('ALTER TABLE entry_bag DROP FOREIGN KEY FK_E89E1627EB8724B4');
        $this->addSql('ALTER TABLE parcel DROP FOREIGN KEY FK_C99B5D60506C9E29');
        $this->addSql('ALTER TABLE parcel DROP FOREIGN KEY FK_C99B5D60E92F8F78');
        $this->addSql('ALTER TABLE recipient DROP FOREIGN KEY FK_6804FB499B6B5FBA');
        $this->addSql('ALTER TABLE recipient DROP FOREIGN KEY FK_6804FB498BAC62AF');
        $this->addSql('DROP TABLE account');
        $this->addSql('DROP TABLE city');
        $this->addSql('DROP TABLE country');
        $this->addSql('DROP TABLE depositor');
        $this->addSql('DROP TABLE entry_bag');
        $this->addSql('DROP TABLE parcel');
        $this->addSql('DROP TABLE recipient');
    }
}
