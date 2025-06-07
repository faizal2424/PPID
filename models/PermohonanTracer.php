<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "permohonan_tracer".
 *
 * @property int $id
 * @property int $permohonan_id
 * @property string $status
 * @property string|null $catatan
 * @property int $change_by
 * @property string $change_at
 *
 * @property User $changeBy
 * @property PermohonanInformasi $permohonan
 */
class PermohonanTracer extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const STATUS_MENUNGGU = 'Menunggu';
    const STATUS_DIPROSES = 'Diproses';
    const STATUS_DITOLAK = 'Ditolak';
    const STATUS_DISETUJUI = 'Disetujui';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'permohonan_tracer';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['catatan'], 'default', 'value' => null],
            [['permohonan_id', 'status', 'change_by'], 'required'],
            [['permohonan_id', 'change_by'], 'integer'],
            [['status', 'catatan'], 'string'],
            [['change_at'], 'safe'],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
            [['permohonan_id'], 'exist', 'skipOnError' => true, 'targetClass' => PermohonanInformasi::class, 'targetAttribute' => ['permohonan_id' => 'id']],
            [['change_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['change_by' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'permohonan_id' => 'Permohonan ID',
            'status' => 'Status',
            'catatan' => 'Catatan',
            'change_by' => 'Change By',
            'change_at' => 'Change At',
        ];
    }

    /**
     * Gets query for [[ChangeBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChangeBy()
    {
        return $this->hasOne(User::class, ['id' => 'change_by']);
    }

    /**
     * Gets query for [[Permohonan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPermohonan()
    {
        return $this->hasOne(PermohonanInformasi::class, ['id' => 'permohonan_id']);
    }


    /**
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_MENUNGGU => 'Menunggu',
            self::STATUS_DIPROSES => 'Diproses',
            self::STATUS_DITOLAK => 'Ditolak',
            self::STATUS_DISETUJUI => 'Disetujui',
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
    public function isStatusMenunggu()
    {
        return $this->status === self::STATUS_MENUNGGU;
    }

    public function setStatusToMenunggu()
    {
        $this->status = self::STATUS_MENUNGGU;
    }

    /**
     * @return bool
     */
    public function isStatusDiproses()
    {
        return $this->status === self::STATUS_DIPROSES;
    }

    public function setStatusToDiproses()
    {
        $this->status = self::STATUS_DIPROSES;
    }

    /**
     * @return bool
     */
    public function isStatusDitolak()
    {
        return $this->status === self::STATUS_DITOLAK;
    }

    public function setStatusToDitolak()
    {
        $this->status = self::STATUS_DITOLAK;
    }

    /**
     * @return bool
     */
    public function isStatusDisetujui()
    {
        return $this->status === self::STATUS_DISETUJUI;
    }

    public function setStatusToDisetujui()
    {
        $this->status = self::STATUS_DISETUJUI;
    }
}
