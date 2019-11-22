<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Mentee */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="mentee-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-xs-12">
            <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'address')->textarea(['rows' => 3]) ?>
        </div>

        <div class="col-xs-4">
        <?= $form->field($model, 'age')->textInput() ?>
        </div>
        <div class="col-xs-4">
            <label>Gender</label>
            <?= $form->field($model, 'gender')->radio(['label' => 'Male', 'value' => 'Male', 'uncheck' => !($model->gender == 'MALE')]) ?>
            <?= $form->field($model, 'gender')->radio(['label' => 'Female', 'value' => 'Female', 'uncheck' => !($model->gender == 'FEMALE')]) ?>
        </div>
        <div class="col-xs-4">
        <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>
        </div>

        <div class="col-xs-4">
        <?= $form->field($model, 'phone')->textInput(['maxlength' => true]) ?>
        </div>

        <div class="col-xs-4">
        <?= $form->field($model, 'nic')->label('NIC')->textInput(['maxlength' => true]) ?>
        </div>

        <div class="col-xs-4">
        <?= $form->field($model, 'pv')->label('PV Number')->textInput(['maxlength' => true]) ?>
        </div>

        <div class="col-xs-12">
            <div class="row">
                <div class="col-xs-6">
                <?= $form->field($model, 'company')->label('Name of the company')->textInput(['maxlength' => true]) ?>
                </div>

                <div class="col-xs-6">
                <?= $form->field($model, 'employees_count')->label('Number of employees')->textInput() ?>
                </div>
            </div>
        </div>

        <div class="col-xs-12" style="margin-top: 20px;">
            <div class="row">
                <div class="col-xs-12">
                    <label>Social media links</label>
                </div>
                <div class="col-xs-4">
                <?= $form->field($model, 'fb')->label('Facebook')->textInput(['maxlength' => true]) ?>
                </div>

                <div class="col-xs-4">
                <?= $form->field($model, 'ln')->label('Linkdin')->textInput(['maxlength' => true]) ?>
                </div>

                <div class="col-xs-4">
                <?= $form->field($model, 'tw')->label('Tweeter')->textInput(['maxlength' => true]) ?>
                </div>
            </div>
        </div>

        <div class="col-xs-6">
            <?= $form->field($model, 'about_business')->textarea(['rows' => 3]) ?>
        </div>
        <div class="col-xs-6">
            <?= $form->field($model, 'help_with')->textarea(['rows' => 3]) ?>
        </div>
        <div class="col-xs-6">
            <?= $form->field($model, 'special_requests')->textarea(['rows' => 3]) ?>
        </div>


        <div class="col-xs-12">
        <?= $form->field($model, 'blocked')->checkbox() ?>
        </div>

        <!-- < ?= $form->field($model, 'created_at')->textInput() ?>

        < ?= $form->field($model, 'updated_at')->textInput() ?> -->
    </div>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
