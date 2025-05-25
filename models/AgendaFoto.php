<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "agenda_foto".
 *
 * @property int $id
 * @property int $agenda_id
 * @property string $file_path
 * @property string|null $caption
 * @property int|null $urutan
 * @property string|null $created_at
 *
 * @property AgendaKegiatan $agendaKegiatan
 */
class AgendaFoto extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'agenda_foto';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['caption'], 'default', 'value' => null],
            [['urutan'], 'default', 'value' => 0],
            [['agenda_id', 'file_path'], 'required'],
            [['agenda_id', 'urutan'], 'integer'],
            [['created_at'], 'safe'],
            [['file_path', 'caption'], 'string', 'max' => 255],
            [['agenda_id'], 'exist', 'skipOnError' => true, 'targetClass' => AgendaKegiatan::className(), 'targetAttribute' => ['agenda_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'agenda_id' => 'Agenda ID',
            'file_path' => 'File Path',
            'caption' => 'Caption',
            'urutan' => 'Urutan',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[AgendaKegiatan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAgendaKegiatan()
    {
        return $this->hasOne(AgendaKegiatan::className(), ['id' => 'agenda_id']);
    }

}
