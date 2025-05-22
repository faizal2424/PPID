<?php

namespace app\modules\api\v1\controllers;

use Yii;
use yii\rest\ActiveController;
use yii\data\ActiveDataProvider;
use app\models\DaftarInformasiPublik;
use yii\filters\Cors;

class DaftarInformasiPublikOpdController extends ActiveController
{
    public $modelClass = 'app\models\DaftarInformasiPublik';

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // remove authentication filter
        $auth = $behaviors['authenticator'] ?? null;
        unset($behaviors['authenticator']);

        // add CORS filter
        $behaviors['corsFilter'] = [
            'class' => Cors::class,
        ];

        // re-add authentication filter
        if ($auth) {
            $behaviors['authenticator'] = $auth;
            $behaviors['authenticator']['except'] = ['options'];
        }

        return $behaviors;
    }

    public function actions()
    {
        $actions = parent::actions();
        unset($actions['create'], $actions['update'], $actions['delete']);
        $actions['index']['prepareDataProvider'] = [$this, 'prepareDataProvider'];
        return $actions;
    }

    public function actionDetail($uuid)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $model = DaftarInformasiPublik::findOne(['uuid' => $uuid]);

        if ($model === null) {
            throw new \yii\web\NotFoundHttpException("Data tidak ditemukan untuk UUID: $uuid");
        }

        return  $this->safeUtf8([
            'value' => 1,
            'message' => 'success',
            'data' => [
                'id' => $model->uuid,
                'nama_opd' => $model->fkOpd->nama_opd,
                'nama_dokumen' => $model->nama_dokumen,
                'tahun_pembuatan' => $model->tahun_dokumen,
                'file_core' => base64_encode($model->file_core), // <--- di-encode base64 dulu,
                'file_mime' => $model->file_mime,
                'file_extension' => $model->file_type,
                'tipe_file' => $model->tipe_dokumen,
                'ukuran_file' => $model->file_size,
                'link' => $model->link_url ?? 'Tidak tersedia',
            ],
        ]);
    }


    public function prepareDataProvider()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $query = DaftarInformasiPublik::find()->orderBy(['id' => SORT_ASC]);
        $params = Yii::$app->request->queryParams;

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 0],
        ]);

        $models = $dataProvider->getModels();

        if (empty($models)) {
            return [
                'value' => 0,
                'message' => 'Data tidak ditemukan',
                'data' => [],
            ];
        }

        $data = array_map(function ($model) {
            return [
                'id' => $model->uuid,
                'nama_opd' => $model->fkOpd->nama_opd,
                'nama_dokumen' => $model->nama_dokumen,
                'tahun_pembuatan' => $model->tahun_dokumen,
                'file_core' => base64_encode($model->file_core), // <--- di-encode base64 dulu,
                'file_extension' => $model->file_type,
                'tipe_file' => $model->tipe_dokumen,
                'ukuran_file' => $model->file_size,
                'link' => $model->link_url ?? 'Tidak tersedia',
            ];
        }, $models);

        return $this->safeUtf8([
            'value' => 1,
            'message' => 'success',
            'data' => $data,
        ]);
    }
    /**
     * Fungsi untuk mengkonversi encoding ke UTF-8
     * @param mixed $value Nilai yang akan dikonversi
     * @return mixed Nilai yang sudah dikonversi
     */
    private function safeUtf8($value) {
        if (is_array($value)) {
            foreach ($value as $k => $v) {
                $value[$k] = $this->safeUtf8($v);
            }
        } elseif (is_string($value)) {
            // convert encoding ke UTF-8
            $value = mb_convert_encoding($value, 'UTF-8', 'UTF-8');
        }
        return $value;
    }


}
