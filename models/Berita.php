<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use Ramsey\Uuid\Uuid;
use yii\imagine\Image;
/**
 * This is the model class for table "berita".
 *
 * @property int $id
 * @property string $judul
 * @property string $slug
 * @property string|null $highlight
 * @property string $isi
 * @property string|null $meta_keywords
 * @property string $tanggal_publish
 * @property string $penulis
 * @property string|null $lokasi
 * @property int|null $kategori_id
 * @property string $status
 * @property string $created_at
 * @property string $updated_at
 *
 * @property KategoriBerita $kategori
 * @property Tag[] $tags
 */
class Berita extends ActiveRecord
{
    public $tagItems = []; // untuk form handling tag id
    private $_oldFirstImage;

    public static function tableName()
    {
        return 'berita';
    }

    public function rules()
    {
        return [
            [['judul', 'slug', 'isi', 'tanggal_publish', 'penulis', 'status','uuid'], 'required'],
            [['isi', 'highlight','uuid','thumbnail'], 'string'],
            [['tanggal_publish', 'created_at', 'updated_at'], 'safe'],
            [['kategori_id'], 'integer'],
            [['judul', 'slug', 'penulis', 'lokasi', 'meta_keywords'], 'string', 'max' => 255],
            [['status'], 'in', 'range' => ['draft', 'published', 'archived']],
            [['slug'], 'unique'],
            [['kategori_id'], 'exist', 'skipOnError' => true, 'targetClass' => KategoriBerita::class, 'targetAttribute' => ['kategori_id' => 'id']],
            [['tagItems'], 'safe'], // untuk input multi-tag
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'judul' => 'Judul',
            'slug' => 'Slug',
            'highlight' => 'Ringkasan',
            'isi' => 'Isi Berita',
            'meta_keywords' => 'Meta Keywords',
            'tanggal_publish' => 'Tanggal Publish',
            'penulis' => 'Penulis',
            'lokasi' => 'Lokasi',
            'kategori_id' => 'Kategori',
            'status' => 'Status',
            'created_at' => 'Dibuat Pada',
            'updated_at' => 'Diupdate Pada',
            'tagItems' => 'Tags',
        ];
    }

    public function getKategori()
    {
        return $this->hasOne(KategoriBerita::class, ['id' => 'kategori_id']);
    }

    public function getTags()
    {
        return $this->hasMany(Tag::class, ['id' => 'tag_id'])
            ->viaTable('berita_tag', ['berita_id' => 'id']);
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($this->isNewRecord && empty($this->uuid)) {
                $this->uuid = Uuid::uuid4()->toString();
            }

            if (!$insert) {
                $this->_oldFirstImage = $this->getFirstImageUrlFromIsi($this->getOldAttribute('isi'));
            }

            return true;
        }
        return false;
    }


    // Sync tag items (dipakai di controller)
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        $newFirstImage = $this->getFirstImageUrlFromIsi($this->isi);
        if ($insert || $newFirstImage !== $this->_oldFirstImage) {
            $this->generateThumbnailFromIsi(true);
        }

        if (is_array($this->tagItems)) {
            \Yii::$app->db->createCommand()->delete('berita_tag', ['berita_id' => $this->id])->execute();
            foreach ($this->tagItems as $tagId) {
                \Yii::$app->db->createCommand()->insert('berita_tag', [
                    'berita_id' => $this->id,
                    'tag_id' => $tagId
                ])->execute();
            }
        }
    }

    private function getFirstImageUrlFromIsi($isi)
    {
        if (preg_match('/<img[^>]+src="([^">]+)"/i', $isi, $matches)) {
            return $matches[1];
        }
        return null;
    }



    public function afterFind()
    {
        parent::afterFind();
        $this->tagItems = $this->getTags()->select('id')->column();
    }

    private function generateThumbnailFromIsi($force = true)
    {
        if (empty($this->isi) || !extension_loaded('gd')) {
            return;
        }

        if (preg_match('/<img[^>]+src="([^">]+)"/i', $this->isi, $matches)) {
            $imageUrl = $matches[1];
            $localPath = Yii::getAlias('@webroot') . parse_url($imageUrl, PHP_URL_PATH);

            if (is_file($localPath)) {
                $thumbDir = Yii::getAlias('@webroot/uploads/thumbnails');
                $thumbPath = $thumbDir . '/' . $this->id . '.jpg';

                if (!is_dir($thumbDir)) {
                    @mkdir($thumbDir, 0777, true);
                }

                if (!file_exists($thumbPath) || $force) {
                    try {
                        $image = \yii\imagine\Image::getImagine()->open($localPath);

                        $image->thumbnail(new \Imagine\Image\Box(400, 250))
                            ->save($thumbPath, ['quality' => 75]);

                        $this->thumbnail = '/uploads/thumbnails/' . $this->id . '.jpg';
                        $this->save(false, ['thumbnail']);
                    } catch (\Exception $e) {
                        Yii::error("Thumbnail error: " . $e->getMessage());
                    }
                }
            }
        }
    }
    public function getAuthorProfile()
    {
        return $this->hasOne(Profile::class, ['user_id' => 'penulis']);
    }

    public function getAuthor()
    {
        return $this->hasOne(User::class, ['id' => 'penulis']);
    }

    public function getThumbnailUrl()
    {
        return Yii::$app->request->hostInfo . Yii::getAlias('@web') . $this->thumbnail;
    }

}
