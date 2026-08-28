<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Author;

/** @var yii\web\View $this */
/** @var app\models\BookForm $model */
/** @var app\models\Book $book */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="book-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'authorIds')->listBox(
        ArrayHelper::map(Author::find()->all(), 'id', 'fio'),
        ['multiple' => true, 'size' => 6, 'class' => 'form-control']
    )->label('Авторы книги (Ctrl для выбора нескольких)') ?>

    <?= $form->field($model, 'datePublished')->input('date', [
        'class' => 'form-control'
    ]) ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'isbn')->textInput(['maxlength' => true]) ?>

    <?php if (!$model->isNewRecord() && $book->photo): ?>
        <div class="form-group">
            <label class="control-label">Текущая обложка</label>
            <div style="margin-bottom: 15px;">
                <?= Html::img('@web/' . $book->photo, [
                    'style' => 'width: 150px; max-height: 200px; object-fit: cover; border-radius: 4px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);'
                ]) ?>
            </div>
        </div>
    <?php endif; ?>

    <?= $form->field($model, 'photo')->fileInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
