<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use app\models\Mentor;
use app\models\Mentee;

/* @var $this yii\web\View */
/* @var $searchModel app\models\ConnectionSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Connections';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="connection-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Connection', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php Pjax::begin(); ?>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            //'id',
            [
                'attribute' => 'mentor',
                'value' => function($model){
                    if($m = Mentor::findOne(['id' => $model->mentor])){
                        return $m->name;
                    }
                    return 'N/A';
                }
            ],[
                'attribute' => 'mentee',
                'value' => function($model){
                    if($m = Mentee::findOne(['id' => $model->mentee])){
                        return $m->name;
                    }
                    return 'N/A';
                }
            ],
            'status',
            'connect_date',
            'remark:ntext',
            //'created_at',
            //'updated_at',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
