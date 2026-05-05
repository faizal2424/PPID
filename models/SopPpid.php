<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "sop_ppid".
 *
 * @property int $id
 * @property string $judul
 * @property string|null $link_file
 * @property int|null $urutan
 * @property string $created_at
 * @property string $updated_at
 */
class SopPpid extends \yii\db\ActiveRecord
{
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::class,
                'value' => new \yii\db\Expression('NOW()'),
            ],
        ];
    }
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'sop_ppid';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['link_file'], 'default', 'value' => null],
            [['urutan'], 'default', 'value' => 0],
            [['judul'], 'required'],
            [['link_file'], 'string'],
            [['urutan'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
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
            'link_file' => 'Link File',
            'urutan' => 'Urutan',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

}
