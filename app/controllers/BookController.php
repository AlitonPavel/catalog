<?php

namespace app\controllers;

use app\models\Book;
use app\models\BookForm;
use app\models\BookSearch;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * Контроллер для CRUD Книг
 */
class BookController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
                'access' => [
                    'class' => AccessControl::class,
                    'rules' => [
                        [
                            'actions' => ['index', 'view'],
                            'allow' => true,
                            'roles' => ['?', '@'],
                        ],
                        [
                            'actions' => ['create', 'update', 'delete'],
                            'allow' => true,
                            'roles' => ['user'],
                        ],
                    ],
                ],
            ]
        );
    }

    /**
     * Вывод всех книг.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new BookSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Просмотр книги.
     *
     * @param positive-int $id ИД
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Создание книги.
     */
    public function actionCreate()
    {
        $book = new Book();
        $model = new BookForm();

        if ($model->load($this->request->post()) && $model->save($book)) {
            return $this->redirect(['view', 'id' => $book->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'bookModel' => $book,
        ]);
    }

    /**
     * Редактирование книги.
     *
     * @param positive-int $id ИД
     */
    public function actionUpdate($id)
    {
        $book = $this->findModel($id);

        $model = new BookForm();
        $model->loadFromBook($book);

        if ($model->load($this->request->post()) && $model->save($book)) {
            return $this->redirect(['view', 'id' => $book->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'book' => $book,
        ]);
    }

    /**
     * Удаление книги.
     *
     * @param positive-int $id ИД
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Поиск книги по идентификатору
     *
     * @param positive-int $id ИД
     */
    protected function findModel($id)
    {
        if (($model = Book::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
