<?php
namespace app\modules\api\v1\controllers;

use yii\rest\ActiveController;
use yii\data\ActiveDataProvider;
use Yii;
use app\models\HeroSlider;

class SliderController extends ActiveController
{
    public $modelClass = 'app\models\HeroSlider';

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
        $data = array_map(fn($model) => [
            'id' => $model->id,
            'title' => $model->judul,
            'image_source' => Yii::$app->request->hostInfo . Yii::getAlias('@web') .'/' .$model->image_path,
            'urutan' => $model->sort_order,

            
        ], $models);
    
        return [
            'value' => 1,
            'message' => 'success',
            'data' => $data,
        ];
    }


}
