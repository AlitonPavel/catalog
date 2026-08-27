<?php

use yii\db\Migration;

/**
 * Создание таблицы связки авторов с книгами
 */
class m260827_150002_author_books extends Migration
{

    public function up()
    {
        // Создаем таблицу связку авторов с книгами
        $this->createTable('author_books', [
            'author_id' => $this->integer()->notNull(),
            'book_id' => $this->integer()->notNull(),
        ]);

        // Делаем составной первичный ключ для таблицы связки авторов с книгами
        $this->addPrimaryKey(
            name: 'author_books_pk',
            table: 'author_books',
            columns: ['author_id', 'book_id']
        );

        // Создаем индекс на ИД автора в таблице связки
        $this->createIndex('idx_author_books_author_id', 'author_books', 'author_id');

        /**
         * Создаем внешний ключ для таблицы авторов,
         * теперь при удалении автора, так же будет удаляться связка
         */
        $this->addForeignKey(
            name: 'fk_author_books_author_id',
            table: 'author_books',
            columns: 'author_id',
            refTable: 'authors',
            refColumns: 'id',
            delete: 'CASCADE',
        );

        // Создаем индекс на ИД книги в таблице связки
        $this->createIndex('idx_author_books_book_id', 'author_books', 'book_id');

        /**
         * Создаем внешний ключ для таблицы с книгами,
         * теперь при удалении книги, так же будет удаляться связка
         */
        $this->addForeignKey(
            name: 'fk_author_books_book_id',
            table: 'author_books',
            columns: 'book_id',
            refTable: 'books',
            refColumns: 'id',
            delete: 'CASCADE',
        );
    }

    public function down()
    {
        $this->dropForeignKey('fk_author_books_author_id', 'author_books');
        $this->dropForeignKey('fk_author_books_book_id', 'author_books');
        $this->dropTable('author_books');
    }
}
