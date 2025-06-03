<?php

namespace app\controllers;

use Yii;
use app\models\KategoriInformasi;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

class KategoriInformasiController extends \yii\web\Controller
{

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
                            return Yii::$app->user->can('layanan-ppid');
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

    public function actionIndex()
    {
        $models = KategoriInformasi::find()->orderBy(['parent_id' => SORT_ASC, 'urutan' => SORT_ASC])->all();

        return $this->render('index', [
            'models' => $models,
        ]);
    }

    public function actionSubKategoriList()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $out = ['output' => '', 'selected' => ''];

        if (isset($_POST['depdrop_parents'])) {
            $parents = $_POST['depdrop_parents'];
            if ($parents != null) {
                $kategori_id = $parents[0];
                $data = \app\models\KategoriInformasi::find()
                    ->select(['id', 'nama AS name'])
                    ->where(['parent_id' => $kategori_id])
                    ->asArray()
                    ->all();

                $out['output'] = $data;
                return $out;
            }
        }

        return $out;
    }



    public function actionSubkategori()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $out = [];

        if (isset($_POST['depdrop_parents'])) {
            $parents = $_POST['depdrop_parents'];
            if ($parents != null) {
                $parent_id = $parents[0];
                $subkategori = \app\models\KategoriInformasi::find()
                    ->where(['parent_id' => $parent_id])
                    ->select(['id', 'nama'])
                    ->asArray()
                    ->all();

                $output = [];
                foreach ($subkategori as $sub) {
                    $output[] = ['id' => $sub['id'], 'name' => $sub['nama']];
                }

                return ['output' => $output, 'selected' => $model->sub_kategori ?? ''];
            }
        }

        return ['output' => [], 'selected' => ''];
    }


    public function actionDetailSubkategori()
    {
        $out = [];
        if (isset($_POST['depdrop_parents'])) {
            $parent_id = $_POST['depdrop_parents'][0];
            $out = KategoriInformasi::find()
                ->select(['id', 'nama AS name'])
                ->where(['parent_id' => $parent_id])
                ->asArray()
                ->all();
        }
        return json_encode(['output' => $out, 'selected' => '']);
    }



    // CREATE: Tambah kategori
    public function actionCreate()
    {
        $model = new KategoriInformasi();

        if ($model->load(Yii::$app->request->post()) && $model->save(false)) {
            Yii::$app->session->setFlash('success', 'Kategori berhasil ditambahkan.');
            return $this->redirect(['index']);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    // UPDATE: Edit kategori
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save(false)) {
            Yii::$app->session->setFlash('success', 'Kategori berhasil diperbarui.');
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    // DELETE: Hapus kategori
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Kategori berhasil dihapus.');
        return $this->redirect(['index']);
    }

    // METHOD: Ambil model
    protected function findModel($id)
    {
        if (($model = KategoriInformasi::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Data kategori tidak ditemukan.');
    }

}
