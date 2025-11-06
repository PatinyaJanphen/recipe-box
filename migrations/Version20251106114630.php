<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251106114630 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE user DROP reset_otp, DROP reset_otp_expire, DROP otp_verifly_email, DROP otp_verifly_emai_expire');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE user ADD reset_otp VARCHAR(6) DEFAULT NULL, ADD reset_otp_expire DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD otp_verifly_email VARCHAR(6) DEFAULT NULL, ADD otp_verifly_emai_expire DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
    }
}
