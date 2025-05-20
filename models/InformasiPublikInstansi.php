<?php

namespace app\models;

use Yii;
use Ramsey\Uuid\Uuid;
/**
 * This is the model class for table "informasi_publik_instansi".
 *
 * @property int $id
 * @property string $judul
 * @property int $kategori_id
 * @property string $isi_informasi
 * @property string $pejabat_menguasai
 * @property string $penanggung_jawab
 * @property string $waktu_pembuatan
 * @property string $bentuk_informasi
 * @property string $waktu_penyimpanan
 * @property string $jenis_media
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property KategoriInformasi $kategori
 */
class InformasiPublikInstansi extends \yii\db\ActiveRecord
{

    // public $kategori_utama;
    // public $sub_kategori;
    // public $detail_kategori;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'informasi_publik_instansi';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['judul', 'kategori_id', 'isi_informasi', 'pejabat_menguasai', 'penanggung_jawab', 'waktu_pembuatan', 'bentuk_informasi', 'waktu_penyimpanan', 'jenis_media'], 'required'],
            [['kategori_id','sub_kategori_id'], 'integer'],
            [['isi_informasi', 'uuid'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['judul', 'pejabat_menguasai', 'penanggung_jawab'], 'string', 'max' => 255],
            [['waktu_pembuatan', 'waktu_penyimpanan'], 'string', 'max' => 125],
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
            'judul' => 'Judul Informasi',
            'kategori_id' => 'Kategori Informasi',
            'sub_kategori_id' => 'Sub Kategori',
            'isi_informasi' => 'Ringkasan Isi Informasi',
            'pejabat_menguasai' => 'Pejabat Yang Menguasai Informasi',
            'penanggung_jawab' => 'Penanggung Jawab Pembuat Informasi',
            'waktu_pembuatan' => 'Waktu Pembuatan Informasi',
            'bentuk_informasi' => 'Bentuk Informasi Yang Tersedia',
            'waktu_penyimpanan' => 'Jangka Waktu Penyimpanan',
            'jenis_media' => 'Jenis Media Yang Memuat Informasi',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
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
     * Gets query for [[Kategori]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getKategori()
    {
        return $this->hasOne(KategoriInformasi::class, ['id' => 'kategori_id']);
    }

    public function getSubKategori()
    {
        return $this->hasOne(KategoriInformasi::class, ['id' => 'sub_kategori_id']);
    }

}
