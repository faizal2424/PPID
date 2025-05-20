<?php

namespace app\controllers;

use Yii;
use app\models\KategoriInformasi;

class KategoriInformasiController extends \yii\web\Controller
{
    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionSubKategoriList()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $out = ['output' => '', 'selected' => ''];

        if (isset($_POST['depdrop_parents'])) {
            $parents = $_POST['depdrop_parents'];
            if ($parents != null) {
                $kategori_id = $parents[0];
                $data = \app\models\KategoriInformasi::find()
                    ->select(['id', 'nama AS name'])
                    ->where(['parent_id' => $kategori_id])
                    ->asArray()
                    ->all();

                $out['output'] = $data;
                return $out;
            }
        }

        return $out;
    }



    public function actionSubkategori()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $out = [];

        if (isset($_POST['depdrop_parents'])) {
            $parents = $_POST['depdrop_parents'];
            if ($parents != null) {
                $parent_id = $parents[0];
                $subkategori = \app\models\KategoriInformasi::find()
                    ->where(['parent_id' => $parent_id])
                    ->select(['id', 'nama'])
                    ->asArray()
                    ->all();

                $output = [];
                foreach ($subkategori as $sub) {
                    $output[] = ['id' => $sub['id'], 'name' => $sub['nama']];
                }

                return ['output' => $output, 'selected' => $model->sub_kategori ?? ''];
            }
        }

        return ['output' => [], 'selected' => ''];
    }


    public function actionDetailSubkategori()
    {
        $out = [];
        if (isset($_POST['depdrop_parents'])) {
            $parent_id = $_POST['depdrop_parents'][0];
            $out = KategoriInformasi::find()
                ->select(['id', 'nama AS name'])
                ->where(['parent_id' => $parent_id])
                ->asArray()
                ->all();
        }
        return json_encode(['output' => $out, 'selected' => '']);
    }

}
