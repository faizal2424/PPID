<?php

namespace app\models;

use Yii;
use yii\db\Transaction;

/**
 * This is the model class for table "keberatan_informasi".
 *
 * @property int $id
 * @property int $id_permohonan
 * @property string $alasan
 * @property string $kronologi
 * @property resource $upload_surat_keberatan
 * @property int|null $dikuasakan
 * @property string|null $nama_kuasa
 * @property string|null $alamat_kuasa
 * @property string|null $telepon_kuasa
 * @property resource|null $upload_identitas_kuasa
 * @property resource|null $upload_surat_kuasa
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property PermohonanInformasi $permohonan
 */
class KeberatanInformasi extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'keberatan_informasi';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nama_kuasa', 'alamat_kuasa', 'telepon_kuasa', 'upload_identitas_kuasa', 'upload_surat_kuasa'], 'default', 'value' => null],
            [['dikuasakan'], 'default', 'value' => 0],
            [['id_permohonan', 'alasan', 'kronologi', 'upload_surat_keberatan','kode_keberatan'], 'required'],
            [['id_permohonan', 'dikuasakan','nomor_urut','tahun'], 'integer'],
            [['alasan', 'created_at', 'updated_at'], 'safe'],
            [['kronologi', 'upload_surat_keberatan', 'alamat_kuasa', 'upload_identitas_kuasa', 'upload_surat_kuasa','status','kode_keberatan'], 'string'],
            [['nama_kuasa'], 'string', 'max' => 100],
            [['telepon_kuasa'], 'string', 'max' => 20],
            [['id_permohonan'], 'exist', 'skipOnError' => true, 'targetClass' => PermohonanInformasi::class, 'targetAttribute' => ['id_permohonan' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'id_permohonan' => Yii::t('app', 'Id Permohonan'),
            'alasan' => Yii::t('app', 'Alasan'),
            'kronologi' => Yii::t('app', 'Kronologi'),
            'upload_surat_keberatan' => Yii::t('app', 'Upload Surat Keberatan'),
            'dikuasakan' => Yii::t('app', 'Dikuasakan'),
            'nama_kuasa' => Yii::t('app', 'Nama Kuasa'),
            'alamat_kuasa' => Yii::t('app', 'Alamat Kuasa'),
            'telepon_kuasa' => Yii::t('app', 'Telepon Kuasa'),
            'upload_identitas_kuasa' => Yii::t('app', 'Upload Identitas Kuasa'),
            'upload_surat_kuasa' => Yii::t('app', 'Upload Surat Kuasa'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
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

            $transaction = $db->beginTransaction(Transaction::SERIALIZABLE);
            try {
                $maxUrut = $db->createCommand("
                    SELECT MAX(nomor_urut) FROM keberatan_informasi WHERE tahun = :tahun FOR UPDATE
                ", [':tahun' => $tahun])->queryScalar();

                $this->nomor_urut = ($maxUrut ?? 0) + 1;

                // Generate kode_permohonan: YY-0001
                $tahun2Digit = substr($tahun, -2);
                $noUrutFormatted = str_pad($this->nomor_urut, 4, '0', STR_PAD_LEFT);
                $this->kode_keberatan = "KB-{$tahun2Digit}-{$noUrutFormatted}";

                $transaction->commit();
            } catch (\Throwable $e) {
                $transaction->rollBack();
                throw $e;
            }
        }

        return true;
    }


    /**
     * Gets query for [[Permohonan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPermohonan()
    {
        return $this->hasOne(PermohonanInformasi::class, ['id' => 'id_permohonan']);
    }

}
