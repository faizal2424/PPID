<?php

namespace app\models;

use Yii;
use yii\helpers\Url;
/**
 * This is the model class for table "jawaban_permohonan".
 *
 * @property int $id
 * @property int $permohonan_id
 * @property string $hasil_jawaban
 * @property string $draft_jawaban
 * @property string|null $pesan_admin
 * @property string|null $lampiran
 * @property int $created_by
 * @property string $created_at
 * @property string|null $updated_at
 *
 * @property User $createdBy
 * @property PermohonanInformasi $permohonan
 */
class JawabanPermohonan extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const HASIL_JAWABAN_DISETUJUI = 'Disetujui';
    const HASIL_JAWABAN_DITOLAK = 'Ditolak';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'jawaban_permohonan';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['pesan_admin', 'lampiran'], 'default', 'value' => null],
            [['permohonan_id', 'hasil_jawaban', 'draft_jawaban', 'created_by'], 'required'],
            [['permohonan_id', 'created_by'], 'integer'],
            [['hasil_jawaban', 'draft_jawaban', 'pesan_admin'], 'string'],
            [['lampiran', 'created_at', 'updated_at'], 'safe'],
            ['hasil_jawaban', 'in', 'range' => array_keys(self::optsHasilJawaban())],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['created_by' => 'id']],
            [['permohonan_id'], 'exist', 'skipOnError' => true, 'targetClass' => PermohonanInformasi::class, 'targetAttribute' => ['permohonan_id' => 'id']],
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
            'hasil_jawaban' => 'Hasil Jawaban',
            'draft_jawaban' => 'Draft Jawaban',
            'pesan_admin' => 'Pesan Admin',
            'lampiran' => 'Lampiran',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getHistories()
    {
        return $this->hasMany(JawabanPermohonanHistory::class, ['jawaban_id' => 'id'])->orderBy(['created_at' => SORT_DESC]);
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            $this->created_by = Yii::$app->user->id;
            return true;
        }
        return false;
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
     * Gets query for [[Permohonan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPermohonan()
    {
        return $this->hasOne(PermohonanInformasi::class, ['id' => 'permohonan_id']);
    }


    /**
     * column hasil_jawaban ENUM value labels
     * @return string[]
     */
    public static function optsHasilJawaban()
    {
        return [
            self::HASIL_JAWABAN_DISETUJUI => 'Disetujui',
            self::HASIL_JAWABAN_DITOLAK => 'Ditolak',
        ];
    }

    /**
     * @return string
     */
    public function displayHasilJawaban()
    {
        return self::optsHasilJawaban()[$this->hasil_jawaban];
    }

    /**
     * @return bool
     */
    public function isHasilJawabanDisetujui()
    {
        return $this->hasil_jawaban === self::HASIL_JAWABAN_DISETUJUI;
    }

    public function setHasilJawabanToDisetujui()
    {
        $this->hasil_jawaban = self::HASIL_JAWABAN_DISETUJUI;
    }

    /**
     * @return bool
     */
    public function isHasilJawabanDitolak()
    {
        return $this->hasil_jawaban === self::HASIL_JAWABAN_DITOLAK;
    }

    public function setHasilJawabanToDitolak()
    {
        $this->hasil_jawaban = self::HASIL_JAWABAN_DITOLAK;
    }

    public function getLampiranUrl()
    {
        $urls = [];
        if ($this->lampiran) {
            $files = json_decode($this->lampiran, true);
            foreach ($files as $file) {
                $urls[] = Url::to("@web/uploads/jawaban/{$file}", true);
            }
        }
        return $urls;
    }

    public function getLampiranPreviewConfig()
    {
        $configs = [];
        if ($this->lampiran) {
            $files = json_decode($this->lampiran, true);
            foreach ($files as $file) {
                $configs[] = [
                    'caption' => $file,
                    'url'     => Url::to(['/permohonan-informasi/delete-lampiran', 'id' => $this->id]),
                    'key' => $file,
                    'type' => 'pdf',
                ];
            }
        }
        return $configs;
    }

    public function getDecodedLampiran(): array
    {
        if (empty($this->lampiran)) {
            return [];
        }

        return is_string($this->lampiran) ? json_decode($this->lampiran, true) : $this->lampiran;
    }


}
