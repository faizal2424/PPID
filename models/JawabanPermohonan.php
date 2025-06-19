<?php

namespace app\models;

use Yii;
use yii\helpers\Url;
use app\models\JawabanPermohonanHistory;
use app\components\PpidHelper;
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
    const STATUS_DIREVISI = 'Revisi';
    const STATUS_DISETUJUI = 'Disetujui';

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
            [['permohonan_id', 'hasil_jawaban', 'draft_jawaban', 'created_by','opd_id'], 'required'],
            [['permohonan_id', 'created_by','verified_by'], 'integer'],
            [['hasil_jawaban', 'draft_jawaban', 'pesan_admin','catatan','revisi_jawaban'], 'string'],
            [['catatan','revisi_jawaban'], 'required', 'when' => function($model) {
                    return $model->status === 'Revisi';
                }, 'whenClient' => "function (attribute, value) {
                    return $('#jawabanpermohonan-status').val() === 'Revisi';
                }", 'message' => 'Field wajib diisi jika status Revisi.'],
            [['lampiran', 'created_at', 'updated_at'], 'safe'],
            ['hasil_jawaban', 'in', 'range' => array_keys(self::optsHasilJawaban())],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['created_by' => 'id']],
            [['permohonan_id'], 'exist', 'skipOnError' => true, 'targetClass' => PermohonanInformasi::class, 'targetAttribute' => ['permohonan_id' => 'id']],
        ];
    }

    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        if ($this->isNewRecord && !$this->opd_id) {
            if (PpidHelper::isPpidDinas()) {
                // Ambil dari profil user (PPID Dinas)
                $this->opd_id = Yii::$app->user->identity->profile->opd_id ?? null;
            } else {
                // Ambil dari permohonan (ambil OPD pertama dari JSON array)
                $ids = json_decode($this->permohonan->opd_id, true);
                $this->opd_id = is_array($ids) ? reset($ids) : null;
            }
        }

        return true;
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'permohonan_id' => 'Permohonan ID',
            'hasil_jawaban' => 'Hasil Jawaban Permohonan',
            'draft_jawaban' => 'Draft Jawaban',
            'revisi_jawaban' => 'Revisi Jawaban',
            'pesan_admin' => 'Pesan untuk Admin PIC',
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

    // public function beforeSave($insert)
    // {
    //     if (parent::beforeSave($insert)) {
    //         $this->created_by = Yii::$app->user->id;
    //         return true;
    //     }
    //     return false;
    // }


    /**
     * Gets query for [[Permohonan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPermohonan()
    {
        return $this->hasOne(PermohonanInformasi::class, ['id' => 'permohonan_id']);
    }

    public function getOpd()
    {
        return $this->hasOne(Opd::class, ['id' => 'opd_id']);
    }

    public function getCreatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    public function getVerifiedBy()
    {
        return $this->hasOne(User::class, ['id' => 'verified_by']);
    }

    public function getFinalizedBy()
    {
        return $this->hasOne(User::class, ['id' => 'finalized_by']);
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

    public static function optsStatus()
    {
        return [
            self::STATUS_DISETUJUI => 'Disetujui',
            self::STATUS_DIREVISI => 'Revisi',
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

    public function addHistory($history, $revisi, $catatan, $userId)
    {
        $tracer = new JawabanPermohonanHistory();
        $tracer->jawaban_id = $this->id;
        $tracer->history_draft = $history;
        $tracer->revisi_draft = $revisi;
        $tracer->catatan = $catatan;
        $tracer->created_by = $userId;
        return $tracer->save(false);
    }



}
