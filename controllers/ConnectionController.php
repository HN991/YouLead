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
    Mentor: {$mentor->name} | {$mentor->phone} | {$mentor->email}
    Mentee: {$mentee->name} | {$mentee->phone} | {$mentee->email}
    Connected On: {$date}
    Connected By: {$user->email} | {$user->username}
    Status: {$model->status}
    Remarks: {$model->remark}
EOM;

            //create os ticket
            $body = <<<EOS
<?xml version="1.0" encoding="UTF-8"?>
<ticket alert="true" autorespond="true" source="API">
    <name>{$mentor->name} - {$mentee->name}</name>
    <email>{$user->email}</email>
    <subject>{$mentor->name} - {$mentee->name}</subject>
    <phone></phone>
    <message type="text/plain"><![CDATA[$message]]></message>
</ticket>
EOS;

            $client = new Client();
            $request = $client->createRequest()
                ->setMethod('POST')
                ->setUrl('http://youlead.lk/mentoring/tickets/api/tickets.xml')
                ->setContent($body)
                ->setHeaders([
                    'X-Api-Key' => '1AC6A3225206A7C44CB41FAA991A290E',
                    'Content-Type' => 'application/xml'
                    ])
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
