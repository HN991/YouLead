<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use app\models\Connection;

/* @var $this yii\web\View */
/* @var $searchModel app\models\MentorSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Mentors';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mentor-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Mentor', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php Pjax::begin(); ?>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'name',
            /* 'details:ntext',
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
            ], */
            'email:email',
            'phone',
            //'meet_mentee',
            'created_at',
            [
                'label' => 'Currently Mentoring',
                'attribute' => 'id',
                'value' => function($model){ 
                    return Connection::find()->where(['mentor' => $model->id])->count();
                }
            ],
            [
                'attribute' => 'blocked',
                'value' => function($model){ 
                    return $model->blocked == 1 ? 'Yes' : 'No';
                }
            ],
            //'updated_at',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
