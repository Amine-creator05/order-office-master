<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240307195558 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE exit_bag ADD CONSTRAINT FK_760A59C0816C6140 FOREIGN KEY (destination_id) REFERENCES recipient (id)');
        $this->addSql('CREATE INDEX IDX_760A59C0816C6140 ON exit_bag (destination_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE exit_bag DROP FOREIGN KEY FK_760A59C0816C6140');
        $this->addSql('DROP INDEX IDX_760A59C0816C6140 ON exit_bag');
    }
}
