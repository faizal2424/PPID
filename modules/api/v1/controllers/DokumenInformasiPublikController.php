<?php

namespace app\modules\api\v1\controllers;

use Yii;
use yii\rest\ActiveController;
use yii\data\ActiveDataProvider;
use app\models\DokumenInformasiPublik;
use yii\filters\Cors;

class DokumenInformasiPublikController extends ActiveController
{
    public $modelClass = 'app\models\DokumenInformasiPublik';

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

    public function prepareDataProvider()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $query = DokumenInformasiPublik::find()->orderBy(['tanggal_dibuat' => SORT_DESC]);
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
                'tanggal' => $model->tanggal_dibuat,
                'kategori' => $model->kategori->nama,
                'nama_opd' => $model->fkOpd->nama_opd,
                'judul' => $model->nama_dokumen,
                'keterangan' => $model->keterangan_dokumen,
                'tipe_dokumen' => $model->tipe_dokumen,
                'ukuran_file' => $model->file_size,
                'link' => $model->jenis_media ?? 'Tidak tersedia',
            ];
        }, $models);

        return [
            'value' => 1,
            'message' => 'success',
            'data' => $data,
        ];
    }

    public function actionDetail($uuid)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $model = DokumenInformasiPublik::findOne(['uuid' => $uuid]);

        if ($model === null) {
            throw new \yii\web\NotFoundHttpException("Data tidak ditemukan untuk UUID: $uuid");
        }

        return  $this->safeUtf8([
            'value' => 1,
            'message' => 'success',
            'data' => [
                'id' => $model->uuid,
                'tanggal' => $model->tanggal_dibuat,
                'kategori' => $model->kategori->nama,
                'nama_opd' => $model->fkOpd->nama_opd,
                'judul' => $model->nama_dokumen,
                'keterangan' => $model->keterangan_dokumen,
                'tipe_dokumen' => $model->tipe_dokumen,
                'file_core' => base64_encode($model->file_core), // <--- di-encode base64 dulu,
                'file_mime' => $model->file_mime,
                'file_extension' => $model->file_type,
                'ukuran_file' => $model->file_size,
                'link' => $model->link_url ?? 'Tidak tersedia',
            ],
        ]);
    }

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
