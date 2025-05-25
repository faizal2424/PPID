<?php

namespace app\controllers;
use Yii;
use app\models\HeroSlider;
use app\models\search\HeroSlider as HeroSliderSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * HeroSliderController implements the CRUD actions for HeroSlider model.
 */
class HeroSliderController extends Controller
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
                            return Yii::$app->user->can('manajemen-slider');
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
     * Lists all HeroSlider models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new HeroSliderSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single HeroSlider model.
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
     * Creates a new HeroSlider model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new HeroSlider();

        if ($model->load(Yii::$app->request->post())) {
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
      
                if ($model->imageFile) {
                    $filename = 'slider_' . time() . '.' . $model->imageFile->extension;
                    $path = 'uploads/slider/' . $filename;

                    if ($model->imageFile->saveAs($path)) {
                        $model->image_path = $path;
                    }
                }

                if ($model->save(false)) {
                    Yii::$app->session->setFlash('success', 'Slider berhasil ditambahkan.');
                    return $this->redirect(['index']);
                }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing HeroSlider model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $oldImage = $model->image_path;

        if ($model->load(Yii::$app->request->post())) {
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');

                if ($model->imageFile) {
                    $filename = 'slider_' . time() . '.' . $model->imageFile->extension;
                    $path = 'uploads/slider/' . $filename;

                    if ($model->imageFile->saveAs($path)) {
                        // Delete old image
                        if ($oldImage && file_exists($oldImage)) {
                            @unlink($oldImage);
                        }
                        $model->image_path = $path;
                    }
                } else {
                    $model->image_path = $oldImage; // retain old image if not changed
                }

                if ($model->save(false)) {
                    Yii::$app->session->setFlash('success', 'Slider berhasil diperbarui.');
                    return $this->redirect(['index']);
                }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing HeroSlider model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the HeroSlider model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return HeroSlider the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = HeroSlider::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
