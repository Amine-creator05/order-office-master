<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240208093407 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE depositor_depositor_type (depositor_id INT NOT NULL, depositor_type_id INT NOT NULL, INDEX IDX_E2A1C9DCEB8724B4 (depositor_id), INDEX IDX_E2A1C9DC80AE5115 (depositor_type_id), PRIMARY KEY(depositor_id, depositor_type_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE depositor_type (id INT AUTO_INCREMENT NOT NULL, type_name_short VARCHAR(255) NOT NULL, type_name_full VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE depositor_depositor_type ADD CONSTRAINT FK_E2A1C9DCEB8724B4 FOREIGN KEY (depositor_id) REFERENCES depositor (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE depositor_depositor_type ADD CONSTRAINT FK_E2A1C9DC80AE5115 FOREIGN KEY (depositor_type_id) REFERENCES depositor_type (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE depositor_depositor_type DROP FOREIGN KEY FK_E2A1C9DCEB8724B4');
        $this->addSql('ALTER TABLE depositor_depositor_type DROP FOREIGN KEY FK_E2A1C9DC80AE5115');
        $this->addSql('DROP TABLE depositor_depositor_type');
        $this->addSql('DROP TABLE depositor_type');
    }
}
