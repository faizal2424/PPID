<?php
namespace app\modules\api\v1\controllers;

use yii\rest\ActiveController;
use yii\data\ActiveDataProvider;
use Yii;
use app\models\AplikasiOpd;

class AplikasiOpdController extends ActiveController
{
    public $modelClass = 'app\models\AplikasiOpd';
    public function beforeAction($action)
    {
        $headerToken = Yii::$app->request->headers->get('Authorization');

        // Harus berupa "Bearer <token>"
        if (strpos($headerToken, 'Bearer ') !== 0) {
            return $this->unauthorizedResponse();
        }

        $providedToken = trim(str_replace('Bearer', '', $headerToken));

        $secretKey = Yii::$app->params['whyalwaysme'] ?? 'default-secret';
        $currentInterval = floor(time() / 300); // Token berlaku per 5 menit
        $expectedToken = hash('sha256', $secretKey . $currentInterval);

        if ($providedToken !== $expectedToken) {
            return $this->unauthorizedResponse();
        }

        return parent::beforeAction($action);
    }

    private function unauthorizedResponse()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        Yii::$app->response->statusCode = 403;
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
        return false;
    }
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // remove authentication filter
        $auth = $behaviors['authenticator'];
        unset($behaviors['authenticator']);
        
        // add CORS filter
        $behaviors['corsFilter'] = [
            'class' => \yii\filters\Cors::class,
        ];
        
        // re-add authentication filter
        $behaviors['authenticator'] = $auth;
        // avoid authentication on CORS-pre-flight requests (HTTP OPTIONS method)
        $behaviors['authenticator']['except'] = ['options'];

        return $behaviors;
    }

    public function actions()
    {
        $actions = parent::actions();
        
        // Nonaktifkan aksi create, update, delete
        unset($actions['create'], $actions['update'], $actions['delete']);
        
        // Sesuaikan data provider untuk index
        $actions['index']['prepareDataProvider'] = [$this, 'prepareDataProvider'];
        return $actions;
    }

    public function prepareDataProvider()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $query = AplikasiOpd::find();

        if ($search = Yii::$app->request->get('search')) {
            $query->andFilterWhere(['like', 'judul', $search]);
        }

        $dataProvider =  new ActiveDataProvider([
            'query' => $query->orderBy(['created_at' => SORT_ASC]),
            'pagination' => [
                'pageSize' => Yii::$app->request->get('per-page', 100),
            ],
        ]);

        $models = $dataProvider->getModels();
    
        if (empty($models)) {
            return [
                'value' => 0,
                'message' => 'Data tidak ditemukan',
                'data' => [],
            ];
        }

        // Format data
        $data = array_map(fn($model) => [
            'id' => $model->id,
            'opd' => $model->opd,
            'nama_aplikasi' => $model->nama_aplikasi,
            'versi_aplikasi' => $model->versi_aplikasi,
            'fungsi' => $model->fungsi,
            'sub_domain' => $model->sub_domain,
            'status' => $model->status,
        ], $models);
    
        return [
            'value' => 1,
            'message' => 'success',
            'data' => $data,
        ];
    }


}
