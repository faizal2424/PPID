<?php
namespace app\modules\api\v1\controllers;

use yii\rest\Controller;
use Yii;
use yii\web\Response;
use app\models\VisitorStats;

class VisitorStatsController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['contentNegotiator']['formats']['application/json'] = Response::FORMAT_JSON;
        return $behaviors;
    }

    /**
     * POST /api/visitor-stats
     * Simpan data kunjungan
     */
    public function actionCreate()
    {
        $request = Yii::$app->request;

        // Cegah spam: hanya satu kali per IP per hari
        $today = date('Y-m-d');
        $exists = VisitorStats::find()
            ->where(['ip_address' => $request->post('userIP')])
            ->andWhere(['type' => $request->post('userType')])
            ->andWhere(['>=', 'visit_time', "$today 00:00:00"])
            ->andWhere(['<=', 'visit_time', "$today 23:59:59"])
            ->exists();

        if ($exists) {
            return ['message' => 'Already logged today'];
        }

        $model = new VisitorStats();
        $model->type =  $request->post('userType');
        $model->ip_address = $request->post('userIP');
        $model->user_agent = $request->post('userAgent');
        $model->url = $request->post('url', Yii::$app->request->referrer ?? '');
        $model->referer = $request->post('referer', Yii::$app->request->referrer ?? '');
        $model->visit_time = date('Y-m-d H:i:s');

        if ($model->save(false)) {
            return ['message' => 'Logged', 'id' => $model->id];
        }

        return ['error' => 'Failed to log visitor', 'details' => $model->errors];
    }

    /**
     * GET /api/visitor-stats?month=2025-06
     * or     /api/visitor-stats?month=2025-06&count=1&type=backend
     */
    public function actionIndex($month = null, $count = null, $type = null)
    {
        $query = VisitorStats::find();
        // Jika hanya ingin hitungan (GET ?count=1&month=YYYY-MM)
        if ($month) {
            $query->andWhere(new \yii\db\Expression("DATE_FORMAT(visit_time, '%Y-%m') = :month", [':month' => $month]));
        }

        if ($type) {
            $query->andWhere(['type' => $type]);
        }


        if ($count) {
            $total = $query->count();
            return ['count' => (int) $total];
        }

        return $query
            ->orderBy(['visit_time' => SORT_DESC])
            ->limit(100)
            ->asArray()
            ->all();
    }
}
