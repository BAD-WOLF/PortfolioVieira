<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\DBAL\Types\Types;
use Doctrine\Migrations\AbstractMigration;

// Escrita com o Schema do DBAL, e não com SQL direto, para servir no SQLite e no MySQL
final class Version20261225120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Cria as tabelas de voo e usuário';
    }

    public function up(Schema $schema): void
    {
        $voo = $schema->createTable('voo');
        $voo->addColumn('id', Types::INTEGER, ['autoincrement' => true]);
        $voo->addColumn('numero', Types::STRING, ['length' => 6]);
        $voo->addColumn('origem', Types::STRING, ['length' => 80]);
        $voo->addColumn('destino', Types::STRING, ['length' => 80]);
        $voo->addColumn('partida', Types::DATETIME_IMMUTABLE);
        $voo->addColumn('situacao', Types::STRING, ['length' => 20]);
        $voo->setPrimaryKey(['id']);
        $voo->addUniqueIndex(['numero', 'partida'], 'uk_voo_partida');
        $voo->addIndex(['partida'], 'ix_voo_partida');

        $usuario = $schema->createTable('usuario');
        $usuario->addColumn('id', Types::INTEGER, ['autoincrement' => true]);
        $usuario->addColumn('email', Types::STRING, ['length' => 180]);
        $usuario->addColumn('papeis', Types::JSON);
        $usuario->addColumn('senha', Types::STRING, ['length' => 255]);
        $usuario->setPrimaryKey(['id']);
        $usuario->addUniqueIndex(['email'], 'uk_usuario_email');
    }

    public function down(Schema $schema): void
    {
        $schema->dropTable('usuario');
        $schema->dropTable('voo');
    }
}
