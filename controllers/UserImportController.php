<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\UploadedFile;
use PhpOffice\PhpSpreadsheet\IOFactory;
use app\models\User;
use app\models\Profile;
use app\models\Opd;

class UserImportController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::class,
                'only' => ['index', 'send-data'],
                'rules' => [
                    // Akses delete: hanya superadmin dan ppid-utama
                    [
                        'actions' => ['index', 'send-data'],
                        'allow' => true,
                        'roles' => ['admin'],
                    ],
                ],
            ],
           
        ];
    }
    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionSendData()
    {
        $file = UploadedFile::getInstanceByName('excel_file');
        if (!$file) {
            Yii::$app->session->setFlash('error', 'File tidak ditemukan.');
            return $this->redirect(['index']);
        }

        $spreadsheet = IOFactory::load($file->tempName);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        $header = array_map('strtolower', $rows[0]);
        unset($rows[0]); // remove header
        // echo "<pre>";
        // print_r($rows);
        // exit();
        foreach ($rows as $row) {
            $data = array_combine($header, $row);

            if (User::find()->where(['username' => $data['username']])->orWhere(['email' => $data['email']])->exists()) {
                continue; // Skip user jika sudah ada
            }

            $user = new User();
            $user->username = $data['username'];
            $user->email = $data['email'];
            $user->password_hash = Yii::$app->security->generatePasswordHash($data['password']);
            $user->auth_key = Yii::$app->security->generateRandomString();
            $user->confirmed_at = time(); // anggap user langsung terverifikasi

            

            if ($user->save(false)) {
                // Assign role jika belum diassign
                $auth = Yii::$app->authManager;
                if (!$auth->getAssignment($data['role'], $user->id)) {
                    $auth->assign($auth->getRole($data['role']), $user->id);
                }
                
                // Cek apakah profile sudah ada
                $existingProfile = \app\models\Profile::findOne(['user_id' => $user->id]);
                
                if ($existingProfile === null) {
                    $profile = new \app\models\Profile();
                    $profile->user_id = $user->id;
                    $profile->name = $data['nama_lengkap'];
                    $profile->save(false);
                }

                
            }

        }

        Yii::$app->session->setFlash('success', 'Import user PPID Dinas berhasil.');
        return $this->redirect(['index']);
    }
}
