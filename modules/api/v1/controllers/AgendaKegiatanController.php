<?php
namespace app\modules\api\v1\controllers;

use yii\rest\Controller;
use Yii;
use yii\web\Response;
use app\models\AgendaKegiatan;

class AgendaKegiatanController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['contentNegotiator']['formats']['application/json'] = Response::FORMAT_JSON;
        return $behaviors;
    }

    

    public function actionIndex()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $data = AgendaKegiatan::find()
            ->with('fotos') // pastikan relasi dibuat di model
            ->orderBy(['tanggal' => SORT_DESC])
            ->asArray()
            ->all();

        $result = [];

        foreach ($data as $item) {
            $fotos = [];

            foreach ($item['fotos'] as $foto) {
                $fotos[] = [
                    'file_path' => $foto['file_path'],
                    'caption' => $foto['caption'],
                ];
            }

            $result[] = [
                'judul' => $item['judul'],
                'deskripsi' => $item['deskripsi'],
                'tanggal' => $item['tanggal'],
                'fotos' => $fotos,
            ];
        }

        return $result;
    }
}
