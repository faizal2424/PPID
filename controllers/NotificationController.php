<?php

namespace app\controllers;

use Yii;

use app\models\Notification;
use app\models\NotificationRead;
use app\components\NotificationHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class NotificationController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::class,
                'only' => ['index', 'read-all', 'read', 'latest'],
                'rules' => [
                    // Akses umum (selain delete): hanya yang punya permission 'manajemen-opd'
                    [
                        'actions' => ['index', 'read-all', 'read', 'latest'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }



    public function actionIndex()
    {
        $notifications = NotificationHelper::getAll(); // Otomatis ambil berdasarkan role & OPD

        return $this->render('index', [
            'notifications' => $notifications
        ]);
    }
    public function actionReadAll()
    {
        $userId = Yii::$app->user->id;
        $notifications = NotificationHelper::getAll();

        foreach ($notifications as $notif) {
            NotificationRead::markAsRead($notif->id, $userId);
        }

        Yii::$app->session->setFlash('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
        return $this->redirect(['index']);
    }

    public function actionRead($id)
    {
        $notification = Notification::findOne($id);
        if (!$notification) {
            throw new NotFoundHttpException('Notifikasi tidak ditemukan.');
        }

        NotificationRead::markAsRead($id);
        // Yii::$app->session->setFlash('success', 'Notifikasi telah ditandai sebagai dibaca.');

        return $this->redirect($notification->target_url ?? ['index']);
        // return $this->redirect(['index']);
    }

    public function actionLatest()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $notifications = NotificationHelper::getLatest(); // Otomatis limit 5 & filter OPD/role
        $unreadCount = NotificationHelper::getUnreadCount();

        return [
            'unreadCount' => $unreadCount,
            'html' => $this->renderPartial('_notif_items', [
                'notifications' => $notifications,
                'unread' => $unreadCount
            ]),
        ];
    }
}
