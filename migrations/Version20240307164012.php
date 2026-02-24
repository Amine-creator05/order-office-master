<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240307164012 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE exit_bag DROP FOREIGN KEY exit_bag_ibfk_1');
        $this->addSql('DROP INDEX account_id ON exit_bag');
        $this->addSql('CREATE INDEX IDX_760A59C09B6B5FBA ON exit_bag (account_id)');
        $this->addSql('ALTER TABLE exit_bag ADD CONSTRAINT exit_bag_ibfk_1 FOREIGN KEY (account_id) REFERENCES account (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE exit_bag DROP FOREIGN KEY FK_760A59C09B6B5FBA');
        $this->addSql('DROP INDEX idx_760a59c09b6b5fba ON exit_bag');
        $this->addSql('CREATE INDEX account_id ON exit_bag (account_id)');
        $this->addSql('ALTER TABLE exit_bag ADD CONSTRAINT FK_760A59C09B6B5FBA FOREIGN KEY (account_id) REFERENCES account (id)');
    }
}
