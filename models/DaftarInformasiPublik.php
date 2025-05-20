<?php

namespace app\models;

use Yii;
use Ramsey\Uuid\Uuid;
/**
 * This is the model class for table "daftar_informasi_publik".
 *
 * @property int $id
 * @property int $fk_opd
 * @property string $nama_dokumen
 * @property string $tanggal_dibuat
 * @property string $update_at
 * @property int $dibuat_oleh
 * @property string $tipe_dokumen
 * @property string $tahun_dokumen
 * @property string|null $link_url
 * @property string|null $file_name
 * @property string|null $file_size
 * @property string|null $file_type
 * @property string|null $file_mime
 * @property int|null $jumlah_view
 * @property int|null $jumlah_download
 *
 * @property Opd $fkOpd
 */
class DaftarInformasiPublik extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const TIPE_DOKUMEN_FILE = 'file';
    const TIPE_DOKUMEN_URL = 'url';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'daftar_informasi_publik_opd';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['link_url', 'file_name', 'file_size', 'file_type', 'file_mime', 'jumlah_view', 'jumlah_download','file_core'], 'default', 'value' => null],
            [['fk_opd', 'nama_dokumen', 'dibuat_oleh', 'tipe_dokumen', 'tahun_dokumen'], 'required'],
            [['fk_opd', 'dibuat_oleh', 'jumlah_view', 'jumlah_download','file_core'], 'integer'],
            [['nama_dokumen', 'tipe_dokumen', 'link_url', 'file_name','uuid'], 'string'],
            ['link_url', 'url', 'message' => 'Format URL tidak valid. Contoh: https://example.com'],
            [['link_url'], 'required', 'when' => function($model) {
                return $model->tipe_dokumen === 'url';
            }, 'whenClient' => "function (attribute, value) {
                return $('#daftarinformasipublik-tipe_dokumen').val() === 'url';
            }"],
            [['tanggal_dibuat', 'update_at', 'tahun_dokumen'], 'safe'],
            [
                ['file_name'],
                'file',
                'skipOnEmpty' => true,
                'extensions' => 'pdf',
                'maxSize' => 5 * 1024 * 1024,
                'tooBig' => 'Ukuran file maksimal adalah 5MB.',
            ],
            [['file_name'], 'required', 'when' => function($model) {
                return $model->tipe_dokumen === 'file';
            }, 'whenClient' => "function (attribute, value) {
                return $('#daftarinformasipublik-tipe_dokumen').val() === 'file';
            }"],
            
            [['file_core', 'file_mime', 'file_type', 'file_size'], 'safe'],
            ['tipe_dokumen', 'in', 'range' => array_keys(self::optsTipeDokumen())],
            [['fk_opd'], 'exist', 'skipOnError' => true, 'targetClass' => Opd::class, 'targetAttribute' => ['fk_opd' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'fk_opd' => Yii::t('app', 'Nama OPD'),
            'nama_dokumen' => Yii::t('app', 'Nama Dokumen'),
            'tanggal_dibuat' => Yii::t('app', 'Tanggal Pembuatan'),
            'update_at' => Yii::t('app', 'Update At'),
            'dibuat_oleh' => Yii::t('app', 'Dibuat Oleh'),
            'tipe_dokumen' => Yii::t('app', 'Tipe DIP'),
            'tahun_dokumen' => Yii::t('app', 'Tahun Pembuatan'),
            'link_url' => Yii::t('app', 'Link Url'),
            'file_name' => Yii::t('app', 'File Upload'),
            'file_size' => Yii::t('app', 'Ukuran'),
            'file_type' => Yii::t('app', 'File Type'),
            'file_mime' => Yii::t('app', 'File Mime'),
            'jumlah_view' => Yii::t('app', 'Jumlah View'),
            'jumlah_download' => Yii::t('app', 'Jumlah Download'),
        ];
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($this->isNewRecord && empty($this->uuid)) {
                $this->uuid = Uuid::uuid4()->toString();
            }
            return true;
        }
        return false;
    }

    /**
     * Gets query for [[FkOpd]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFkOpd()
    {
        return $this->hasOne(Opd::class, ['id' => 'fk_opd']);
    }


    /**
     * column tipe_dokumen ENUM value labels
     * @return string[]
     */
    public static function optsTipeDokumen()
    {
        return [
            self::TIPE_DOKUMEN_FILE => Yii::t('app', 'file'),
            self::TIPE_DOKUMEN_URL => Yii::t('app', 'url'),
        ];
    }

    /**
     * @return string
     */
    public function displayTipeDokumen()
    {
        return self::optsTipeDokumen()[$this->tipe_dokumen];
    }

    /**
     * @return bool
     */
    public function isTipeDokumenFile()
    {
        return $this->tipe_dokumen === self::TIPE_DOKUMEN_FILE;
    }

    public function setTipeDokumenToFile()
    {
        $this->tipe_dokumen = self::TIPE_DOKUMEN_FILE;
    }

    /**
     * @return bool
     */
    public function isTipeDokumenUrl()
    {
        return $this->tipe_dokumen === self::TIPE_DOKUMEN_URL;
    }

    public function setTipeDokumenToUrl()
    {
        $this->tipe_dokumen = self::TIPE_DOKUMEN_URL;
    }
}
