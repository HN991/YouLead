<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\Mentor */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Mentors', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="mentor-view">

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
            'name',
            'gender',
            'details:ntext',
            'interest:ntext',
            [
                'label'=>'Available days',
                'value' => function($model){ 
                    $rets = [];
                    if ($model->available_mon == 1) $rets[] = "Mon";
                    if ($model->available_tue == 1) $rets[] = "Tue";
                    if ($model->available_wed == 1) $rets[] = "Wed";
                    if ($model->available_thu == 1) $rets[] = "Thu";
                    if ($model->available_fri == 1) $rets[] = "Fri";
                    if ($model->available_sat == 1) $rets[] = "Sat";
                    if ($model->available_sun == 1) $rets[] = "Sun";
                    return implode(", ", $rets);
                }
            ],
            [
                'label'=>'Available hours',
                'value' => function($model){
                    return $model->available_start . " - " . $model->available_end;
                }
            ],
            'email:email',
            'phone',
            [
                'label'=>'Meeting Preference',
                'attribute' => 'meet_mentee',
                'value' => function($model){
                        $m = 'Not Specified';
                        switch ($model->meet_mentee){
                            case 2: $m = 'Remote';break;
                            case 1: $m = 'In person';break;
                        }
                        return $m;
                }
            ], 
            [
                'attribute' => 'blocked',
                'value' => function($model){ 
                    return $model->blocked == 1 ? 'Yes' : 'No';
                }
            ],
            'created_at',
            'updated_at',
        ],
    ]) ?>

</div>
