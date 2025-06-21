<?php

namespace app\controllers;

use Yii;
use app\models\DaftarInformasiPublik;
use app\models\search\Dip;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\Response;
use yii\web\ForbiddenHttpException;
use yii\web\UploadedFile;
use app\components\PpidHelper;
use app\controllers\BaseController;

/**
 * DipController implements the CRUD actions for DaftarInformasiPublik model.
 */
class DipOpdController extends BaseController
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::class,
                'only' => ['index', 'view', 'create', 'update', 'delete'],
                'rules' => [
                    // Akses umum (selain delete): hanya yang punya permission 'manajemen-opd'
                    [
                        'actions' => ['index', 'view', 'create', 'update','download'],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('manajemen-dip') || Yii::$app->user->can('ppid-dinas');
                        },
                    ],
                    // Akses delete: hanya superadmin dan ppid-utama
                    [
                        'actions' => ['delete'],
                        'allow' => true,
                        'roles' => ['admin', 'ppid-utama'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => \yii\filters\VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all DaftarInformasiPublik models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new Dip();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single DaftarInformasiPublik model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($uuid)
    {
        if (Yii::$app->request->isAjax) {
            return $this->renderAjax('view', ['model' => $this->findModel($uuid)]);
        }

        return $this->render('view', [
            'model' => $this->findModel($uuid),
        ]);
    }

    /**
     * Creates a new DaftarInformasiPublik model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new DaftarInformasiPublik();
        if ($this->request->isPost) {
            $model->load($this->request->post());
            $uploadedFile = UploadedFile::getInstance($model, 'file_name');

            if ($uploadedFile) {
                $model->file_size = $uploadedFile->size;
                $model->file_mime = $uploadedFile->type;
                $model->file_type = $uploadedFile->extension;
                $model->file_core = file_get_contents($uploadedFile->tempName);
                $model->file_name = $uploadedFile->name;
            }
            // set properti lainnya
            $model->dibuat_oleh = Yii::$app->user->id;
            // fk_opd disini 
             if (PpidHelper::isPpidDinas()) {
                $model->fk_opd = Yii::$app->user->identity->profile->opd_id ?? null;
             }
            if ($model->save(false)) { // skip validation jika perlu, atau gunakan $model->save()
                Yii::$app->session->setFlash('success', 'Data DIP OPD berhasil ditambahkan.');

                if (Yii::$app->request->isAjax) {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return ['success' => true];
                }

                return $this->redirect(Yii::$app->request->referrer);
            }
        } else {
            $model->loadDefaultValues();
        }

        if (Yii::$app->request->isAjax) {
            return $this->renderAjax('create', ['model' => $model]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing DaftarInformasiPublik model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($uuid)
    {
        $model = $this->findModel($uuid);

        // Simpan properti file lama jika tidak diubah
        $oldFileCore = $model->file_core;
        $oldFileName = $model->file_name;
        $oldFileMime = $model->file_mime;
        $oldFileType = $model->file_type;
        $oldFileSize = $model->file_size;

        if ($this->request->isPost && $model->load($this->request->post())) {
           
            if ($_POST['DaftarInformasiPublik']['tipe_dokumen'] === 'url') {
                // Kosongkan semua data file jika user memilih URL
                $model->file_core = null;
                $model->file_name = null;
                $model->file_mime = null;
                $model->file_size = null;
                $model->file_type = null;
        
            } else {
                $model->link_url = null;
                $uploadedFile = UploadedFile::getInstance($model, 'file_name');

                if ($uploadedFile) {
                    $model->file_size = $uploadedFile->size;
                    $model->file_mime = $uploadedFile->type;
                    $model->file_type = $uploadedFile->extension;
                    $model->file_core = file_get_contents($uploadedFile->tempName);
                    $model->file_name = $uploadedFile->name;
                } else {
                    // Tidak ada file baru, gunakan file lama
                    $model->file_core = $oldFileCore;
                    $model->file_name = $oldFileName;
                    $model->file_mime = $oldFileMime;
                    $model->file_type = $oldFileType;
                    $model->file_size = $oldFileSize;
                }
            }

            if ($model->save(false)) {
                Yii::$app->session->setFlash('success', 'Data DIP OPD berhasil diperbarui.');

                if (Yii::$app->request->isAjax) {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return ['success' => true];
                }

                return $this->redirect(Yii::$app->request->referrer);
            }
        }

        if (Yii::$app->request->isAjax) {
            return $this->renderAjax('update', ['model' => $model]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }


    /**
     * Deletes an existing DaftarInformasiPublik model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($uuid)
    {
        if (!Yii::$app->user->can('admin') && !Yii::$app->user->can('ppid-utama')) {
            throw new ForbiddenHttpException('Anda tidak memiliki izin untuk menghapus data.');
        }
    
        $this->findModel($uuid)->delete();
        Yii::$app->session->setFlash('delete', 'Data berhasil dihapus.');
        return $this->redirect(Yii::$app->request->referrer);
    }

    /**
     * Finds the DaftarInformasiPublik model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return DaftarInformasiPublik the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($uuid)
    {
        if (($model = DaftarInformasiPublik::findOne(['uuid' => $uuid])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function actionDownload($uuid)
    {
        $model = DaftarInformasiPublik::findOne(['uuid' => $uuid]);
        if (!$model || !$model->file_core) {
            throw new \yii\web\NotFoundHttpException("File tidak ditemukan.");
        }
        // Tambahkan logika update jumlah_download & jumlah_view
        $model->updateCounters([
            'jumlah_download' => 1,
            'jumlah_view' => 1
        ]);
        Yii::$app->response->headers->set('Content-Type', $model->file_mime);
        Yii::$app->response->headers->set('Content-Disposition', 'inline; filename="' . $model->file_name . '"');
        Yii::$app->response->headers->set('Content-Transfer-Encoding', 'binary');
        Yii::$app->response->headers->set('Content-Length', strlen($model->file_core));

        return Yii::$app->response->sendContentAsFile(
            $model->file_core,
            $model->file_name,
            [
                'mimeType' => $model->file_mime,
                'inline' => true
            ]
        );
    }

}
