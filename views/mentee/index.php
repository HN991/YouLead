<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use app\models\Connection;
use app\models\Mentor;


/* @var $this yii\web\View */
/* @var $searchModel app\models\MenteeSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Mentees';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mentee-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Mentee', ['create'], ['class' => 'btn btn-success']) ?>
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
            //'age',
            //'address:ntext',
            //'nic',
            //'pv',
            //'company',
            //'employees_count',
            //'fb',
            //'ln',
            //'tw',
            //'email:email',
            'phone',
            'created_at',
            [
                'label' => 'Currently Mentor',
                'attribute' => 'id',
                'value' => function($model){
                    $cons = Connection::findAll(['mentee' => $model->id]);
                    if(count($cons) > 0){
                        $ret = [];
                        foreach ($cons as $key => $value) {
                            if($m = Mentor::findOne(['id' => $value->mentor])){
                                $ret[] = $m->name;
                            }
                        }
                        return implode(", ", $ret);
                    }
                    return 'N/A';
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
