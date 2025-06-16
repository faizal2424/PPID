<?php

namespace app\controllers;

use Yii;
use app\models\Notification;
use yii\web\Controller;



class NotificationController extends Controller
{
    public function actionIndex()
    {
        $notifications = Notification::find()->orderBy(['created_at' => SORT_DESC])->all();
        return $this->render('index', [
            'notifications' => $notifications
        ]);
    }

    public function actionReadAll()
    {
        Notification::updateAll(['is_read' => 1], ['is_read' => 0]);
        Yii::$app->session->setFlash('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
        return $this->redirect(['index']);
    }

    public function actionRead($id)
    {
        $model = Notification::findOne($id);
        if ($model && !$model->is_read) {
            $model->markAsRead();
        }

        return $this->redirect(['index']);
    }

    public function actionLatest()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $unreadCount = Notification::find()->where(['is_read' => 0])->count();
        $notifications = Notification::find()->orderBy(['created_at' => SORT_DESC])->limit(5)->all();

        return [
            'unreadCount' => $unreadCount,
            'html' => $this->renderPartial('_notif_items', ['notifications' => $notifications, 'unread' => $unreadCount]),
        ];
    }
}