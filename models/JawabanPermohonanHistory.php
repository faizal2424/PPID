<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "jawaban_permohonan_history".
 *
 * @property int $id
 * @property int $jawaban_id
 * @property string|null $catatan
 * @property string $created_at
 * @property int|null $created_by
 *
 * @property JawabanPermohonan $jawaban
 */
class JawabanPermohonanHistory extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'jawaban_permohonan_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['catatan', 'created_by'], 'default', 'value' => null],
            [['jawaban_id'], 'default', 'value' => 0],
            [['jawaban_id', 'created_by'], 'integer'],
            [['catatan'], 'string'],
            [['created_at'], 'safe'],
            [['jawaban_id'], 'exist', 'skipOnError' => true, 'targetClass' => JawabanPermohonan::class, 'targetAttribute' => ['jawaban_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'jawaban_id' => 'Jawaban ID',
            'catatan' => 'Catatan',
            'created_at' => 'Created At',
            'created_by' => 'Created By',
        ];
    }

    /**
     * Gets query for [[Jawaban]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getJawaban()
    {
        return $this->hasOne(JawabanPermohonan::class, ['id' => 'jawaban_id']);
    }
    public function getCreator()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }
}
