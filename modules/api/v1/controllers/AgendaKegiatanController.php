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

    public function beforeAction($action)
    {
        $token = Yii::$app->request->headers->get('X-Access-Token');
        if ($token !== Yii::$app->params['frontendToken']) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            Yii::$app->response->statusCode = 403;
            return json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            // return false;
        }

        return parent::beforeAction($action);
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
