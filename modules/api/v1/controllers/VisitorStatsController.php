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

    // POST /api/visitor-stats
    public function actionCreate()
    {
        $request = Yii::$app->request;

        $model = new VisitorStats();
        $model->ip_address = $request->userIP;
        $model->type = $request->userType;
        $model->user_agent = $request->userAgent;
        $model->url = $request->post('url', Yii::$app->request->referrer ?? '');
        $model->referer = $request->post('referer', Yii::$app->request->referrer ?? '');
        $model->visit_time = date('Y-m-d H:i:s');

        if ($model->save(false)) {
            return ['message' => 'Logged', 'id' => $model->id];
        }

        return ['error' => 'Failed to log visitor', 'details' => $model->errors];
    }

    // GET /api/visitor-stats
    public function actionIndex($month = null)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $query = VisitorStats::find();

        if ($month) {
            $query->where(['like', 'visit_time', $month . '%']); // format: YYYY-MM
        }

        return $query
            ->orderBy(['visit_time' => SORT_DESC])
            ->limit(100)
            ->asArray()
            ->all();
    }

}