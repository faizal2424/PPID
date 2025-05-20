<?php
namespace app\controllers;
use Yii;
use app\models\form\PicOpdForm;
use yii\web\Controller;

class PicOpdController extends Controller
{
    // before action if profile->opd_id ada kembali ke halaman dashboard dan kasih message anda sudah terdaftar sebagai PIC

    public function actionActivate()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['/']);
        }
    
        $profile = Yii::$app->user->identity->profile;
    
        // 🔒 Cek jika sudah punya OPD (sudah aktif sebagai PIC)
        if (!empty($profile->opd_id)) {
            Yii::$app->session->setFlash('info', 'Anda sudah terdaftar sebagai PIC OPD.');
            return $this->redirect(['/']); // arahkan ke halaman dashboard Anda
        }
        
        $this->layout = 'main-login';
        $model = new PicOpdForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $profile = Yii::$app->user->identity->profile;
            $profile->opd_id = $model->opd_id;
            $profile->name = $model->nama_pic;
            $profile->nomor_wa_pic = $model->nomor_wa_pic;
            $profile->public_email = $model->email;
            $profile->save(false);

            Yii::$app->session->setFlash('success', 'Data PIC OPD berhasil disimpan.');
            return $this->redirect(['/']);
        }

        return $this->render('activate', ['model' => $model]);
    }
}
