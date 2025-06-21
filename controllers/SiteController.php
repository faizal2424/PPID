<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use yii\web\ForbiddenHttpException;
use app\helpers\PermohonanStatHelper;
use app\components\PpidHelper;
use app\controllers\BaseController;
class SiteController extends BaseController
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout','dashboard'], // action yang ingin dibatasi
                'rules' => [
                    [
                        'actions' => ['logout','dashboard'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
      
         
                ],
                // 'denyCallback' => function ($rule, $action) {
                //     // Bisa redirect ke halaman khusus atau tampilkan error
                //     throw new ForbiddenHttpException('Anda tidak diizinkan mengakses halaman: ' . $action->id);
                // },
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }


    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'layout' => (Yii::$app->user->isGuest) ? '@app/views/layouts/anonymous/main-guest' : 'main', // jika ingin layout homepage
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    public function actionError()
    {
        $exception = Yii::$app->errorHandler->exception;

        if (Yii::$app->user->isGuest) {
            $message = $exception ? $exception->getMessage() : 'Terjadi kesalahan.';
            $code = $exception ? $exception->statusCode : 500;

            $this->getView()->registerJs("
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan',
                    text: '" . addslashes($message) . " (" . $code . ")',
                    confirmButtonText: 'Kembali',
                }).then(() => {
                    window.location.href = '/';
                });
            ");

            return $this->renderPartial('//layouts/_empty'); // render halaman kosong agar SweetAlert tampil saja
        }

        return $this->render('error', [
            'exception' => $exception,
        ]);
    }


    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {

        $user = Yii::$app->user;
        if (!$user->isGuest) {
            return $this->redirect(['dashboard']);
        } else {
            // $this->layout = '@app/views/layouts/anonymous/main-webpage'; // jika ingin layout homepage
            // return $this->render('frontend/index'); 
            return $this->redirect(['user/login']);
        }
    }

    /**
     * Displays dashboard.
     *
     * @return string
     */
    public function actionDashboard()
    {
        $user = Yii::$app->user;
        // if (!$user->isGuest) {
            if ($user->can('ppid-dinas')) {
                $profile = $user->identity->profile;
                if (empty($profile->opd_id)) {
                    return Yii::$app->response->redirect(['pic-opd/activate'])->send();
                } 
                return $this->render('index');
            } 
        // }

        // Render view untuk dashboard
        return $this->render('index');
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */

    public function actionChartData($tahun = null, $opdId = null)
    {
        if (PpidHelper::isPpidDinas()) {
        $opdId = Yii::$app->user->identity->profile->opd_id ?? null;
        }
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $statusStats = PermohonanStatHelper::countByStatus($tahun, $opdId);
        $monthlyStats = PermohonanStatHelper::countMonthly($tahun, $opdId);
        $timeStats = PermohonanStatHelper::avgProcessTimeMonthly($tahun, $opdId);
        $statusTrend = PermohonanStatHelper::countMonthlyByStatus($tahun, $opdId);

        return [
            'status' => $statusStats,
            'bulanan' => $monthlyStats,
            'waktuProses' => $timeStats,
            'statusTrend' => $statusTrend,
        ];
    }
}
