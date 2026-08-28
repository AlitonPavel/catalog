<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Book $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Книги', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="book-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'title',
            [
                'label' => 'Авторы',
                'format' => 'raw',
                'value' => function ($model) {
                    if (!empty($model->authors)) {
                        $authorNames = \yii\helpers\ArrayHelper::getColumn($model->authors, 'fio');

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
                'value' => function ($model) {
                    return $model->photo ? Html::img('@web/' . $model->photo, ['width' => '150px']) : 'Нет фото';
                },
            ],
        ],
    ]) ?>

</div>
