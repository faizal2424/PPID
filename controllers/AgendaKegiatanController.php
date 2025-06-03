<?php

namespace app\controllers;

use Yii;
use app\models\AgendaKegiatan;
use app\models\AgendaFoto;
use app\models\search\AgendaKegiatan as AgendaKegiatanSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\UploadedFile;
/**
 * AgendaKegiatanController implements the CRUD actions for AgendaKegiatan model.
 */
class AgendaKegiatanController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::class,
                'only' => ['index', 'view', 'create', 'update', 'delete','delete-foto','hapus-foto-multiple'],
                'rules' => [
                    // Akses umum (selain delete): hanya yang punya permission 'manajemen-opd'
                    [
                        'actions' => ['index', 'view', 'create', 'update'],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('manajemen-galeri');
                        },
                    ],
                    // Akses delete: hanya superadmin dan ppid-utama
                    [
                        'actions' => ['delete','delete-foto','hapus-foto-multiple'],
                        'allow' => true,
                        'roles' => ['admin', 'ppid-utama'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => \yii\filters\VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                    'delete-foto' => ['POST'],
                    'hapus-foto-multiple' => ['POST'],
                ],
            ],
        ];
    }
    

    /**
     * Lists all AgendaKegiatan models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new AgendaKegiatanSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single AgendaKegiatan model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new AgendaKegiatan model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new AgendaKegiatan();

        if ($this->request->isPost) {
            $model->load($this->request->post());

            if ($model->save()) {
                $fotoFiles = UploadedFile::getInstancesByName('fotoFiles');
                $index = 1;
                foreach ($fotoFiles as $file) {
                    $fileName = 'uploads/galeri/' . uniqid() . '.' . $file->extension;
                    if ($file->saveAs($fileName)) {
                        $foto = new AgendaFoto();
                        $foto->agenda_id = $model->id;
                        $foto->file_path = $fileName;

                        // Caption otomatis kombinasi
                        $tanggalFormat = Yii::$app->formatter->asDate($model->tanggal, 'php:d M Y');
                        $foto->caption = "{$model->judul} - {$tanggalFormat} - Foto #{$index}";

                        $foto->save();
                        $index++;
                    }
                }
                Yii::$app->session->setFlash('success', 'Agenda berhasil ditambahkan.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }


    /**
     * Updates an existing AgendaKegiatan model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {

            // Simpan caption yang diupdate
            $fotoUpdates = Yii::$app->request->post('FotoUpdate', []);
            foreach ($fotoUpdates as $fotoData) {
                $foto = AgendaFoto::findOne($fotoData['id']);
                if ($foto && isset($fotoData['caption'])) {
                    $foto->caption = $fotoData['caption'];
                    $foto->save(false);
                }
            }

            // Tambahan: upload foto baru jika ada
            $fotoFiles = UploadedFile::getInstancesByName('fotoFiles');
            $index = $model->getFotos()->count() + 1;

            foreach ($fotoFiles as $file) {
                $fileName = 'uploads/galeri/' . uniqid() . '.' . $file->extension;
                if ($file->saveAs($fileName)) {
                    $foto = new AgendaFoto();
                    $foto->agenda_id = $model->id;
                    $foto->file_path = $fileName;

                    $tanggalFormat = Yii::$app->formatter->asDate($model->tanggal, 'php:d M Y');
                    $foto->caption = "{$model->judul} - {$tanggalFormat} - Foto #{$index}";

                    $foto->save();
                    $index++;
                }
            }

            Yii::$app->session->setFlash('success', 'Agenda berhasil diperbarui.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }


    /**
     * Deletes an existing AgendaKegiatan model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
            Yii::$app->session->setFlash('success', 'Agenda berhasil dihapus.');
        return $this->redirect(['index']);
    }

    public function actionDeleteFoto($id)
    {
        $foto = AgendaFoto::findOne($id);
        if ($foto !== null) {
            $agendaId = $foto->agenda_id;
            // Hapus file dari storage (jika diperlukan)
            if (file_exists($foto->file_path)) {
                @unlink($foto->file_path);
            }
            $foto->delete();
            Yii::$app->session->setFlash('success', 'Foto berhasil dihapus.');
            return $this->redirect(['agenda-kegiatan/update', 'id' => $agendaId]);
        }

        throw new NotFoundHttpException('Foto tidak ditemukan.');
    }

    public function actionHapusFotoMultiple()
    {
        $ids = Yii::$app->request->post('hapus', []);
        if (!empty($ids)) {
            foreach ($ids as $id) {
                $foto = \app\models\AgendaFoto::findOne($id);
                if ($foto) {
                    // Hapus file fisik jika ada
                    @unlink(Yii::getAlias('@webroot') . '/' . $foto->file_path);
                    $foto->delete();
                }
            }
            Yii::$app->session->setFlash('success', 'Foto terpilih berhasil dihapus.');
        } else {
            Yii::$app->session->setFlash('warning', 'Tidak ada foto yang dipilih untuk dihapus.');
        }

        return $this->redirect(Yii::$app->request->referrer);
    }



    /**
     * Finds the AgendaKegiatan model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return AgendaKegiatan the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = AgendaKegiatan::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
