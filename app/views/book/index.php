<?php

use app\models\Book;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var app\models\BookSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Книги';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Создание книги', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'title',
            [
                'attribute' => 'authors',
                'format' => 'html',
                'label' => 'Авторы',
                'value' => function ($model) {
                    if (!empty($model->authors)) {
                        $authorNames = ArrayHelper::getColumn($model->authors, 'fio');

                        return implode(', ', $authorNames);
                    }
                    return '<span class="text-muted">Автор не указан</span>';
                },
            ],
            'datePublished',
            'description:ntext',
            'isbn',
            [
                'attribute' => 'photo',
                'format' => 'html',
                'label' => 'Обложка',
                'value' => function ($model) {
                    if ($model->photo) {
                        return Html::img('@web/' . $model->photo, [
                            'style' => 'width:60px; height:auto; border-radius:4px;'
                        ]);
                    }
                    return '<span class="text-muted">Нет фото</span>';
                },
            ],
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Book $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
