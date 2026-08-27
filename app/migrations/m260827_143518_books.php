<?php

use yii\db\Migration;

/**
 * Создание таблицы с книгами
 */
class m260827_143518_books extends Migration
{
    public function up()
    {
        $this->createTable('books', [
           'id' => $this->primaryKey(),
           'title' => $this->string()->notNull(),
           'datePublished' => $this->date()->notNull(),
           'description' => $this->text()->notNull(),
           'isbn' => $this->string(13)->notNull(),
           'photo' => $this->string()->notNull(),
        ]);
    }

    public function down()
    {
        $this->dropTable('books');
    }
}
