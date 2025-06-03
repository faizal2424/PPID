<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "kategori_informasi".
 *
 * @property int $id
 * @property string $kode
 * @property string $nama
 * @property int|null $parent_id
 * @property int|null $urutan
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property InformasiPublikInstansi[] $informasiPublikInstansis
 */
class KategoriInformasi extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'kategori_informasi';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['urutan'], 'default', 'value' => 0],
            [['kode', 'nama'], 'required'],
            [['parent_id', 'urutan'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['kode'], 'string', 'max' => 10],
            [['nama'], 'string', 'max' => 255],
            [['kode'], 'unique', 'targetAttribute' => ['kode', 'parent_id'], 'message' => 'Kode sudah digunakan di level ini.']

        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'kode' => 'Kode',
            'nama' => 'Nama',
            'parent_id' => 'Parent ID',
            'urutan' => 'Urutan',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[InformasiPublikInstansis]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInformasiPublikInstansis()
    {
        return $this->hasMany(InformasiPublikInstansi::class, ['kategori_id' => 'id']);
    }

    public function getParent()
    {
        return $this->hasOne(KategoriInformasi::class, ['id' => 'parent_id']);
    }

    public function getChildren()
    {
        return $this->hasMany(KategoriInformasi::class, ['parent_id' => 'id']);
    }


}
