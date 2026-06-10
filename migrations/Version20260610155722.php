<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260610155722 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Extract reusable document matching rules from stapling-specific configuration.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql(<<<SQL
            CREATE TABLE rule_config (
                id INT AUTO_INCREMENT NOT NULL,
                slug VARCHAR(255) NOT NULL,
                name VARCHAR(255) NOT NULL,
                type VARCHAR(255) NOT NULL,
                PRIMARY KEY(id)
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);

        $this->addSql(<<<SQL
            CREATE TABLE rule (
                id INT AUTO_INCREMENT NOT NULL,
                config_id INT NOT NULL,
                glue_operator VARCHAR(255) NOT NULL,
                comparison_operator VARCHAR(255) NOT NULL,
                value VARCHAR(255) NOT NULL,
                metadata VARCHAR(255) NOT NULL,
                optional TINYINT(1) DEFAULT 0 NOT NULL,
                type VARCHAR(255) NOT NULL,
                INDEX IDX_46D8ACCC24DB0683 (config_id), PRIMARY KEY(id)
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);

        $this->addSql(<<<SQL
            INSERT INTO rule_config (id, slug, name, type)
            SELECT id, slug, slug, "stapling"
            FROM stapling_config
        SQL);

        $this->addSql(<<<SQL
            INSERT INTO rule (
                id,
                config_id,
                glue_operator,
                comparison_operator,
                value,
                metadata,
                optional,
                type
            )
            SELECT
                id,
                stapling_config_id,
                glue_operator,
                comparison_operator,
                value,
                metadata,
                0,
                "stapling"
            FROM stapling_rule
        SQL);

        $this->addSql(<<<SQL
            ALTER TABLE rule ADD CONSTRAINT FK_46D8ACCC24DB0683 FOREIGN KEY (config_id) REFERENCES rule_config (id)
        SQL);

        $this->addSql(<<<SQL
            ALTER TABLE stapling_rule DROP FOREIGN KEY FK_2E41CA93DF339496
        SQL);
        $this->addSql(<<<SQL
            DROP TABLE stapling_rule
        SQL);
        $this->addSql(<<<SQL
            DROP TABLE stapling_config
        SQL);
    }

    public function down(Schema $schema): void
    {
        $this->addSql(<<<SQL
            CREATE TABLE stapling_config (
                id INT AUTO_INCREMENT NOT NULL,
                slug VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`,
                PRIMARY KEY(id)
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\'
        SQL);

        $this->addSql(<<<SQL
            CREATE TABLE stapling_rule (
                id INT AUTO_INCREMENT NOT NULL,
                stapling_config_id INT DEFAULT NULL,
                glue_operator VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`,
                comparison_operator VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`,
                value VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`,
                metadata VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`,
                INDEX IDX_2E41CA93DF339496 (stapling_config_id),
                PRIMARY KEY(id)
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' 
        SQL);

        $this->addSql(<<<SQL
            INSERT INTO stapling_config (id, slug)
            SELECT id, slug
            FROM rule_config
            WHERE type = "stapling"
        SQL);

        $this->addSql(<<<SQL
            INSERT INTO stapling_rule (
                id,
                stapling_config_id,
                glue_operator,
                comparison_operator,
                value,
                metadata
            )
            SELECT
                id,
                config_id,
                glue_operator,
                comparison_operator,
                value,
                metadata
            FROM rule
            WHERE type = "stapling"
        SQL);

        $this->addSql(<<<SQL
            ALTER TABLE stapling_rule
            ADD CONSTRAINT FK_2E41CA93DF339496
            FOREIGN KEY (stapling_config_id)
            REFERENCES stapling_config (id) ON UPDATE NO ACTION ON DELETE NO ACTION
        SQL);

        $this->addSql(<<<SQL
            ALTER TABLE rule DROP FOREIGN KEY FK_46D8ACCC24DB0683
        SQL);
        $this->addSql(<<<SQL
            DROP TABLE rule
        SQL);
        $this->addSql(<<<SQL
            DROP TABLE rule_config
        SQL);
    }
}
