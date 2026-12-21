<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261221212752 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE comarca (id INT AUTO_INCREMENT NOT NULL, nome VARCHAR(100) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE parte (id INT AUTO_INCREMENT NOT NULL, polo VARCHAR(10) NOT NULL, processo_id INT NOT NULL, pessoa_id INT NOT NULL, INDEX IDX_9D9412AFAAA822D2 (processo_id), INDEX IDX_9D9412AFDF6FA0A5 (pessoa_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE pessoa (id INT AUTO_INCREMENT NOT NULL, nome VARCHAR(18) NOT NULL, cpf_cnpj VARCHAR(18) NOT NULL, UNIQUE INDEX UNIQ_1CDFAB8254BD530C (nome), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE processo (id INT AUTO_INCREMENT NOT NULL, numero VARCHAR(25) NOT NULL, classe VARCHAR(100) NOT NULL, data_distribuicao DATE NOT NULL, situacao VARCHAR(30) NOT NULL, serventia_id INT NOT NULL, INDEX IDX_16E5B82D250E0F23 (serventia_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE serventia (id INT AUTO_INCREMENT NOT NULL, nome VARCHAR(150) NOT NULL, comarca_id INT NOT NULL, INDEX IDX_46F9531EBE4D4658 (comarca_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE parte ADD CONSTRAINT FK_9D9412AFAAA822D2 FOREIGN KEY (processo_id) REFERENCES processo (id)');
        $this->addSql('ALTER TABLE parte ADD CONSTRAINT FK_9D9412AFDF6FA0A5 FOREIGN KEY (pessoa_id) REFERENCES pessoa (id)');
        $this->addSql('ALTER TABLE processo ADD CONSTRAINT FK_16E5B82D250E0F23 FOREIGN KEY (serventia_id) REFERENCES serventia (id)');
        $this->addSql('ALTER TABLE serventia ADD CONSTRAINT FK_46F9531EBE4D4658 FOREIGN KEY (comarca_id) REFERENCES comarca (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE parte DROP FOREIGN KEY FK_9D9412AFAAA822D2');
        $this->addSql('ALTER TABLE parte DROP FOREIGN KEY FK_9D9412AFDF6FA0A5');
        $this->addSql('ALTER TABLE processo DROP FOREIGN KEY FK_16E5B82D250E0F23');
        $this->addSql('ALTER TABLE serventia DROP FOREIGN KEY FK_46F9531EBE4D4658');
        $this->addSql('DROP TABLE comarca');
        $this->addSql('DROP TABLE parte');
        $this->addSql('DROP TABLE pessoa');
        $this->addSql('DROP TABLE processo');
        $this->addSql('DROP TABLE serventia');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
