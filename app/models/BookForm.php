<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\web\UploadedFile;

/**
 * Форма книги
 */
class BookForm extends Model
{
    public $id;
    public $title;
    public $datePublished;
    public $description;
    public $isbn;
    public $photo;

    /**
     * @var array Список идентификаторов авторов
     */
    public $authorIds = [];

    private ?Book $_book = null;

    public function rules()
    {
        return [
            [['title', 'datePublished', 'description', 'isbn'], 'required'],
            [['datePublished'], 'safe'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 255],
            [['isbn'], 'string', 'max' => 13],
            [['authorIds'], 'safe'],
            [['photo'], 'image',
                'extensions' => 'png, jpg, jpeg, gif',
                'maxSize' => 1024 * 1024 * 2,
            ],
        ];
    }

    public function attributeLabels()
    {
        return [
            'title' => 'Название книги',
            'datePublished' => 'Дата публикации',
            'description' => 'Описание',
            'isbn' => 'ISBN',
            'photo' => 'Обложка',
            'authorIds' => 'Авторы',
        ];
    }

    public function isNewRecord()
    {
        return $this->_book === null || $this->_book->isNewRecord;
    }

    public function loadFromBook(Book $book)
    {
        $this->_book = $book;
        $this->id = $book->id;
        $this->title = $book->title;
        $this->datePublished = $book->datePublished;
        $this->description = $book->description;
        $this->isbn = $book->isbn;

        $this->authorIds = array_column($book->authors, 'id');
    }

    public function save(Book $book)
    {
        if (!$this->validate()) {
            return false;
        }

        $this->_book = $book;

        $book->title = $this->title;
        $book->datePublished = $this->datePublished;
        $book->description = $this->description;
        $book->isbn = $this->isbn;

        $file = UploadedFile::getInstance($this, 'photo');

        if ($file) {
            $filename = uniqid() . '.' . $file->extension;
            $dir = Yii::getAlias('@webroot/uploads/');

            if (!is_dir($dir)) {
                mkdir($dir, 0775, true);
            }

            if (!$book->isNewRecord && $book->photo && file_exists(Yii::getAlias('@webroot/' . $book->photo))) {
                unlink(Yii::getAlias('@webroot/' . $book->photo));
            }

            $book->photo = 'uploads/' . $filename;
            $file->saveAs($dir . $filename);
        }

        if ($book->photo === null || $book->photo === '') {
            $this->addError('photo', 'Не загружена обложка книги.');
            return false;
        }

        if ($book->save(false)) {
            $this->saveAuthors($book);
            return true;
        }

        return false;
    }

    private function saveAuthors(Book $book)
    {
        AuthorBook::deleteAll(['book_id' => $book->id]);

        if (is_array($this->authorIds)) {
            foreach ($this->authorIds as $authorId) {
                $author = Author::findOne($authorId);
                if ($author) {
                    $book->link('authors', $author);
                }
            }
        }
    }
}
