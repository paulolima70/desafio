<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261228213048 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX UNIQ_1CDFAB8254BD530C ON pessoa');
        $this->addSql('ALTER TABLE pessoa CHANGE nome nome VARCHAR(255) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1CDFAB825A425330 ON pessoa (cpf_cnpj)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX UNIQ_1CDFAB825A425330 ON pessoa');
        $this->addSql('ALTER TABLE pessoa CHANGE nome nome VARCHAR(18) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1CDFAB8254BD530C ON pessoa (nome)');
    }
}
