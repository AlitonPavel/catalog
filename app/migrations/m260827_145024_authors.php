<?php

use yii\db\Migration;

/**
 * Создание таблицы с авторами
 */
class m260827_145024_authors extends Migration
{
    public function up()
    {
        $this->createTable('authors', [
            'id' => $this->primaryKey(),
            'fio' => $this->string()->notNull(),
        ]);
    }

    public function down()
    {
        $this->dropTable('authors');
    }
}
