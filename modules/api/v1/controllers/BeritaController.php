<?php
namespace app\modules\api\v1\controllers;

use yii\rest\ActiveController;
use yii\data\ActiveDataProvider;
use Yii;
use app\models\Berita;
use app\components\ApiHelper;

class BeritaController extends ActiveController
{
    public $modelClass = 'app\models\Berita';
    public function beforeAction($action)
    {
        $authHeader = Yii::$app->request->headers->get('Authorization');

        // Pastikan Authorization header ada
        if (empty($authHeader) || !preg_match('/^Bearer\s+(\S+)$/', $authHeader, $matches)) {
            return ApiHelper::unauthorized();
        }

        $providedToken = $matches[1];

        // Gunakan key rahasia dari params
        $secretKey = Yii::$app->params['whyalwaysme'] ?? null;

        if (empty($secretKey)) {
            Yii::error('Secret key (whyalwaysme) tidak diset di params.php', __METHOD__);
            return ApiHelper::unauthorized('Konfigurasi server tidak lengkap');
        }

        // Token berlaku setiap 5 menit
        $currentInterval = floor(time() / 300);
        $expectedToken = hash('sha256', $secretKey . $currentInterval);

        // Untuk toleransi waktu: cek juga interval sebelumnya (grace period)
        $previousToken = hash('sha256', $secretKey . ($currentInterval - 1));

        if (!hash_equals($expectedToken, $providedToken) && !hash_equals($previousToken, $providedToken)) {
            return ApiHelper::unauthorized('Token tidak valid atau kedaluwarsa');
        }

        return parent::beforeAction($action);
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
//        $baseUrl = Yii::$app->request->hostInfo . Yii::getAlias('@web');
	  $baseUrl = str_replace('http://', 'https://', Yii::$app->request->hostInfo) . Yii::getAlias('@web');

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
