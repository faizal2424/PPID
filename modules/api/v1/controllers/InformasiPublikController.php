<?php

namespace app\modules\api\v1\controllers;
use Yii;
use yii\rest\ActiveController;
use app\models\InformasiPublik;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\filters\Cors;
use yii\filters\auth\HttpBasicAuth;

class InformasiPublikController extends ActiveController
{
    public $modelClass = 'app\models\InformasiPublik';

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

        $query = InformasiPublik::find()
            ->where(['is_aktif' => 1])
            ->orderBy(['id' => SORT_ASC]);

        $params = Yii::$app->request->queryParams;

        // Filter berdasarkan kategori_enum (jika tersedia)
        if (!empty($params['kategori'])) {
            $query->andFilterWhere(['like', 'kategori_enum', $params['kategori']]);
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

        // Ubah ke array karena buildTree pakai array
        $allItems = array_map(function ($model) {
            $data = $model->toArray();
            $data['url_eksternal'] = $model->informasiDetail->url_eksternal ?? null;
            return $data;
        }, $models);

        $data = $this->buildTree($allItems);

        return [
            'value' => 1,
            'message' => 'success',
            'data' => $data,
        ];
    }

    protected function buildTree(array $elements, $parentId = null)
    {
        $branch = [];

        foreach ($elements as $element) {
            if ($element['parent_id'] == $parentId) {
                $children = $this->buildTree($elements, $element['id']);
                $node = [
                    'id' => $element['id'],
                    'judul' => $element['judul'],
                    'deskripsi' => $element['deskripsi'],
                    'kategori' => $element['kategori_enum'],
                    'url' => $element['url_eksternal'], // dari relasi InformasiPublikDetail

                ];
                if (!empty($children)) {
                    $node['children'] = $children;
                }
                $branch[] = $node;
            }
        }

        return $branch;
    }

    
}