<?php
namespace app\modules\api\v1\controllers;

use yii\rest\ActiveController;
use yii\data\ActiveDataProvider;
use Yii;
use app\models\Berita;

class BeritaController extends ActiveController
{
    public $modelClass = 'app\models\Berita';
    public function beforeAction($action)
    {
        $headerToken = Yii::$app->request->headers->get('Authorization');

        // Harus berupa "Bearer <token>"
        if (strpos($headerToken, 'Bearer ') !== 0) {
            return $this->unauthorizedResponse();
        }

        $providedToken = trim(str_replace('Bearer', '', $headerToken));

        $secretKey = Yii::$app->params['whyalwaysme'] ?? 'default-secret';
        $currentInterval = floor(time() / 300); // Token berlaku per 5 menit
        $expectedToken = hash('sha256', $secretKey . $currentInterval);

        if ($providedToken !== $expectedToken) {
            return $this->unauthorizedResponse();
        }

        return parent::beforeAction($action);
    }

    private function unauthorizedResponse()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        Yii::$app->response->statusCode = 403;
        Yii::$app->end(json_encode([
            'status' => 'error',
            'message' => 'Unauthorized',
        ]));
    }
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // remove authentication filter
        $auth = $behaviors['authenticator'];
        unset($behaviors['authenticator']);
        
        // add CORS filter
        $behaviors['corsFilter'] = [
            'class' => \yii\filters\Cors::class,
        ];
        
        // re-add authentication filter
        $behaviors['authenticator'] = $auth;
        // avoid authentication on CORS-pre-flight requests (HTTP OPTIONS method)
        $behaviors['authenticator']['except'] = ['options'];

        return $behaviors;
    }

    public function actions()
    {
        $actions = parent::actions();
        
        // Nonaktifkan aksi create, update, delete
        unset($actions['create'], $actions['update'], $actions['delete']);
        
        // Sesuaikan data provider untuk index
        $actions['index']['prepareDataProvider'] = [$this, 'prepareDataProvider'];
        return $actions;
    }

    public function prepareDataProvider()
    {
        // Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $query = Berita::find()->where(['status' => 'published']);

        if ($search = Yii::$app->request->get('search')) {
            $query->andFilterWhere(['like', 'judul', $search]);
        }

        $dataProvider =  new ActiveDataProvider([
            'query' => $query->orderBy(['tanggal_publish' => SORT_DESC]),
            'pagination' => [
                'pageSize' => Yii::$app->request->get('per-page', 10),
            ],
        ]);

        $models = $dataProvider->getModels();
    
        if (empty($models)) {
            return [
                'value' => 0,
                'message' => 'Data tidak ditemukan',
                'data' => [],
            ];
        }

        // Format data
        $data = array_map(fn($model) => [
            'id' => $model->uuid,
            'title' => $model->judul,
            'slug' => $model->slug,
            'highlight' => $model->highlight,
            'featured_image' => $model->thumbnailUrl,
            'isi' => $this->fixImageSrc($model->isi),
            'meta_keywords' => $model->meta_keywords,
            'modified' => $model->tanggal_publish,
            'lokasi' => $model->lokasi,
            'status' => $model->status,
            'tags' => implode(', ', \yii\helpers\ArrayHelper::getColumn($model->tags, 'nama')),
            'link' => NULL,
            'kategori' => $model->kategori ? $model->kategori->fullPath : null,
            'author' => $model->authorProfile ? $model->authorProfile->name : null,

            
        ], $models);
    
        return [
            'value' => 1,
            'message' => 'success',
            'data' => $data,
        ];
    }

    public function fixImageSrc($content)
    {
        $baseUrl = Yii::$app->request->hostInfo . Yii::getAlias('@web');

        return preg_replace_callback(
            '/<img[^>]+src="(\/uploads[^"]+)"/i',
            function ($matches) use ($baseUrl) {
                return str_replace($matches[1], $baseUrl . $matches[1], $matches[0]);
            },
            $content
        );
    }

    public function actionList()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $query = Berita::find()->where(['status' => 'published'])->orderBy(['tanggal_publish' => SORT_DESC]);

        $berita = $query
            ->limit(Yii::$app->request->get('limit', 10))
            ->all();

        $data = array_map(function ($model) {
            return [
                'id' => $model->uuid,
                'author' => $model->authorProfile ? $model->authorProfile->name : null,
                'date' => $model->tanggal_publish,
                'modified' => $model->updated_at ?? $model->tanggal_publish,
                'isi' => $this->fixImageSrc($model->isi),
                'meta_keywords' => $model->meta_keywords,
                'title' => $model->judul,
                'excerpt' => $this->generateExcerpt($model->isi),
                'kategori' => $model->kategori ? $model->kategori->fullPath : null,
                'tags' => implode(', ', \yii\helpers\ArrayHelper::getColumn($model->tags, 'nama')),
                'slug' => $model->slug,
                'featured_image' => $model->thumbnailUrl ? $model->thumbnailUrl : null,
                'link' => NULL,
            ];
        }, $berita);

        return $data;
    }

    private function generateExcerpt($content, $length = 100)
    {
        $plainText = strip_tags($content);
        return mb_substr($plainText, 0, $length) . '...';
    }

}
