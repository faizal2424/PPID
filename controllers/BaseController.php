<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\helpers\Url;
use app\components\PpidHelper;

class BaseController extends Controller
{
    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        // Hanya berlaku untuk user login
        if (!Yii::$app->user->isGuest && PpidHelper::isPpidDinas()) {
            $user = Yii::$app->user->identity;
            $opdId = $user->profile->opd_id ?? null;

            if (empty($opdId)) {
                $currentRoute = Yii::$app->controller->getRoute();

                // Hindari redirect loop ke halaman aktivasi
                if ($currentRoute !== 'pic-opd/activate') {
                    Yii::$app->response->redirect(Url::to(['/pic-opd/activate']))->send();
                    return false;
                }
            }
        }

        return true;
    }
}
