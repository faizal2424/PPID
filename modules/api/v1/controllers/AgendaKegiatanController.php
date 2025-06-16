<?php
namespace app\modules\api\v1\controllers;

use yii\rest\Controller;
use Yii;
use yii\web\Response;
use app\models\AgendaKegiatan;
use app\components\ApiHelper;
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
        $authHeader = Yii::$app->request->headers->get('Authorization');

        // Pastikan Authorization header ada
        if (empty($authHeader) || !preg_match('/^Bearer\s+(\S+)$/', $authHeader, $matches)) {
            return ApiHelper::unauthorized();
        }

        $providedToken = $matches[1];

        // Gunakan key rahasia dari params
        $secretKey = Yii::$app->params['whyalwaysme'] ?? null;

        if (empty($secretKey)) {
            Yii::error('Secret key (whyalwaysme) tidak diset di params.php', __METHOD__);
            return ApiHelper::unauthorized('Konfigurasi server tidak lengkap');
        }

        // Token berlaku setiap 5 menit
        $currentInterval = floor(time() / 300);
        $expectedToken = hash('sha256', $secretKey . $currentInterval);

        // Untuk toleransi waktu: cek juga interval sebelumnya (grace period)
        $previousToken = hash('sha256', $secretKey . ($currentInterval - 1));

        if (!hash_equals($expectedToken, $providedToken) && !hash_equals($previousToken, $providedToken)) {
            return ApiHelper::unauthorized('Token tidak valid atau kedaluwarsa');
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
