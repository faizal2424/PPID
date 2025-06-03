<?php
namespace app\modules\api\v1\controllers;

use yii\rest\ActiveController;
use yii\data\ActiveDataProvider;
use Yii;
use app\models\LaporanPpid;

class LaporanPpidController extends ActiveController
{
    public $modelClass = 'app\models\LaporanPpid';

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

        $query = LaporanPpid::find()->where(['status' => 'published']);

        if ($search = Yii::$app->request->get('search')) {
            $query->andFilterWhere(['like', 'title', $search]);
        }

        if ($search = Yii::$app->request->get('category')) {
            $query->andFilterWhere(['like', 'category', $search]);
        }

        $dataProvider =  new ActiveDataProvider([
            'query' => $query->orderBy(['created_at' => SORT_DESC]),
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
            'kategori' => $model->category,
            'title' => $model->title,
            'slug' => $model->slug,
            'tahun' => $model->year,
            'file_laporan' => Yii::$app->request->hostInfo . Yii::getAlias('@web') .'/' .$model->file_path,
            'cover_image' => Yii::$app->request->hostInfo . Yii::getAlias('@web') .'/' .$model->cover_image,
            'highlight' => $model->highlight,
        ], $models);
    
        return [
            'value' => 1,
            'message' => 'success',
            'data' => $data,
        ];
    }


}
