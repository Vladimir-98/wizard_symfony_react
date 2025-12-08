<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20251208131650 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE entity (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, namespace VARCHAR(255) NOT NULL, is_wizard TINYINT(1) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE entity_field (id INT AUTO_INCREMENT NOT NULL, field_name VARCHAR(255) DEFAULT NULL, column_name VARCHAR(255) DEFAULT NULL, label_en VARCHAR(255) DEFAULT NULL, label_ru VARCHAR(255) DEFAULT NULL, type VARCHAR(255) DEFAULT NULL, target_entity VARCHAR(255) DEFAULT NULL, setter VARCHAR(255) DEFAULT NULL, getter VARCHAR(255) DEFAULT NULL, adder VARCHAR(255) DEFAULT NULL, is_removed TINYINT(1) NOT NULL, has_is TINYINT(1) NOT NULL, entity_id INT NOT NULL, INDEX IDX_F70170A181257D5D (entity_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE entity_field_setting (id INT AUTO_INCREMENT NOT NULL, category VARCHAR(255) DEFAULT NULL, value VARCHAR(255) DEFAULT NULL, type VARCHAR(255) DEFAULT NULL, label VARCHAR(255) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE test_category (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE test_order (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) DEFAULT NULL, order_sum INT DEFAULT NULL, created_at DATETIME NOT NULL, test_category_id INT DEFAULT NULL, INDEX IDX_FEF735934D38265C (test_category_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE test_order_people (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) DEFAULT NULL, people_sum INT DEFAULT NULL, created_at DATETIME DEFAULT NULL, orders_id INT DEFAULT NULL, INDEX IDX_C71F9AC3CFFE9AD6 (orders_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE wizard (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, description LONGTEXT DEFAULT NULL, created_at DATETIME NOT NULL, chart VARCHAR(255) DEFAULT \'pie\' NOT NULL, entity_id INT DEFAULT NULL, INDEX IDX_2986D63C81257D5D (entity_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE wizard_condition (id INT AUTO_INCREMENT NOT NULL, value VARCHAR(255) DEFAULT NULL, wizard_id INT DEFAULT NULL, parent_id INT DEFAULT NULL, entity_field_id INT DEFAULT NULL, logic_id INT DEFAULT NULL, operator_id INT DEFAULT NULL, type_id INT DEFAULT NULL, INDEX IDX_2AE9834998899D61 (wizard_id), INDEX IDX_2AE98349727ACA70 (parent_id), INDEX IDX_2AE98349E6C3BBF0 (entity_field_id), INDEX IDX_2AE98349AED83880 (logic_id), INDEX IDX_2AE98349584598A3 (operator_id), INDEX IDX_2AE98349C54C8C93 (type_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE entity_field ADD CONSTRAINT FK_F70170A181257D5D FOREIGN KEY (entity_id) REFERENCES entity (id)');
        $this->addSql('ALTER TABLE test_order ADD CONSTRAINT FK_FEF735934D38265C FOREIGN KEY (test_category_id) REFERENCES test_category (id)');
        $this->addSql('ALTER TABLE test_order_people ADD CONSTRAINT FK_C71F9AC3CFFE9AD6 FOREIGN KEY (orders_id) REFERENCES test_order (id)');
        $this->addSql('ALTER TABLE wizard ADD CONSTRAINT FK_2986D63C81257D5D FOREIGN KEY (entity_id) REFERENCES entity (id)');
        $this->addSql('ALTER TABLE wizard_condition ADD CONSTRAINT FK_2AE9834998899D61 FOREIGN KEY (wizard_id) REFERENCES wizard (id)');
        $this->addSql('ALTER TABLE wizard_condition ADD CONSTRAINT FK_2AE98349727ACA70 FOREIGN KEY (parent_id) REFERENCES wizard_condition (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE wizard_condition ADD CONSTRAINT FK_2AE98349E6C3BBF0 FOREIGN KEY (entity_field_id) REFERENCES entity_field (id)');
        $this->addSql('ALTER TABLE wizard_condition ADD CONSTRAINT FK_2AE98349AED83880 FOREIGN KEY (logic_id) REFERENCES entity_field_setting (id)');
        $this->addSql('ALTER TABLE wizard_condition ADD CONSTRAINT FK_2AE98349584598A3 FOREIGN KEY (operator_id) REFERENCES entity_field_setting (id)');
        $this->addSql('ALTER TABLE wizard_condition ADD CONSTRAINT FK_2AE98349C54C8C93 FOREIGN KEY (type_id) REFERENCES entity_field_setting (id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE entity_field DROP FOREIGN KEY FK_F70170A181257D5D');
        $this->addSql('ALTER TABLE test_order DROP FOREIGN KEY FK_FEF735934D38265C');
        $this->addSql('ALTER TABLE test_order_people DROP FOREIGN KEY FK_C71F9AC3CFFE9AD6');
        $this->addSql('ALTER TABLE wizard DROP FOREIGN KEY FK_2986D63C81257D5D');
        $this->addSql('ALTER TABLE wizard_condition DROP FOREIGN KEY FK_2AE9834998899D61');
        $this->addSql('ALTER TABLE wizard_condition DROP FOREIGN KEY FK_2AE98349727ACA70');
        $this->addSql('ALTER TABLE wizard_condition DROP FOREIGN KEY FK_2AE98349E6C3BBF0');
        $this->addSql('ALTER TABLE wizard_condition DROP FOREIGN KEY FK_2AE98349AED83880');
        $this->addSql('ALTER TABLE wizard_condition DROP FOREIGN KEY FK_2AE98349584598A3');
        $this->addSql('ALTER TABLE wizard_condition DROP FOREIGN KEY FK_2AE98349C54C8C93');
        $this->addSql('DROP TABLE entity');
        $this->addSql('DROP TABLE entity_field');
        $this->addSql('DROP TABLE entity_field_setting');
        $this->addSql('DROP TABLE test_category');
        $this->addSql('DROP TABLE test_order');
        $this->addSql('DROP TABLE test_order_people');
        $this->addSql('DROP TABLE wizard');
        $this->addSql('DROP TABLE wizard_condition');
    }
}
