<?php 

namespace app\controllers;

use Yii;
use yii\rest\Controller;
use yii\web\Response;
use app\models\Opd; // sesuaikan nama modelmu
use yii\helpers\ArrayHelper;

class ApiController extends Controller
{
    public function actions()
    {
        return ArrayHelper::merge(parent::actions(), [
            'index' => [
                'pagination' => [
                    'pageSize' => 10,
                ],
                'sort' => [
                    'defaultOrder' => [
                        'created_at' => SORT_DESC,
                    ],
                ],
            ],
        ]);
    }
    
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        
        // Output selalu JSON
        $behaviors['contentNegotiator']['formats']['application/json'] = Response::FORMAT_JSON;

        return $behaviors;
    }

    public function actionOpd()
    {
        $opds = Opd::find()->asArray()->all();

        return array_map(function ($opd) {
            return [
                'jenis_opd' => $opd['jenis'],
                'nama_opd' => ($opd['jenis']  === 'KECAMATAN') ? 'KEC. '.$opd['nama_opd'] :  $opd['nama_opd'],
                'alamat' => $opd['alamat'],
                'kontak' => [
                    'telepon' => $opd['phone'],
                    'whatsapp' => $opd['nomor_wa'],
                    'email' => $opd['email'],
                    'website' => $opd['website'],
                ],
            ];
        }, $opds);
    }
}
