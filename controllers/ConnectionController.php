<?php

namespace app\controllers;

use app\models\Mentee;
use app\models\Mentor;
use app\models\User;
use Yii;
use app\models\Connection;
use app\models\ConnectionSearch;
use yii\httpclient\Client;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * ConnectionController implements the CRUD actions for Connection model.
 */
class ConnectionController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all Connection models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ConnectionSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Connection model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Connection model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Connection();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {

            $mentee = Mentee::findOne($model->mentee);
            $mentor = Mentor::findOne($model->mentor);
            $date = date('Y-m-d H:i');
            $user = User::findOne(Yii::$app->user->id);
            $message = <<<EOM
New Connection Made:
<ul>
    <li>Mentor: {$mentor->name} | {$mentor->phone} | {$mentor->email}</li>
    <li>Mentee: {$mentee->name} | {$mentee->phone} | {$mentee->email}</li>
    <li>Connected On: {$date}</li>
    <li>Connected By: {$user->id} | {$user->email} | {$user->username}</li>
</ul>
EOM;


            //create os ticket
            $body = <<<EOS
{
    "alert": true,
    "autorespond": true,
    "source": "API",
    "name": "N{$mentor->name} - {$mentee->name}",
    "email": "api@osticket.com",
    "phone": "",
    "subject": "{$mentor->name} - {$mentee->name}",
    "message": "$message",
}
EOS;

            $client = new Client();
            $request = $client->createRequest()
                ->setMethod('POST')
                ->setUrl('/api/tickets.json')
                ->setContent($body)
                ->setHeaders(['X-Api-Key' => '7E5FC7D77B68BF3E74BDFD93B2D3C489'])
                ->send();
            var_dump($request);

            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Connection model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Connection model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Connection model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Connection the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Connection::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
