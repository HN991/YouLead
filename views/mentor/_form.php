<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\time\TimePicker;

/* @var $this yii\web\View */
/* @var $model app\models\Mentor */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="mentor-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-xs-12">
        <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
        </div>

        <div class="col-xs-12">
            <table class='table'>
                <tr>
                    <td>
                        <label>Available hours (Days)</label>
                    </td>

                    <td>
                    <?= $form->field($model, 'available_mon')->checkbox(['label'=>'Mon']) ?>
                    </td>

                    <td>
                    <?= $form->field($model, 'available_tue')->checkbox(['label'=>'Tue']) ?>
                    </td>

                    <td>
                    <?= $form->field($model, 'available_wed')->checkbox(['label'=>'Wed']) ?>
                    </td>

                    <td>
                    <?= $form->field($model, 'available_thu')->checkbox(['label'=>'Thu']) ?>
                    </td>

                    <td>
                    <?= $form->field($model, 'available_fri')->checkbox(['label'=>'Fri']) ?>
                    </td>

                    <td>
                    <?= $form->field($model, 'available_sat')->checkbox(['label'=>'Sat']) ?>
                    </td>

                    <td>
                    <?= $form->field($model, 'available_sun')->checkbox(['label'=>'Sun']) ?>
                    </td>

                    <td>
                    <?= $form->field($model, 'available_start')->label('Time start')->widget(TimePicker::classname(), []); ?>
                    </td>

                    <td>
                    <?= $form->field($model, 'available_end')->label('Time end')->widget(TimePicker::classname(), []); ?>
                    </td>
                </tr>
            </table>
        </div>

        <div class="col-xs-6">
            <label>Gender</label>
            <?= $form->field($model, 'gender')->radio(['label' => 'Male', 'value' => 'Male', 'uncheck' => !($model->gender == 'MALE')]) ?>
            <?= $form->field($model, 'gender')->radio(['label' => 'Female', 'value' => 'Female', 'uncheck' => !($model->gender == 'FEMALE')]) ?>
        </div>

        <div class="col-xs-6">
        <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-xs-6">
        <?= $form->field($model, 'phone')->textInput(['maxlength' => true]) ?>
        </div>

        <div class="col-xs-12">
        <?= $form->field($model, 'meet_mentee')->dropDownList([
                '1'=>'Prefer to meet mentee physically',
                '2'=>'Prefer to meet mentee remotely'
        ]) ?>
        </div>

        <div class="col-xs-6">
        <?= $form->field($model, 'details')->textarea(['rows' => 3]) ?>
        </div>
        <div class="col-xs-6">
        <?= $form->field($model, 'interest')->textarea(['rows' => 3]) ?>
        </div>

        <div class="col-xs-12">
        <?= $form->field($model, 'blocked')->checkbox() ?>
        <!-- < ?= $form->field($model, 'created_at')->textInput() ?>

        < ?= $form->field($model, 'updated_at')->textInput() ?> -->
        </div>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
