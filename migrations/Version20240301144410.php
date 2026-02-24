<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240301144410 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE entry_bag ADD account_id INT NOT NULL, ADD sendor_id INT DEFAULT NULL, ADD value TINYINT(1) DEFAULT NULL');
        $this->addSql('ALTER TABLE entry_bag ADD CONSTRAINT FK_E89E16279B6B5FBA FOREIGN KEY (account_id) REFERENCES account (id)');
        $this->addSql('ALTER TABLE entry_bag ADD CONSTRAINT FK_E89E1627BC94AB3C FOREIGN KEY (sendor_id) REFERENCES depositor (id)');
        $this->addSql('CREATE INDEX IDX_E89E16279B6B5FBA ON entry_bag (account_id)');
        $this->addSql('CREATE INDEX IDX_E89E1627BC94AB3C ON entry_bag (sendor_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE entry_bag DROP FOREIGN KEY FK_E89E16279B6B5FBA');
        $this->addSql('ALTER TABLE entry_bag DROP FOREIGN KEY FK_E89E1627BC94AB3C');
        $this->addSql('DROP INDEX IDX_E89E16279B6B5FBA ON entry_bag');
        $this->addSql('DROP INDEX IDX_E89E1627BC94AB3C ON entry_bag');
        $this->addSql('ALTER TABLE entry_bag DROP account_id, DROP sendor_id, DROP value');
    }
}
