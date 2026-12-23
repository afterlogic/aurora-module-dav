<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Capsule\Manager as Capsule;

class ConvertAdavCardsTableToUtf8mb4 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $connection = Capsule::connection();
        $tableName = $connection->getTablePrefix() . 'adav_cards';
        $converted = $connection->selectFromWriteConnection(
            "SELECT 1
             FROM information_schema.TABLES AS t
             WHERE t.TABLE_SCHEMA = ?
               AND t.TABLE_NAME = ?
               AND t.TABLE_COLLATION = 'utf8mb4_unicode_ci'
               AND NOT EXISTS (
                   SELECT 1
                   FROM information_schema.COLUMNS AS c
                   WHERE c.TABLE_SCHEMA = t.TABLE_SCHEMA
                     AND c.TABLE_NAME = t.TABLE_NAME
                     AND c.COLLATION_NAME <> t.TABLE_COLLATION
               )",
            [$connection->getDatabaseName(), $tableName]
        );

        if ($converted) {
            return;
        }

        $connection->statement(
            "ALTER TABLE {$tableName} CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $prefix = Capsule::connection()->getTablePrefix();
        Capsule::connection()->statement(
            "ALTER TABLE {$prefix}adav_cards CONVERT TO CHARACTER SET utf8 COLLATE utf8_general_ci"
        );
    }
}
