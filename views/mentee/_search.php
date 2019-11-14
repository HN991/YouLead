<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\MenteeSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="mentee-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'name') ?>

    <?= $form->field($model, 'age') ?>

    <?= $form->field($model, 'address') ?>

    <?= $form->field($model, 'nic') ?>

    <?php // echo $form->field($model, 'pv') ?>

    <?php // echo $form->field($model, 'company') ?>

    <?php // echo $form->field($model, 'employees_count') ?>

    <?php // echo $form->field($model, 'fb') ?>

    <?php // echo $form->field($model, 'ln') ?>

    <?php // echo $form->field($model, 'tw') ?>

    <?php // echo $form->field($model, 'email') ?>

    <?php // echo $form->field($model, 'phone') ?>

    <?php // echo $form->field($model, 'blocked') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <?php // echo $form->field($model, 'updated_at') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
