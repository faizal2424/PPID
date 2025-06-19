<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "opd".
 *
 * @property int $id
 * @property string $nama_opd
 * @property string $alamat
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $website
 * @property string $jenis
 * @property string $created_at
 * @property string $updated_at
 *
 * @property DaftarInformasiPublik[] $daftarInformasiPubliks
 */
class Opd extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const JENIS_SEKRETARIAT = 'SEKRETARIAT';
    const JENIS_BADAN = 'BADAN';
    const JENIS_DINAS = 'DINAS';
    const JENIS_RSUD = 'RSUD';
    const JENIS_SATPOL = 'SATPOL';
    const JENIS_UNIT_LAYANAN = 'UNIT LAYANAN';
    const JENIS_KECAMATAN = 'KECAMATAN';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'opd';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['phone', 'email', 'website','nomor_wa'], 'default', 'value' => null],
            [['nama_opd', 'alamat', 'jenis'], 'required'],
            [['alamat', 'jenis'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['nama_opd'], 'string', 'max' => 255],
            [['phone'], 'string', 'max' => 50],
            [['email', 'website'], 'string', 'max' => 150],
            ['jenis', 'in', 'range' => array_keys(self::optsJenis())],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'nama_opd' => Yii::t('app', 'Nama OPD / Unit Kerja'),
            'alamat' => Yii::t('app', 'Alamat'),
            'phone' => Yii::t('app', 'Telp'),
            'nomor_wa' => Yii::t('app', 'Nomor Whatsapp'),
            'email' => Yii::t('app', 'Email'),
            'website' => Yii::t('app', 'Website'),
            'jenis' => Yii::t('app', 'Jenis OPD / Unit Kerja'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }

     public function getPic()
    {

        return $this->hasOne(Profile::class, ['opd_id' => 'id']);
    }

    /**
     * Gets query for [[DaftarInformasiPubliks]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDaftarInformasiPubliks()
    {
        return $this->hasMany(DaftarInformasiPublik::class, ['fk_opd' => 'id']);
    }

    public function getJawabanPermohonan()
    {
        return $this->hasMany(JawabanPermohonan::class, ['opd_id' => 'id']);
    }



    /**
     * column jenis ENUM value labels
     * @return string[]
     */
    public static function optsJenis()
    {
        return [
            self::JENIS_SEKRETARIAT => Yii::t('app', 'SEKRETARIAT'),
            self::JENIS_BADAN => Yii::t('app', 'BADAN'),
            self::JENIS_DINAS => Yii::t('app', 'DINAS'),
            self::JENIS_RSUD => Yii::t('app', 'RSUD'),
            self::JENIS_SATPOL => Yii::t('app', 'SATPOL'),
            self::JENIS_UNIT_LAYANAN => Yii::t('app', 'UNIT LAYANAN'),
            self::JENIS_KECAMATAN => Yii::t('app', 'KECAMATAN'),
        ];
    }

    /**
     * @return string
     */
    public function displayJenis()
    {
        return self::optsJenis()[$this->jenis];
    }

    /**
     * @return bool
     */
    public function isJenisSekretariat()
    {
        return $this->jenis === self::JENIS_SEKRETARIAT;
    }

    public function setJenisToSekretariat()
    {
        $this->jenis = self::JENIS_SEKRETARIAT;
    }

    /**
     * @return bool
     */
    public function isJenisBadan()
    {
        return $this->jenis === self::JENIS_BADAN;
    }

    public function setJenisToBadan()
    {
        $this->jenis = self::JENIS_BADAN;
    }

    /**
     * @return bool
     */
    public function isJenisDinas()
    {
        return $this->jenis === self::JENIS_DINAS;
    }

    public function setJenisToDinas()
    {
        $this->jenis = self::JENIS_DINAS;
    }

    /**
     * @return bool
     */
    public function isJenisRsud()
    {
        return $this->jenis === self::JENIS_RSUD;
    }

    public function setJenisToRsud()
    {
        $this->jenis = self::JENIS_RSUD;
    }

    /**
     * @return bool
     */
    public function isJenisSatpol()
    {
        return $this->jenis === self::JENIS_SATPOL;
    }

    public function setJenisToSatpol()
    {
        $this->jenis = self::JENIS_SATPOL;
    }

    /**
     * @return bool
     */
    public function isJenisUnitLayanan()
    {
        return $this->jenis === self::JENIS_UNIT_LAYANAN;
    }

    public function setJenisToUnitLayanan()
    {
        $this->jenis = self::JENIS_UNIT_LAYANAN;
    }

    /**
     * @return bool
     */
    public function isJenisKecamatan()
    {
        return $this->jenis === self::JENIS_KECAMATAN;
    }

    public function setJenisToKecamatan()
    {
        $this->jenis = self::JENIS_KECAMATAN;
    }
}
