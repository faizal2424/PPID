<?php

namespace app\models;

use Yii;
use Ramsey\Uuid\Uuid;

/**
 * This is the model class for table "dokumen_informasi_publik".
 *
 * @property int $id
 * @property int $kategori_id
 * @property int $fk_opd
 * @property string $nama_dokumen
 * @property string $keterangan_dokumen
 * @property string $uuid
 * @property string $tanggal_dibuat
 * @property string $update_at
 * @property int $dibuat_oleh
 * @property string $tipe_dokumen
 * @property string $tahun_dokumen
 * @property string|null $link_url
 * @property string|null $file_name
 * @property resource|null $file_core
 * @property string|null $file_size
 * @property string|null $file_type
 * @property string|null $file_mime
 * @property int|null $jumlah_view
 * @property int|null $jumlah_download
 *
 * @property Opd $fkOpd
 * @property KategoriInformasi $kategori
 */
class DokumenInformasiPublik extends \yii\db\ActiveRecord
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
        return 'dokumen_informasi_publik';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['link_url', 'file_name', 'file_core', 'file_size', 'file_type', 'file_mime'], 'default', 'value' => null],
            [['update_at'], 'default', 'value' => 'now()'],
            [['jumlah_download'], 'default', 'value' => 0],
            [['kategori_id', 'fk_opd', 'nama_dokumen', 'keterangan_dokumen', 'uuid', 'dibuat_oleh', 'tipe_dokumen', 'tahun_dokumen'], 'required'],
            [['kategori_id', 'fk_opd', 'dibuat_oleh', 'jumlah_view', 'jumlah_download'], 'integer'],
            [['nama_dokumen', 'keterangan_dokumen', 'tipe_dokumen', 'link_url', 'file_name', 'file_core'], 'string'],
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
            [['tanggal_dibuat', 'update_at', 'tahun_dokumen'], 'safe'],
            [['uuid'], 'string', 'max' => 36],
            [['file_type', 'file_mime'], 'string', 'max' => 50],
            ['tipe_dokumen', 'in', 'range' => array_keys(self::optsTipeDokumen())],
            [['uuid'], 'unique'],
            [['fk_opd'], 'exist', 'skipOnError' => true, 'targetClass' => Opd::class, 'targetAttribute' => ['fk_opd' => 'id']],
            [['kategori_id'], 'exist', 'skipOnError' => true, 'targetClass' => KategoriInformasi::class, 'targetAttribute' => ['kategori_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'kategori_id' => 'Informasi',
            'fk_opd' => 'PPID OPD',
            'nama_dokumen' => 'Judul',
            'keterangan_dokumen' => 'Keterangan Dokumen',
            'uuid' => 'Uuid',
            'tanggal_dibuat' => 'Tanggal',
            'update_at' => 'Update At',
            'dibuat_oleh' => 'Dibuat Oleh',
            'tipe_dokumen' => 'Tipe File',
            'tahun_dokumen' => 'Tahun Dokumen',
            'link_url' => 'Link Url',
            'file_name' => 'File Name',
            'file_core' => 'File Core',
            'file_size' => 'Ukuran',
            'file_type' => 'File Type',
            'file_mime' => 'File Mime',
            'jumlah_view' => 'Jumlah View',
            'jumlah_download' => 'Jumlah Download',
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
     * Gets query for [[Kategori]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getKategori()
    {
        return $this->hasOne(KategoriInformasi::class, ['id' => 'kategori_id']);
    }


    /**
     * column tipe_dokumen ENUM value labels
     * @return string[]
     */
    public static function optsTipeDokumen()
    {
        return [
            self::TIPE_DOKUMEN_FILE => 'file',
            self::TIPE_DOKUMEN_URL => 'url',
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
