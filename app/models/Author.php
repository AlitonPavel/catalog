<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Сущность Автор.
 *
 * @property positive-int $id
 * @property non-empty-string $fio
 *
 * @property AuthorBooks[] $authorBooks
 * @property Books[] $books
 */
class Author extends ActiveRecord
{

    /**
     * Поле для отчета
     */
    public $books_count;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{authors}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fio'], 'required'],
            [['fio'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ИД',
            'fio' => 'ФИО',
        ];
    }

    /**
     * Получение связки Автор-Книга.
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAuthorBooks()
    {
        return $this->hasMany(AuthorBook::class, ['author_id' => 'id']);
    }

    /**
     * Получение книг автора.
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBooks()
    {
        return $this->hasMany(Book::class, ['id' => 'book_id'])->viaTable('author_books', ['author_id' => 'id']);
    }

}
