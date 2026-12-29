<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261229114857 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE blocage (id INT AUTO_INCREMENT NOT NULL, bloqueur_id INT NOT NULL, bloque_id INT NOT NULL, UNIQUE INDEX blocage_unique (bloqueur_id, bloque_id), INDEX IDX_92F33C42C4A9DF7F (bloqueur_id), INDEX IDX_92F33C42A929EBC (bloque_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE blocage ADD CONSTRAINT FK_92F33C42C4A9DF7F FOREIGN KEY (bloqueur_id) REFERENCES profil (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE blocage ADD CONSTRAINT FK_92F33C42A929EBC FOREIGN KEY (bloque_id) REFERENCES profil (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE blocage DROP FOREIGN KEY FK_92F33C42C4A9DF7F');
        $this->addSql('ALTER TABLE blocage DROP FOREIGN KEY FK_92F33C42A929EBC');
        $this->addSql('DROP TABLE blocage');
    }
}
