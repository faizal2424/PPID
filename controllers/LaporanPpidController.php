<?php

namespace app\controllers;
use Yii;
use app\models\LaporanPpid;
use app\models\search\LaporanPpid as LaporanPpidSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\UploadedFile;
/**
 * LaporanPpidController implements the CRUD actions for LaporanPpid model.
 */
class LaporanPpidController extends Controller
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
                        'actions' => ['index', 'view', 'create', 'update'],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('laporan-ppid');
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
     * Lists all LaporanPpid models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new LaporanPpidSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single LaporanPpid model.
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
     * Creates a new LaporanPpid model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new LaporanPpid();

        if ($model->load(Yii::$app->request->post())) {
            $model->pdf_file = UploadedFile::getInstance($model, 'pdf_file');
            $model->image_file = UploadedFile::getInstance($model, 'image_file');
            $model->slug = $model->slugify($model->title);
            $model->uploadFiles();
            if ($model->save(false)) {
                Yii::$app->session->setFlash('success', 'Laporan berhasil ditambahkan.');
                return $this->redirect(['index']);
            }
        }

        return $this->render('create', ['model' => $model]);
    }

    /**
     * Updates an existing LaporanPpid model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = LaporanPpid::findOne($id);

        if ($model->load(Yii::$app->request->post())) {
            $model->pdf_file = UploadedFile::getInstance($model, 'pdf_file');
            $model->image_file = UploadedFile::getInstance($model, 'image_file');

            $model->uploadFiles();

            if ($model->save(false)) {
                Yii::$app->session->setFlash('success', 'Data berhasil diperbarui.');
                return $this->redirect(['index']);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing LaporanPpid model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
            Yii::$app->session->setFlash('success', 'Laporan berhasil dihapus.');
        return $this->redirect(['index']);
    }

    /**
     * Finds the LaporanPpid model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return LaporanPpid the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = LaporanPpid::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
