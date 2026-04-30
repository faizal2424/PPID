<?php

namespace app\controllers;

use Yii;
use app\models\InformasiPublik;
use app\models\InformasiPublikDetail;
use app\models\InformasiPublikFile;
use yii\web\UploadedFile;
use app\models\search\InformasiPublik as InformasiPublikSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\helpers\Url;
/**
 * InfomasiPublikController implements the CRUD actions for InformasiPublik model.
 */
class InformasiPublikController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::class,
                'only' => ['index', 'view', 'create', 'update', 'delete','delete-file'],
                'rules' => [
                    // Akses umum (selain delete): hanya yang punya permission 'manajemen-opd'
                    [
                        'actions' => ['index', 'view', 'create', 'update'],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('layanan-ppid');
                        },
                    ],
                    // Akses delete: hanya superadmin dan ppid-utama
                    [
                        'actions' => ['delete','delete-file'],
                        'allow' => true,
                        'roles' => ['admin', 'ppid-utama'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => \yii\filters\VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                    'delete-file' => ['POST'],
                ],
            ],
        ];
    }
    

    /**
     * Lists all InformasiPublik models.
     * @return mixed
     */
    public function actionIndex()
    {
        Url::remember('', 'informasi-publik-index');

        $searchModel = new InformasiPublikSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single InformasiPublik model.
     * @param int $id ID
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $detail = $model->informasiDetail;
        $files = $model->files;
        return $this->render('view', [
            'model' => $model,
            'detail' => $detail,
            'files' => $files,
        ]);
    }

    /**
     * Creates a new InformasiPublik model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new InformasiPublik();
        $detail = new InformasiPublikDetail();

        if ($model->load(Yii::$app->request->post()) && $detail->load(Yii::$app->request->post())) {

            $files = UploadedFile::getInstances($detail, 'uploadedFiles');

            if ($model->save()) {
                $detail->informasi_publik_id = $model->id;

                if ($detail->save(false)) {

                    if (!empty($files)) {
                        $uploadDir = Yii::getAlias('@webroot/uploads/informasi/' . $model->id);

                        if (!is_dir($uploadDir)) {
                            mkdir($uploadDir, 0777, true);
                        }

                        foreach ($files as $file) {
                            $uniqueFileName = uniqid() . '.' . $file->extension;
                            $fullPath = $uploadDir . '/' . $uniqueFileName;

                            if ($file->saveAs($fullPath)) {
                                $fileModel = new \app\models\InformasiPublikFile();
                                $fileModel->informasi_publik_id = $model->id;
                                $fileModel->nama_file = $file->name;
                                $fileModel->file_path = 'uploads/informasi/' . $model->id . '/' . $uniqueFileName;
                                $fileModel->save(false);
                            }
                        }
                    }

                    Yii::$app->session->setFlash('success', 'Informasi berhasil disimpan.');
                    return $this->redirect(Url::previous('informasi-publik-index') ?: ['index']);
                }
            }
        }

        return $this->render('create', [
            'model' => $model,
            'detail' => $detail,
        ]);
    }



    /**
     * Updates an existing InformasiPublik model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
   public function actionUpdate($id)
    {
        $model = InformasiPublik::findOne($id);
        $detail = InformasiPublikDetail::findOne(['informasi_publik_id' => $id]) ?? new InformasiPublikDetail();

        if ($model->load(Yii::$app->request->post()) && $detail->load(Yii::$app->request->post())) {
            $files = UploadedFile::getInstances($detail, 'uploadedFiles');

            if ($model->save()) {
                $detail->informasi_publik_id = $model->id;

                if ($detail->save(false)) {

                    // Proses hanya jika ada file yang diunggah
                    if (!empty($files)) {
                        $uploadDir = Yii::getAlias('@webroot/uploads/informasi/' . $model->id);

                        if (!is_dir($uploadDir)) {
                            mkdir($uploadDir, 0777, true);
                        }

                        foreach ($files as $file) {
                            $uniqueFileName = uniqid() . '.' . $file->extension;
                            $fullPath = $uploadDir . '/' . $uniqueFileName;

                            if ($file->saveAs($fullPath)) {
                                $fileModel = new \app\models\InformasiPublikFile();
                                $fileModel->informasi_publik_id = $model->id;
                                $fileModel->nama_file = $file->name;
                                $fileModel->file_path = 'uploads/informasi/' . $model->id . '/' . $uniqueFileName;
                                $fileModel->save(false);
                            }
                        }
                    }

                    Yii::$app->session->setFlash('success', 'Informasi berhasil diperbarui.');
                    return $this->redirect(Url::previous('informasi-publik-index') ?: ['index']);
                }
            }
        }

        return $this->render('update', [
            'model' => $model,
            'detail' => $detail,
        ]);
    }


    
  public function actionDeleteFile($id = null)
    {
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $key = Yii::$app->request->post('key');

            // Jika ID disediakan (misalnya ID informasi)
            if ($id && $key) {
                $path = Yii::getAlias('@webroot/uploads/informasi/' . $id . '/' . $key);

                if (file_exists($path) && unlink($path)) {
                    // Optional: cari dan hapus record dari DB jika ada
                    $fileRecord = \app\models\InformasiPublikFile::find()
                        ->where(['informasi_publik_id' => $id, 'file_path' => 'uploads/informasi/' . $id . '/' . $key])
                        ->one();
                    if ($fileRecord) {
                        $fileRecord->delete();
                    }

                    return ['success' => true];
                }

                return ['error' => 'File tidak ditemukan atau gagal dihapus'];
            }

            return ['error' => 'Parameter tidak lengkap'];
        }

        // Permintaan biasa (GET)
        $file = \app\models\InformasiPublikFile::findOne($id);
        if ($file) {
            $fullPath = Yii::getAlias('@webroot/' . $file->file_path);
            if (file_exists($fullPath)) {
                @unlink($fullPath);
            }
            $file->delete();
            Yii::$app->session->setFlash('info', 'File berhasil dihapus.');
        }

        return $this->redirect(Yii::$app->request->referrer);
    }



    /**
     * Deletes an existing InformasiPublik model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the InformasiPublik model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return InformasiPublik the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = InformasiPublik::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
