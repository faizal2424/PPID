<?php
namespace app\modules\api\v1\controllers;

use yii\rest\ActiveController;
use yii\data\ActiveDataProvider;
use Yii;
use yii\helpers\Url;
use app\models\HeroSlider;
use app\components\ApiHelper;
class SliderController extends ActiveController
{
    public $modelClass = 'app\models\HeroSlider';
     public function beforeAction($action)
    {
        $authHeader = Yii::$app->request->headers->get('Authorization');

        // Pastikan Authorization header ada
        if (empty($authHeader) || !preg_match('/^Bearer\s+(\S+)$/', $authHeader, $matches)) {
            return ApiHelper::unauthorized();
        }

        $providedToken = $matches[1];

        // Gunakan key rahasia dari params
        $secretKey = Yii::$app->params['whyalwaysme'] ?? null;

        if (empty($secretKey)) {
            Yii::error('Secret key (whyalwaysme) tidak diset di params.php', __METHOD__);
            return ApiHelper::unauthorized('Konfigurasi server tidak lengkap');
        }

        // Token berlaku setiap 5 menit
        $currentInterval = floor(time() / 300);
        $expectedToken = hash('sha256', $secretKey . $currentInterval);

        // Untuk toleransi waktu: cek juga interval sebelumnya (grace period)
        $previousToken = hash('sha256', $secretKey . ($currentInterval - 1));

        if (!hash_equals($expectedToken, $providedToken) && !hash_equals($previousToken, $providedToken)) {
            return ApiHelper::unauthorized('Token tidak valid atau kedaluwarsa');
        }

        return parent::beforeAction($action);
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
        // Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $query = HeroSlider::find()->where(['status' => 'aktif']);

        if ($search = Yii::$app->request->get('search')) {
            $query->andFilterWhere(['like', 'judul', $search]);
        }

        $dataProvider =  new ActiveDataProvider([
            'query' => $query->orderBy(['sort_order' => SORT_ASC]),
            'pagination' => [
                'pageSize' => Yii::$app->request->get('per-page', 10),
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
       /* $data = array_map(fn($model) => [
            'id' => $model->id,
            'title' => $model->judul,
            'image_source' => Yii::$app->request->hostInfo . Yii::getAlias('@web') .'/' .$model->image_path,
            'urutan' => $model->sort_order,

            
        ], $models);*/

$data = array_map(fn($model) => [
    'id' => $model->id,
    'title' => $model->judul,
	'image_source' => str_replace('http://', 'https://', Yii::$app->request->hostInfo) . Yii::getAlias('@web') . '/' . $model->image_path,

    //'image_source' => Url::to('@web/' . $model->image_path, true),
    'urutan' => $model->sort_order,
], $models);
    
        return [
            'value' => 1,
            'message' => 'success',
            'data' => $data,
        ];
    }


}
