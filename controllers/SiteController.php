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
class SiteController extends Controller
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

    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        // if ($action->id === 'error') {
        //     if (Yii::$app->user->isGuest) {
        //         $this->layout = '@app/views/layouts/anonymous/main-webpage';
        //     } else {
        //         $this->layout = 'main'; // atau layout default yang Anda pakai
        //     }
        // }
        // \Yii::$app->visitorTracker->track();
    
    
        return true;
    }
    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'layout' => (Yii::$app->user->isGuest) ? '@app/views/layouts/anonymous/main-webpage' : 'main', // jika ingin layout homepage
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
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
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }
        $this->layout = '@app/views/layouts/main-login'; // jika ingin layout khusus login


        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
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
    public function actionContact()
    {
        $this->layout = '@app/views/layouts/anonymous/main-webpage'; // jika ingin layout homepage
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }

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
