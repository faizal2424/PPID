<?php

namespace app\modules\api\v1\controllers;
use Yii;
use yii\rest\ActiveController;
use app\models\Opd;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\filters\Cors;
use yii\filters\auth\HttpBasicAuth;

class OpdController extends ActiveController
{
    public $modelClass = 'app\models\Opd';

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
    
        $query = Opd::find();
        $params = Yii::$app->request->queryParams;
    
        // Terapkan filter jika tersedia
        if (!empty($params['jenis'])) {
            $query->andFilterWhere(['like', 'jenis', $params['jenis']]);
        }
    
        if (!empty($params['nama_opd'])) {
            $query->andFilterWhere(['like', 'nama_opd', $params['nama_opd']]);
        }
    
        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 0],
            'sort' => ['defaultOrder' => ['id' => SORT_ASC]],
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
            'jenis_opd' => $model->jenis,
            'nama_opd' => $model->jenis === 'KECAMATAN' ? 'KEC. ' . $model->nama_opd : $model->nama_opd,
            'alamat' => $model->alamat,
            'kontak' => [
                'telepon' => $model->phone ?? null,
                'whatsapp' => $model->nomor_wa ?? null,
                'email' => $model->email ?? null,
                'website' => $model->website 
                    ? (str_starts_with($model->website, 'http') ? $model->website : 'https://' . $model->website)
                    : null,
            ],
        ], $models);
    
        return [
            'value' => 1,
            'message' => 'success',
            'data' => $data,
        ];
    }
    
}