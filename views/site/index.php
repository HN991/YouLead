<?php

/* @var $this yii\web\View */

$this->title = 'My Yii Application';

if (Yii::$app->user->isGuest) {
    header('location: index.php?r=user/security/login');
    return;
}
?>
<div class="site-index">

    <div class="jumbotron">
        <h1>Welcome!</h1>
    </div>

    <div class="body-content">

        <div class="row">
            <div class="col-lg-4 text-center">
                <h2>Mentors</h2>

                <p><a class="btn btn-default" href="index.php?r=mentor/create">Create Mentor &raquo;</a></p>
            </div>
            <div class="col-lg-4 text-center">
                <h2>Mentee</h2>

                <p><a class="btn btn-default" href="index.php?r=mentee/create">Create Mentee &raquo;</a></p>
            </div>
            <div class="col-lg-4 text-center">
                <h2>Connection</h2>

                <p><a class="btn btn-default" href="index.php?r=connection/create">Create Connection &raquo;</a></p>
            </div>
        </div>

    </div>
</div>
