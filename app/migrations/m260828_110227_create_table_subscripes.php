<?php

use yii\db\Migration;

class m260828_110227_create_table_subscripes extends Migration
{
    public function up()
    {
        $this->createTable('{{subscripes}}', [
            'author_id' => $this->integer()->notNull(),
            'phone' => $this->string()->notNull(),
        ]);

        $this->addPrimaryKey(
            name: 'author_phone_pk',
            table: 'subscripes',
            columns: ['author_id', 'phone']
        );

        $this->addForeignKey(
            name: 'fk_authors_author_id',
            table: 'subscripes',
            columns: 'author_id',
            refTable: 'authors',
            refColumns: 'id',
            delete: 'CASCADE',
        );
    }

    public function down()
    {
        $this->dropForeignKey('fk_authors_author_id', 'author_books');
        $this->dropTable('{{subscripes}}');
    }
}
