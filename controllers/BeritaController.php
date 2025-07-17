<?php

namespace app\controllers;

use Yii;
use app\models\Berita;
use app\models\search\BeritaSearch;
use app\models\KategoriBerita;
use app\models\Tag;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

class BeritaController extends Controller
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
                            return Yii::$app->user->can('manajemen-berita');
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
        $searchModel = new BeritaSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', compact('searchModel', 'dataProvider'));
    }

    public function actionView($uuid)
    {
        return $this->render('view', [
            'model' => $this->findModel($uuid),
        ]);
    }

    public function actionCreate()
    {
        $model = new Berita();
        $model->tanggal_publish = date('Y-m-d H:i:s');
        $model->status = 'draft';
        $model->penulis = Yii::$app->user->id;
        if ($model->load(Yii::$app->request->post())) {
            $model->slug = $this->generateSlug($model->judul);
            // halde tag
            $submittedTags = Yii::$app->request->post('Berita')['tagItems'];
            $tagIds = [];

            foreach ($submittedTags as $tagValue) {
                // Bisa ID atau nama
                if (is_numeric($tagValue)) {
                    $tagIds[] = (int) $tagValue;
                } else {
                    $tag = Tag::findOne(['nama' => $tagValue]);
                    if (!$tag) {
                        $tag = new Tag();
                        $tag->nama = $tagValue;

                        $tag->slug = $this->generateSlug($tag->nama);
                        if (!$tag->save()) continue;
                    }
                    $tagIds[] = $tag->id;
                }
            }

            $model->tagItems = $tagIds;
            if ($model->save(false)) {
                Yii::$app->session->setFlash('success', 'Berita berhasil ditambahkan.');
                return $this->redirect(['view', 'uuid' => $model->uuid]);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'listKategori' => $this->getKategoriList(),
            'listTag' => Tag::find()->all(),
        ]);
    }

    public function actionUpdate($uuid)
    {
        $model = $this->findModel($uuid);

        if ($model->load(Yii::$app->request->post())) {
            $model->slug = $this->generateSlug($model->judul);
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Berita berhasil diperbarui.');
                return $this->redirect(['view', 'uuid' => $model->uuid]);
            }
        }

        return $this->render('update', [
            'model' => $model,
            'listKategori' => $this->getKategoriList(),
            'listTag' => Tag::find()->all(),
        ]);
    }

    public function actionDelete($uuid)
    {
        if (!Yii::$app->user->can('admin') && !Yii::$app->user->can('ppid-utama')) {
            throw new ForbiddenHttpException('Anda tidak memiliki izin untuk menghapus data.');
        }

        $this->findModel($uuid)->delete();
        Yii::$app->session->setFlash('success', 'Berita berhasil dihapus.');
        return $this->redirect(['index']);
    }

    protected function findModel($uuid)
    {
        if (($model = Berita::findOne(['uuid' => $uuid])) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Data tidak ditemukan.');
    }


   protected function getKategoriList()
    {
        $items = KategoriBerita::find()->orderBy(['parent_id' => SORT_ASC, 'nama' => SORT_ASC])->asArray()->all();
        $tree = $this->buildTree($items);
        $list = [];
        $this->flattenTree($tree, $list);
        return $list;
    }

    /**
     * Mengubah array menjadi struktur pohon (tree).
     */
    protected function buildTree(array $elements, $parentId = null)
    {
        $branch = [];
        foreach ($elements as $element) {
            if ($element['parent_id'] == $parentId) {
                $children = $this->buildTree($elements, $element['id']);
                if ($children) {
                    $element['children'] = $children;
                }
                $branch[] = $element;
            }
        }
        return $branch;
    }

    /**
     * Mengubah tree menjadi list datar dengan indentasi.
     */
    protected function flattenTree(array $tree, array &$list, $prefix = '')
    {
        foreach ($tree as $node) {
            $list[$node['id']] = $prefix . $node['nama'];
            if (isset($node['children'])) {
                $this->flattenTree($node['children'], $list, $prefix . '⮞ ');
            }
        }
    }


    protected function generateSlug($text)
    {
        $slug = preg_replace('/[^a-z0-9]+/i', '-', strtolower($text));
        return trim($slug, '-');
    }
}
