<?php
namespace app\modules\api\v1\controllers;

use yii\rest\Controller;
use Yii;
use yii\web\Response;
use app\models\Notification;
use app\components\ApiHelper;
class NotificationController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['contentNegotiator']['formats']['application/json'] = Response::FORMAT_JSON;
        return $behaviors;
    }

    public function actionLatest() {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $unreadCount = Notification::unreadCount();
        $latest = Notification::latest();
        return [
            'unreadCount' => $unreadCount,
            'latest' => $latest,
            'html' => $this->renderPartial('_notif_items', ['latest' => $latest]),
        ];
    }

}