<?php

namespace app\models;

use Yii;
use yii\helpers\Url;

/**
 * This is the model class for table "informasi_publik_detail".
 *
 * @property int $id
 * @property int $informasi_publik_id
 * @property string|null $penanggung_jawab
 * @property string|null $tahun_penerbitan
 * @property string|null $bentuk_informasi
 * @property string|null $jangka_waktu
 * @property string|null $jenis_media
 * @property string|null $url_eksternal
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property InformasiPublik $informasiPublik
 */
class InformasiPublikDetail extends \yii\db\ActiveRecord
{
public $uploadedFiles;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'informasi_publik_detail';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['penanggung_jawab', 'tahun_penerbitan', 'bentuk_informasi', 'jangka_waktu', 'jenis_media', 'url_eksternal'], 'default', 'value' => null],
            [['informasi_publik_id'], 'required'],
            [['informasi_publik_id'], 'integer'],
            [['jenis_media', 'url_eksternal'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['penanggung_jawab'], 'string', 'max' => 255],
            [['tahun_penerbitan'], 'string', 'max' => 50],
             [['uploadedFiles'], 'file', 'maxFiles' => 10, 'skipOnEmpty' => true],
            [['bentuk_informasi', 'jangka_waktu'], 'string', 'max' => 100],
            [['informasi_publik_id'], 'exist', 'skipOnError' => true, 'targetClass' => InformasiPublik::class, 'targetAttribute' => ['informasi_publik_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'informasi_publik_id' => 'Informasi Publik ID',
            'penanggung_jawab' => 'Penanggung Jawab',
            'tahun_penerbitan' => 'Tahun Penerbitan',
            'bentuk_informasi' => 'Bentuk Informasi',
            'jangka_waktu' => 'Jangka Waktu',
            'jenis_media' => 'Jenis Media',
            'url_eksternal' => 'Url Eksternal',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[InformasiPublik]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInformasiPublik()
    {
        return $this->hasOne(InformasiPublik::class, ['id' => 'informasi_publik_id']);
    }

        public function getUploadPath()
    {
        return Yii::getAlias('@webroot/uploads/informasi/' . $this->informasi_publik_id);
    }

    public function getInitialPreviews()
    {
        $previews = [];
        $path = $this->getUploadPath();
        if (is_dir($path)) {
            foreach (glob("$path/*.pdf") as $file) {
                $previews[] = Url::to('@web/uploads/informasi/  ' . $this->informasi_publik_id . '/' . basename($file), true);
            }
        }
        return $previews;
    }

    public function getInitialPreviewConfig()
    {
        $configs = [];
        $path = $this->getUploadPath();
        if (is_dir($path)) {
            foreach (glob("$path/*.pdf") as $file) {
                $configs[] = [
                    'caption' => basename($file),
                    'url' => Url::to(['delete-file']),
                    'key' => basename($file),
                ];
            }
        }
        return $configs;
    }

}
