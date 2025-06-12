<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "aplikasi_opd".
 *
 * @property int $id
 * @property string|null $opd
 * @property string $nama_aplikasi
 * @property string|null $versi_aplikasi
 * @property string|null $fungsi
 * @property string|null $sub_domain
 * @property string $status A = Aktif, N = Non Aktif
 * @property string $created_at
 * @property string $updated_at
 */
class AplikasiOpd extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const STATUS_A = 'A';
    const STATUS_N = 'N';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'aplikasi_opd';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['opd', 'versi_aplikasi', 'fungsi', 'sub_domain'], 'default', 'value' => null],
            [['nama_aplikasi', 'status'], 'required'],
            [['fungsi', 'status'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['opd', 'nama_aplikasi', 'sub_domain'], 'string', 'max' => 255],
            [['versi_aplikasi'], 'string', 'max' => 50],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'opd' => 'Opd',
            'nama_aplikasi' => 'Nama Aplikasi',
            'versi_aplikasi' => 'Versi Aplikasi',
            'fungsi' => 'Fungsi',
            'sub_domain' => 'Sub Domain',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }


    /**
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_A => 'A',
            self::STATUS_N => 'N',
        ];
    }

    /**
     * @return string
     */
    public function displayStatus()
    {
        return self::optsStatus()[$this->status];
    }

    /**
     * @return bool
     */
    public function isStatusA()
    {
        return $this->status === self::STATUS_A;
    }

    public function setStatusToA()
    {
        $this->status = self::STATUS_A;
    }

    /**
     * @return bool
     */
    public function isStatusN()
    {
        return $this->status === self::STATUS_N;
    }

    public function setStatusToN()
    {
        $this->status = self::STATUS_N;
    }
}
