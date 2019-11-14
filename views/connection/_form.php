<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Mentor;
use app\models\Mentee;
use kartik\date\DatePicker;

/* @var $this yii\web\View */
/* @var $model app\models\Connection */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="connection-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-xs-6">
        <?= $form->field($model, 'mentor')->dropdownList(ArrayHelper::map(Mentor::find()->asArray()->all(), 'id', 'name'), ['prompt'=>'', 'options' => ["$model->mentor"=>['selected'=>true]] ]); ?>
        </div>

        <div class="col-xs-6">
        <?= $form->field($model, 'mentee')->dropdownList(ArrayHelper::map(Mentee::find()->asArray()->all(), 'id', 'name'), ['prompt'=>'', 'options' => ["$model->mentee"=>['selected'=>true]] ]); ?>
        </div>

        <div class="col-xs-6">
            <?= $form->field($model, 'status')->textInput(['maxlength' => true]) ?>
        </div>

        <div class="col-xs-6">
            <?= $form->field($model, 'connect_date')->widget(DatePicker::classname(), [
                'options' => ['placeholder' => 'Enter connection date ...', 'autocomplete'=>'off'],
                'pluginOptions' => [
                    'autoclose'=>true,
                    'orientation'=>'bottom',
                ]
            ]); ?>
        </div>

        <div class="col-xs-12">
            <?= $form->field($model, 'remark')->textarea(['rows' => 3]) ?>
        </div>

        <!-- < ?= $form->field($model, 'created_at')->textInput() ?>

        < ?= $form->field($model, 'updated_at')->textInput() ?> -->

        <div class="form-group col-xs-12">
            <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>
