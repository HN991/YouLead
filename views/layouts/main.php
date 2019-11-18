<?php

/* @var $this \yii\web\View */
/* @var $content string */

use app\widgets\Alert;
use yii\helpers\Html;
use yii\bootstrap\Nav;
use yii\bootstrap\NavBar;
use yii\widgets\Breadcrumbs;
use app\assets\AppAsset;
use app\models\User;
use Da\User\Model\Profile;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody(); ?>

<?php 

$user = false;
if (Yii::$app->user){
    $user = User::findOne(Yii::$app->user->id);
    if ($user) $profile = Profile::findOne(['user_id' => $user->id]);
}
?>

<div class="wrap">
    <?php
    NavBar::begin([
        'brandLabel' => Yii::$app->name,
        'brandUrl' => Yii::$app->homeUrl,
        'options' => [
            'class' => 'navbar-inverse navbar-fixed-top',
        ],
    ]);

    $menuItems = [];
    if (!Yii::$app->user->isGuest) {
    
        $menuItems = [
            ['label' => 'Mentor', 'url' => ['/mentor']],
            ['label' => 'Mentee', 'url' => ['/mentee']],
            ['label' => 'Connection', 'url' => ['/connection']],
            //['label' => 'About', 'url' => ['/site/about']],
            //['label' => 'Contact', 'url' => ['/site/contact']],
        ];

        $usermenu = [
            'label' => (isset($profile) && $profile->name)? $profile->name : $user->username,
            'options' => [],
            'items' => []
        ];

        $usermenu['items'] = [
            ['label'=>'Profile settings', 'url'=>['/user/settings/account']],
            ['label'=>'Management', 'url'=>['/user/admin'], 'visible' => Yii::$app->user->can("admin")],       
            ['label'=>'Logout', 'url'=>['/user/security/logout'], 'linkOptions' => ['data-method' => 'post']],
            //['label'=>'Registration', 'url'=>['/user-management/auth/registration']],
        ];

        $menuItems[] = $usermenu;

        /* $menuItems[] = '<li>'
            . Html::beginForm(['/site/logout'], 'post')
            . Html::submitButton(
                'Logout (' . Yii::$app->user->identity->username . ')',
                ['class' => 'btn btn-link logout']
            )
            . Html::endForm()
            . '</li>'; */
    }
    
    echo Nav::widget([
        'options' => ['class' => 'navbar-nav navbar-right'],
        'items' => $menuItems,
    ]);
    
    NavBar::end();
    ?>

    <div class="container">
        <?= Breadcrumbs::widget([
            'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
        ]) ?>
        <?= Alert::widget() ?>
        <?= $content ?>
    </div>
</div>

<footer class="footer">
    <div class="container">
        <p class="pull-left">&copy; Headstart Pvt. Ltd. <?= date('Y') ?></p>

        <!-- <p class="pull-right">< ?= Yii::powered() ?></p> -->
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
