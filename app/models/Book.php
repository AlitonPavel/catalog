<?php

namespace app\models;

use yii\db\ActiveRecord;
use Yii;

/**
 * Сущность Книга
 *
 * @property positive-int $id
 * @property non-empty-string $title
 * @property non-empty-string $datePublished
 * @property non-empty-string $description
 * @property non-empty-string $isbn
 * @property non-empty-string $photo
 *
 * @property AuthorBooks[] $authorBooks
 * @property Authors[] $authors
 */
class Book extends ActiveRecord
{

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{books}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'datePublished', 'description', 'isbn', 'photo'], 'required'],
            [['datePublished'], 'safe'],
            [['description'], 'string'],
            [['title', 'photo'], 'string', 'max' => 255],
            [['isbn'], 'string', 'max' => 13],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ИД',
            'title' => 'Наименование',
            'datePublished' => 'Дата публикации',
            'description' => 'Описание',
            'isbn' => 'Isbn',
            'photo' => 'Фото',
        ];
    }

    /**
     * Получение связки Автор-Книга.
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAuthorBooks()
    {
        return $this->hasMany(AuthorBook::class, ['book_id' => 'id']);
    }

    /**
     * Получение авторов.
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAuthors()
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])->viaTable('author_books', ['book_id' => 'id']);
    }

    public function afterDelete()
    {
        /**
         * Удаляем обложку при удалении книги
         */
        if (file_exists(Yii::getAlias('@webroot/' . $this->photo))) {
            unlink(Yii::getAlias('@webroot/' . $this->photo));
        }

        parent::afterDelete();
    }
}
