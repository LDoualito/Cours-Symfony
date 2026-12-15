<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261209161205 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE prise ADD auteur_id INT NOT NULL');
        $this->addSql('ALTER TABLE prise ADD CONSTRAINT FK_800A308860BB6FE6 FOREIGN KEY (auteur_id) REFERENCES user (id)');
        $this->addSql('CREATE INDEX IDX_800A308860BB6FE6 ON prise (auteur_id)');
        $this->addSql('ALTER TABLE user ADD pseudo VARCHAR(50) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE prise DROP FOREIGN KEY FK_800A308860BB6FE6');
        $this->addSql('DROP INDEX IDX_800A308860BB6FE6 ON prise');
        $this->addSql('ALTER TABLE prise DROP auteur_id');
        $this->addSql('ALTER TABLE user DROP pseudo');
    }
}
