<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "informasi_publik_file".
 *
 * @property int $id
 * @property int $informasi_publik_id
 * @property string $nama_file
 * @property string|null $tanggal_terbit
 * @property string|null $file_path
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property InformasiPublik $informasiPublik
 */
class InformasiPublikFile extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'informasi_publik_file';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tanggal_terbit', 'file_path'], 'default', 'value' => null],
            [['informasi_publik_id', 'nama_file'], 'required'],
            [['informasi_publik_id'], 'integer'],
            [['tanggal_terbit', 'created_at', 'updated_at'], 'safe'],
            [['nama_file'], 'string', 'max' => 255],
            [['file_path'], 'string', 'max' => 500],
            [['informasi_publik_id'], 'exist', 'skipOnError' => true, 'targetClass' => InformasiPublik::class, 'targetAttribute' => ['informasi_publik_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'informasi_publik_id' => 'Informasi Publik ID',
            'nama_file' => 'Nama File',
            'tanggal_terbit' => 'Tanggal Terbit',
            'file_path' => 'File Path',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[InformasiPublik]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInformasiPublik()
    {
        return $this->hasOne(InformasiPublik::class, ['id' => 'informasi_publik_id']);
    }

}
