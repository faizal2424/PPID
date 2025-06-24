<?php

namespace app\models;

use Yii;
use yii\db\Expression;
use yii\db\Transaction;
use Ramsey\Uuid\Uuid;
use app\models\PermohonanTracer;
/**
 * This is the model class for table "permohonan_informasi".
 *
 * @property int $id
 * @property string $uuid
 * @property string $metode
 * @property string $kategori_permintaan
 * @property string $nik
 * @property string $nama_lengkap
 * @property string $ktp_pribadi
 * @property string $alamat
 * @property string $email
 * @property string $telepon
 * @property string $pekerjaan
 * @property string $rincian_informasi
 * @property string $tujuan_penggunaan
 * @property string $cara_memperoleh
 * @property string $salinan_informasi
 * @property string $cara_mendapatkan
 * @property string $status_verifikasi
 * @property int|null $verified_by
 * @property string|null $verified_at
 * @property int|null $opd_id
 * @property int|null $created_by
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property User $createdBy
 * @property Opd $opd
 * @property User $verifiedBy
 */
class PermohonanInformasi extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const METODE_ONLINE = 'Online';
    const METODE_OFFLINE = 'Offline';
    const KATEGORI_PERMINTAAN_PERORANGAN = 'Perorangan';
    const KATEGORI_PERMINTAAN_BADAN_HUKUM = 'Lembaga / Organisasi';
    const KATEGORI_PERMINTAAN_ORGANISASI = 'Kelompok Orang';
    const SALINAN_INFORMASI_SOFTCOPY = 'Softcopy';
    const SALINAN_INFORMASI_HARDCOPY = 'Hardcopy';
    const STATUS_VERIFIKASI_MENUNGGU = 'Menunggu';
    const STATUS_VERIFIKASI_DIPROSES = 'Diproses';
    const STATUS_VERIFIKASI_DISETUJUI = 'Disetujui';
    const STATUS_VERIFIKASI_DITOLAK = 'Ditolak';
    const SCENARIO_CREATE = 'create';
    const SCENARIO_UPDATE = 'update';

    // public $opd_id = [];
    // batas waktu penyelesaian permohonan
    public $batas_waktu;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'permohonan_informasi';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['verified_by', 'verified_at', 'opd_id', 'created_by'], 'default', 'value' => null],
            [['metode'], 'default', 'value' => 'Online'],
            [['status_verifikasi'], 'default', 'value' => 'Menunggu'],
            [['tanggal_permohonan','tahun','nomor_urut','uuid','kode_permohonan', 'kategori_permintaan', 'nik', 'alamat', 'email', 'telepon', 'pekerjaan', 'rincian_informasi', 'tujuan_penggunaan', 'cara_memperoleh', 'salinan_informasi', 'cara_mendapatkan'], 'required'],
            ['tanggal_permohonan', 'date', 'format' => 'php:Y-m-d'],
            ['tanggal_permohonan', 'validateTanggalPermohonan'],
            [['checklist_formulir','checklist_ktp','catatan_pemohon','nomor_pendaftaran','metode', 'kategori_permintaan', 'alamat', 'rincian_informasi', 'tujuan_penggunaan', 'cara_memperoleh', 'salinan_informasi', 'cara_mendapatkan','status_verifikasi','alasan_penolakan','respon_pemohon'], 'string'],
            [['verified_by', 'created_by','respon_status'], 'integer'],
            [['verified_at', 'created_at', 'updated_at','batas_waktu','tanggal_selesai'], 'safe'],
            [['uuid','kode_permohonan'], 'string', 'max' => 36],
            [['nik', 'telepon'], 'string', 'max' => 20],
            ['opd_id', 'each', 'rule' => ['integer']],
            [['nama_lengkap',  'email','jenis_kelamin'], 'string', 'max' => 255],
            ['email', 'email'],
            // [['jenis_kelamin'], 'default', 'value' => 'Other'],

            ['telepon', 'match', 'pattern' => '/^08\d{8,11}$/', 'message' => 'Telepon harus diawali 08 dan maksimal 13 digit angka.'],

            ['nik', 'match', 'pattern' => '/^\d{16}$/', 'message' => 'NIK harus terdiri dari 16 digit angka.'],

            [['ktp_pribadi','akta_notaris','surat_kuasa'], 'required', 'on' => self::SCENARIO_CREATE],

            [['akta_notaris','surat_kuasa','ktp_pribadi'], 'file', 
                'skipOnEmpty' => true, 
                'extensions' => ['pdf', 'jpg', 'jpeg', 'png'], 
                'maxSize' => 2 * 1024 * 1024, // 2MB
                'tooBig' => 'Ukuran file maksimal 2MB.',
                'wrongExtension' => 'Format harus pdf, jpg, jpeg, atau png.',
            ],

            // Lembaga
            [['nama_lembaga'], 'required', 'when' => function ($model) {
                return $model->kategori_permintaan === 'Lembaga / Organisasi';
            }, 'whenClient' => "function (attribute, value) {
                return $('#kategori-permintaan').val() === 'Lembaga / Organisasi';
            }"],

            // Untuk kategori Perorangan ATAU belum dipilih (null / kosong)
            [['nama_lengkap', 'jenis_kelamin'], 'required',
                'when' => function ($model) {
                    return $model->kategori_permintaan === 'Perorangan' || empty($model->kategori_permintaan);
                },
                'whenClient' => "function (attribute, value) {
                    var val = $('#kategori-permintaan').val();
                    return val === 'Perorangan' || val === '';
                }",
                'message' => '{attribute} tidak boleh kosong.'
            ],


            // Kelompok Orang
            [['nama_kelompok'], 'required', 'when' => function($model) {
                return $model->kategori_permintaan === 'Kelompok Orang';
            }, 'whenClient' => "function (attribute, value) {
                return $('#kategori-permintaan').val() === 'Kelompok Orang';
            }"],
            
            [['pekerjaan'], 'string', 'max' => 100],
            ['metode', 'in', 'range' => array_keys(self::optsMetode())],
            ['kategori_permintaan', 'in', 'range' => array_keys(self::optsKategoriPermintaan())],
            ['salinan_informasi', 'in', 'range' => array_keys(self::optsSalinanInformasi())],
            ['status_verifikasi', 'in', 'range' => array_keys(self::optsStatusVerifikasi())],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['created_by' => 'id']],
            [['verified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['verified_by' => 'id']],
        ];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['update-dokumen'] = ['ktp_pribadi'];
        return $scenarios;
    }


    public function validateTanggalPermohonan($attribute, $params)
    {
        if (strtotime($this->$attribute) > strtotime(date('Y-m-d'))) {
            $this->addError($attribute, 'Tanggal permohonan tidak boleh melebihi hari ini.');
        }
    }
    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        $tahun = (int) date('Y');
        $this->tahun = $tahun;
        $db = Yii::$app->db;

        if ($this->isNewRecord) {
            $this->uuid = $this->uuid ?? \Ramsey\Uuid\Uuid::uuid4()->toString();

            $transaction = $db->beginTransaction(Transaction::SERIALIZABLE);
            try {
                $maxUrut = $db->createCommand("
                    SELECT MAX(nomor_urut) FROM permohonan_informasi WHERE tahun = :tahun FOR UPDATE
                ", [':tahun' => $tahun])->queryScalar();

                $this->nomor_urut = ($maxUrut ?? 0) + 1;

                // Generate kode_permohonan: YY-0001
                $tahun2Digit = substr($tahun, -2);
                $noUrutFormatted = str_pad($this->nomor_urut, 4, '0', STR_PAD_LEFT);
                $this->kode_permohonan = "{$tahun2Digit}-{$noUrutFormatted}";

                $transaction->commit();
            } catch (\Throwable $e) {
                $transaction->rollBack();
                throw $e;
            }
            $this->pemohon_token = Yii::$app->security->generateRandomString(48);

        }

        // Jika status berubah menjadi 'disetujui' dan nomor_pendaftaran belum ada
        if ($this->status_verifikasi === 'Disetujui' && empty($this->nomor_pendaftaran)) {
            $bulanRomawi = $this->getRomanMonth((int) date('m'));

            $kodeKlasifikasi = '500.12.18.1';
            $kodePI = 'PI';
            $noUrutFormatted = $this->nomor_urut < 1000
                ? str_pad($this->nomor_urut, 3, '0', STR_PAD_LEFT)
                : (string) $this->nomor_urut;

            $this->nomor_pendaftaran = "{$kodeKlasifikasi}/{$kodePI}/{$bulanRomawi}/{$noUrutFormatted}/{$tahun}";
        }

        // Pastikan array, lalu encode jadi string JSON
        if (is_array($this->opd_id)) {
            // $this->opd_id = json_encode($this->opd_id);
            $this->opd_id = json_encode(array_map('strval', $this->opd_id));
        }
        return true;
    }

    public function afterFind()
    {
        parent::afterFind();

        if (!empty($this->opd_id)) {
            $decoded = json_decode($this->opd_id, true);
            $this->opd_id = is_array($decoded) ? $decoded : [];
        } else {
            $this->opd_id = [];
        }
    }


    protected function getRomanMonth($month)
    {
        $romans = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];
        return $romans[$month] ?? '';
    }
    
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'uuid' => 'Uuid',
            'metode' => 'Metode',
            'kategori_permintaan' => 'Kategori Permintaan',
            'nik' => 'NIK',
            'nama_lengkap' => 'Nama Pemohon',
            'ktp_pribadi' => 'Upload KTP',
            'alamat' => 'Alamat',
            'email' => 'Email',
            'telepon' => 'Telp / Nomor WA',
            'pekerjaan' => 'Pekerjaan',
            'rincian_informasi' => 'Rincian Informasi',
            'tujuan_penggunaan' => 'Tujuan Penggunaan',
            'cara_memperoleh' => 'Cara Memperoleh Informasi',
            'salinan_informasi' => 'Salinan Informasi',
            'cara_mendapatkan' => 'Cara Mendapatkan Informasi',
            'status_verifikasi' => 'Status',
            'verified_by' => 'Verified By',
            'verified_at' => 'Verified At',
            'opd_id' => 'Nama OPD',
            'checklist_formulir' => 'Formulir Permohonan',
            'checklist_ktp' => 'KTP / Identitas Pribadi',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getTracers()
    {
        return $this->hasMany(PermohonanTracer::class, ['permohonan_id' => 'id'])->orderBy(['change_at' => SORT_DESC]);
    }

    public function getJawabanOpd()
    {
        return $this->hasMany(JawabanPermohonan::class, ['permohonan_id' => 'id']);
    }

    public function isDokumenLengkap()
    {
        return $this->checklist_formulir === 'Y' && $this->checklist_ktp === 'Y';
    }


    public function addTracer($status, $catatan, $userId)
    {
        $tracer = new PermohonanTracer();
        $tracer->permohonan_id = $this->id;
        $tracer->status = $status;
        $tracer->catatan = $catatan;
        $tracer->change_by = $userId;
        return $tracer->save(false);
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    /**
     * Gets query for [[Opd]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOpd()
    {
        return $this->hasOne(Opd::class, ['id' => 'opd_id']);
    }
    
    public function getOpdList()
    {
        $ids = is_array($this->opd_id) ? $this->opd_id : json_decode($this->opd_id, true);
        return \app\models\Opd::find()
            ->where(['id' => $ids])
            ->orderBy('nama_opd')
            ->all();
    }

    public function getOpdNames()
    {
        $ids = is_array($this->opd_id) ? $this->opd_id : json_decode($this->opd_id, true);
        return \app\models\Opd::find()
            ->where(['id' => $ids])
            ->select('nama_opd')
            ->column();
    }
    /**
     * Gets query for [[VerifiedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVerifiedBy()
    {
        return $this->hasOne(User::class, ['id' => 'verified_by']);
    }


    /**
     * column metode ENUM value labels
     * @return string[]
     */
    public static function optsMetode()
    {
        return [
            self::METODE_ONLINE => 'Online',
            self::METODE_OFFLINE => 'Offline',
        ];
    }

    /**
     * column kategori_permintaan ENUM value labels
     * @return string[]
     */
    public static function optsKategoriPermintaan()
    {
        return [
            self::KATEGORI_PERMINTAAN_PERORANGAN => 'Perorangan',
            self::KATEGORI_PERMINTAAN_BADAN_HUKUM => 'Lembaga / Organisasi',
            self::KATEGORI_PERMINTAAN_ORGANISASI => 'Kelompok Orang',
        ];
    }

    /**
     * column salinan_informasi ENUM value labels
     * @return string[]
     */
    public static function optsSalinanInformasi()
    {
        return [
            self::SALINAN_INFORMASI_SOFTCOPY => 'Softcopy',
            self::SALINAN_INFORMASI_HARDCOPY => 'Hardcopy',
        ];
    }

    /**
     * column status_verifikasi ENUM value labels
     * @return string[]
     */
    public static function optsStatusVerifikasi()
    {
        return [
            self::STATUS_VERIFIKASI_MENUNGGU => 'Menunggu',
            self::STATUS_VERIFIKASI_DISETUJUI => 'Disetujui',
            self::STATUS_VERIFIKASI_DITOLAK => 'Ditolak',
            self::STATUS_VERIFIKASI_DIPROSES => 'Diproses',
        ];
    }

    /**
     * @return string
     */
    public function displayMetode()
    {
        return self::optsMetode()[$this->metode];
    }

    /**
     * @return bool
     */
    public function isMetodeOnline()
    {
        return $this->metode === self::METODE_ONLINE;
    }

    public function setMetodeToOnline()
    {
        $this->metode = self::METODE_ONLINE;
    }

    /**
     * @return bool
     */
    public function isMetodeOffline()
    {
        return $this->metode === self::METODE_OFFLINE;
    }

    public function setMetodeToOffline()
    {
        $this->metode = self::METODE_OFFLINE;
    }

    /**
     * @return string
     */
    public function displayKategoriPermintaan()
    {
        return self::optsKategoriPermintaan()[$this->kategori_permintaan];
    }

    /**
     * @return bool
     */
    public function isKategoriPermintaanPerorangan()
    {
        return $this->kategori_permintaan === self::KATEGORI_PERMINTAAN_PERORANGAN;
    }

    public function setKategoriPermintaanToPerorangan()
    {
        $this->kategori_permintaan = self::KATEGORI_PERMINTAAN_PERORANGAN;
    }

    /**
     * @return bool
     */
    public function isKategoriPermintaanBadanHukum()
    {
        return $this->kategori_permintaan === self::KATEGORI_PERMINTAAN_BADAN_HUKUM;
    }

    public function setKategoriPermintaanToBadanHukum()
    {
        $this->kategori_permintaan = self::KATEGORI_PERMINTAAN_BADAN_HUKUM;
    }

    /**
     * @return bool
     */
    public function isKategoriPermintaanOrganisasi()
    {
        return $this->kategori_permintaan === self::KATEGORI_PERMINTAAN_ORGANISASI;
    }

    public function setKategoriPermintaanToOrganisasi()
    {
        $this->kategori_permintaan = self::KATEGORI_PERMINTAAN_ORGANISASI;
    }

    /**
     * @return string
     */
    public function displaySalinanInformasi()
    {
        return self::optsSalinanInformasi()[$this->salinan_informasi];
    }

    /**
     * @return bool
     */
    public function isSalinanInformasiSoftcopy()
    {
        return $this->salinan_informasi === self::SALINAN_INFORMASI_SOFTCOPY;
    }

    public function setSalinanInformasiToSoftcopy()
    {
        $this->salinan_informasi = self::SALINAN_INFORMASI_SOFTCOPY;
    }

    /**
     * @return bool
     */
    public function isSalinanInformasiHardcopy()
    {
        return $this->salinan_informasi === self::SALINAN_INFORMASI_HARDCOPY;
    }

    public function setSalinanInformasiToHardcopy()
    {
        $this->salinan_informasi = self::SALINAN_INFORMASI_HARDCOPY;
    }

    /**
     * @return string
     */
    public function displayStatusVerifikasi()
    {
        return self::optsStatusVerifikasi()[$this->status_verifikasi];
    }

    /**
     * @return bool
     */
    public function isStatusVerifikasiMenunggu()
    {
        return $this->status_verifikasi === self::STATUS_VERIFIKASI_MENUNGGU;
    }

    public function setStatusVerifikasiToMenunggu()
    {
        $this->status_verifikasi = self::STATUS_VERIFIKASI_MENUNGGU;
    }

    /**
     * @return bool
     */
    public function isStatusVerifikasiDisetujui()
    {
        return $this->status_verifikasi === self::STATUS_VERIFIKASI_DISETUJUI;
    }

    public function setStatusVerifikasiToDisetujui()
    {
        $this->status_verifikasi = self::STATUS_VERIFIKASI_DISETUJUI;
    }

    /**
     * @return bool
     */
    public function isStatusVerifikasiDitolak()
    {
        return $this->status_verifikasi === self::STATUS_VERIFIKASI_DITOLAK;
    }

    public function setStatusVerifikasiToDitolak()
    {
        $this->status_verifikasi = self::STATUS_VERIFIKASI_DITOLAK;
    }

    public function getBatasWaktu()
    {
        if (!$this->tanggal_permohonan) {
            return null;
        }

        // Misalnya created_at disimpan dalam format timestamp:
        $createdAt = is_numeric($this->tanggal_permohonan) ? $this->tanggal_permohonan : strtotime($this->tanggal_permohonan);

        // return Yii::$app->formatter->asDate($createdAt + (10 * 24 * 60 * 60), 'php:Y-m-d');
        return Yii::$app->formatter->asDate($createdAt + (10 * 86400), 'php:d F Y'); //indonesia style

    }

   public function getMimeTypeForPreview($field)
    {
        $data = $this->$field;

        // Deteksi berdasarkan byte awal
        if (strncmp($data, '%PDF', 4) === 0) {
            return 'pdf';
        }

        // PNG
        if (substr($data, 0, 8) === "\x89PNG\x0D\x0A\x1A\x0A") {
            return 'image';
        }

        // JPEG (jpg/jpeg)
        if (substr($data, 0, 2) === "\xFF\xD8") {
            return 'image';
        }

        // BMP
        if (substr($data, 0, 2) === "BM") {
            return 'image';
        }

        return 'object'; // fallback jika bukan pdf/gambar
    }



}
