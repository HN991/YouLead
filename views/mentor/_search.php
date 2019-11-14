<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\MentorSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="mentor-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'name') ?>

    <?= $form->field($model, 'details') ?>

    <?= $form->field($model, 'interest') ?>

    <?= $form->field($model, 'available_mon') ?>

    <?php // echo $form->field($model, 'available_tue') ?>

    <?php // echo $form->field($model, 'available_wed') ?>

    <?php // echo $form->field($model, 'available_thu') ?>

    <?php // echo $form->field($model, 'available_fri') ?>

    <?php // echo $form->field($model, 'available_sat') ?>

    <?php // echo $form->field($model, 'available_sun') ?>

    <?php // echo $form->field($model, 'available_start') ?>

    <?php // echo $form->field($model, 'available_end') ?>

    <?php // echo $form->field($model, 'email') ?>

    <?php // echo $form->field($model, 'phone') ?>

    <?php // echo $form->field($model, 'meet_mentee') ?>

    <?php // echo $form->field($model, 'blocked') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <?php // echo $form->field($model, 'updated_at') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
