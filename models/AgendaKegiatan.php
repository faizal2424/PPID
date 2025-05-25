<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "agenda_kegiatan".
 *
 * @property int $id
 * @property string $judul
 * @property string|null $deskripsi
 * @property string|null $tanggal
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property AgendaFoto[] $agendaFotos
 */
class AgendaKegiatan extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'agenda_kegiatan';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['deskripsi', 'tanggal'], 'default', 'value' => null],
            [['judul'], 'required'],
            [['deskripsi'], 'string'],
            [['tanggal', 'created_at', 'updated_at'], 'safe'],
            [['judul'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'judul' => 'Judul',
            'deskripsi' => 'Deskripsi',
            'tanggal' => 'Tanggal',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[AgendaFotos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFotos()
    {
        return $this->hasMany(AgendaFoto::className(), ['agenda_id' => 'id']);
    }

}
