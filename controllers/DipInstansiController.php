<?php

namespace app\controllers;
use Yii;
use app\models\InformasiPublikInstansi;
use app\models\search\DipInstansi;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * DipInstansiController implements the CRUD actions for InformasiPublikInstansi model.
 */
class DipInstansiController extends Controller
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
                            return Yii::$app->user->can('manajemen-dip');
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
     * Lists all InformasiPublikInstansi models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new DipInstansi();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single InformasiPublikInstansi model.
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
     * Creates a new InformasiPublikInstansi model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new InformasiPublikInstansi();

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                $model->jenis_media = implode(',', $model->jenis_media);
                $model->bentuk_informasi = implode(',', $model->bentuk_informasi);
                
                if($model->save(false)){
                    Yii::$app->session->setFlash('success', 'Data DIP Instansi berhasil disimpan.');
                    return $this->redirect(['index']);
                }
                return $this->redirect(Yii::$app->request->referrer);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing InformasiPublikInstansi model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($uuid)
    {
        $model = $this->findModel($uuid);

        if ($this->request->isPost && $model->load($this->request->post()) ) {
            $model->bentuk_informasi = implode(',', $model->bentuk_informasi);
            $model->jenis_media = implode(',', $model->jenis_media);
            // var_dump($model->jenis_media);
            // die();
            if($model->save(false)){
                Yii::$app->session->setFlash('success', 'Data DIP Instansi berhasil diperbarui.');
                return $this->redirect(['index']);
            }
                return $this->redirect(Yii::$app->request->referrer);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing InformasiPublikInstansi model.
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
     * Finds the InformasiPublikInstansi model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return InformasiPublikInstansi the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($uuid)
    {
        if (($model = InformasiPublikInstansi::findOne(['uuid' => $uuid])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
