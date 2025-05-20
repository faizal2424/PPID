<?php

namespace app\controllers;

use Da\User\Controller\SecurityController as BaseLoginController;
use Yii;

class LoginController extends BaseLoginController
{

    public function beforeAction($action)
    {
        // Gunakan layout khusus hanya untuk halaman login
        if ($action->id === 'login') {
            $this->layout = '@app/views/layouts/main-login.php';
        }

        return parent::beforeAction($action);
    }
    // public function actionLogin()
    // {
    //     if (!Yii::$app->user->isGuest) {
    //         return $this->goHome();
    //     }

    //     $this->layout = '@app/views/layouts/main-login'; // jika ingin layout khusus login

    //     $model = $this->make(LoginForm::class);

    //     if ($model->load(Yii::$app->request->post()) && $model->login()) {
    //         // Custom redirect based on role
    //         $roles = Yii::$app->authManager->getRolesByUser(Yii::$app->user->id);
    //         if (isset($roles['admin'])) {
    //             return $this->redirect(['/admin/dashboard']);
    //         } elseif (isset($roles['ppid-utama'])) {
    //             return $this->redirect(['/ppid-utama/dashboard']);
    //         } elseif (isset($roles['ppid-utama-staff'])) {
    //             return $this->redirect(['/ppid-staff/dashboard']);
    //         } elseif (isset($roles['ppid-opd'])) {
    //             return $this->redirect(['/ppid-opd/dashboard']);
    //         }

    //         return $this->goBack();
    //     }

    //     return $this->render('login', [
    //         'model' => $model,
    //     ]);
    // }
}
