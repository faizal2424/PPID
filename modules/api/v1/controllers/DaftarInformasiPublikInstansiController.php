<?php

namespace app\modules\api\v1\controllers;

use Yii;
use yii\rest\ActiveController;
use yii\data\ActiveDataProvider;
use app\models\InformasiPublikInstansi;
use yii\filters\Cors;

class DaftarInformasiPublikInstansiController extends ActiveController
{
    public $modelClass = 'app\models\InformasiPublikInstansi';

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

        $query = InformasiPublikInstansi::find()->orderBy(['id' => SORT_ASC]);
        $params = Yii::$app->request->queryParams;

        if (!empty($params['jenis_media'])) {
            $query->andFilterWhere(['jenis_media' => $params['jenis_media']]);
        }

        if (!empty($params['waktu_pembuatan'])) {
            $query->andFilterWhere(['waktu_pembuatan' => $params['waktu_pembuatan']]);
        }

        if (!empty($params['kategori_id'])) {
            $query->andFilterWhere(['kategori_id' => $params['kategori_id']]);
        }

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
                'kategori' => $model->kategori->nama,
                'sub_kategori' => $model->subKategori->nama ?? '-',
                'judul_informasi' => $model->judul,
                'ringkasan' => $model->isi_informasi,
                'pejabat_pengelola' => $model->pejabat_menguasai,
                'penanggung_jawab' => $model->penanggung_jawab,
                'waktu_pembuatan' => $model->waktu_pembuatan . ', Ungaran',
                'bentuk' => $model->bentuk_informasi,
                'jangka_waktu_simpan' => $model->waktu_penyimpanan,
                'link' => $model->jenis_media ?? 'Tidak tersedia',
            ];
        }, $models);

        return [
            'value' => 1,
            'message' => 'success',
            'data' => $data,
        ];
    }
}
