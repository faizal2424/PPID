<?php
namespace app\modules\api\v1\controllers;

use yii\rest\ActiveController;
use Yii;
use app\models\SopPpid;

class SopPpidController extends ActiveController
{
    public $modelClass = 'app\models\SopPpid';

    // Nonaktifkan otentikasi hanya untuk API ini sementara,
    // atau gunakan behavior yang sama dengan BeritaController jika diperlukan token
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        // add CORS filter
        $behaviors['corsFilter'] = [
            'class' => \yii\filters\Cors::class,
        ];
        return $behaviors;
    }

    public function actions()
    {
        $actions = parent::actions();
        unset($actions['create'], $actions['update'], $actions['delete']);
        return $actions;
    }

    public function actionList()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $sopPpid = SopPpid::find()->orderBy(['urutan' => SORT_ASC])->all();

        $data = array_map(function ($model) {
            return [
                'id' => $model->id,
                'judul' => $model->judul,
                'link_file' => $model->link_file,
                'urutan' => $model->urutan,
            ];
        }, $sopPpid);

        return [
            'value' => 1,
            'message' => 'success',
            'data' => $data,
        ];
    }
}
