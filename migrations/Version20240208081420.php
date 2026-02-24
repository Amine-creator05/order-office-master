<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240208081420 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE depositor ADD postal_code_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE depositor ADD CONSTRAINT FK_9D8D821FBDBA6A61 FOREIGN KEY (postal_code_id) REFERENCES postal_code (id)');
        $this->addSql('CREATE INDEX IDX_9D8D821FBDBA6A61 ON depositor (postal_code_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE depositor DROP FOREIGN KEY FK_9D8D821FBDBA6A61');
        $this->addSql('DROP INDEX IDX_9D8D821FBDBA6A61 ON depositor');
        $this->addSql('ALTER TABLE depositor DROP postal_code_id');
    }
}
