<?php
namespace app\controllers;
use Yii;
use app\models\form\PicOpdForm;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\data\ActiveDataProvider;
use yii\db\Expression;
class PicOpdController extends Controller
{
    // before action if profile->opd_id ada kembali ke halaman dashboard dan kasih message anda sudah terdaftar sebagai PIC
    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::class,
                'only' => ['activate','verifikasi-pic','batal-verifikasi-pic','list'],
                'rules' => [
                    // Akses umum (selain delete): hanya yang punya permission 'manajemen-opd'
                    [
                        'actions' => ['activate'],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('ppid-dinas');
                        },
                    ],
                    // Akses verifikasi: hanya superadmin dan ppid-utama
                    [
                        'actions' => ['verifikasi-pic','list','batal-verifikasi-pic'],
                        'allow' => true,
                        'roles' => ['admin', 'ppid-utama'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => \yii\filters\VerbFilter::class,
                'actions' => [
                    'verifikasi-pic' => ['POST'],
                    'batal-verifikasi-pic' => ['POST'],
                ],
            ],
        ];
    }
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

    public function actionVerifikasiPic($id)
    {
      $profile = \app\models\Profile::findOne(['user_id' => $id]);

        if (!$profile) {
            throw new NotFoundHttpException('Data PIC tidak ditemukan.');
        }

        // Hanya verifikasi jika belum terverifikasi
        if (!$profile->is_verified) {
            $profile->is_verified = 1;
            $profile->verified_at = date('Y-m-d H:i:s');
            $profile->verified_by = Yii::$app->user->id;

            if ($profile->save(false)) {
                Yii::$app->session->setFlash('success', 'PIC berhasil diverifikasi.');
            } else {
                Yii::$app->session->setFlash('danger', 'Gagal menyimpan data verifikasi.');
            }
        } else {
            Yii::$app->session->setFlash('info', 'PIC sudah diverifikasi sebelumnya.');
        }

        return $this->redirect(['list']);
    }

    public function actionBatalVerifikasiPic($id)
    {
        $profile = \app\models\Profile::findOne(['user_id' => $id]);
        if (!$profile) {
            throw new NotFoundHttpException('Data PIC tidak ditemukan.');
        }

        $profile->is_verified = 0;
        $profile->verified_at = null;
        $profile->verified_by = null;

        if ($profile->save(false)) {
            Yii::$app->session->setFlash('info', 'Verifikasi PIC dibatalkan.');
        } else {
            Yii::$app->session->setFlash('danger', 'Gagal membatalkan verifikasi.');
        }

        return $this->redirect(['list']);
    }


    public function actionList()
    {
        $searchModel = new \app\models\search\ProfilePicSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('verifikasi', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }


}
