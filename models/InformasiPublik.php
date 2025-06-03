<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "informasi_publik".
 *
 * @property int $id
 * @property int|null $parent_id
 * @property string $kategori_enum
 * @property string $judul
 * @property string|null $deskripsi
 * @property int|null $urutan
 * @property int|null $is_aktif
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property InformasiPublik $informasiPublik
 * @property InformasiPublikDetail[] $informasiPublikDetails
 * @property InformasiPublikFile[] $informasiPublikFiles
 * @property InformasiPublik[] $informasiPubliks
 */
class InformasiPublik extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const KATEGORI_ENUM_BERKALA = 'Berkala';
    const KATEGORI_ENUM_SERTA_MERTA = 'Serta Merta';
    const KATEGORI_ENUM_SETIAP_SAAT = 'Setiap Saat';
    const KATEGORI_ENUM_DIKECUALIKAN = 'Dikecualikan';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'informasi_publik';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['parent_id', 'deskripsi'], 'default', 'value' => null],
            [['urutan'], 'default', 'value' => 0],
            [['is_aktif'], 'default', 'value' => 1],
            [['parent_id', 'urutan', 'is_aktif'], 'integer'],
            [['kategori_enum', 'judul'], 'required'],
            [['kategori_enum', 'deskripsi'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['judul'], 'string', 'max' => 255],
            ['kategori_enum', 'in', 'range' => array_keys(self::optsKategoriEnum())],
            [['parent_id'], 'exist', 'skipOnError' => true, 'targetClass' => InformasiPublik::class, 'targetAttribute' => ['parent_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'parent_id' => 'Parent ID',
            'kategori_enum' => 'Kategori',
            'judul' => 'Judul',
            'deskripsi' => 'Deskripsi',
            'urutan' => 'Urutan',
            'is_aktif' => 'Is Aktif',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }


    /**
     * Gets query for [[InformasiPublikDetails]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDetail()
    {
        return $this->hasMany(InformasiPublikDetail::class, ['informasi_publik_id' => 'id']);
    }

    public function getInformasiDetail()
    {
        return $this->hasOne(InformasiPublikDetail::class, ['informasi_publik_id' => 'id']);
    }

    /**
     * Gets query for [[InformasiPublikFiles]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFiles()
    {
        return $this->hasMany(InformasiPublikFile::class, ['informasi_publik_id' => 'id']);
    }


    public function getParent()
    {
        return $this->hasOne(self::class, ['id' => 'parent_id']);
    }

    public function getChildren()
    {
        return $this->hasMany(self::class, ['parent_id' => 'id']);
    }

    /**
     * column kategori_enum ENUM value labels
     * @return string[]
     */
    public static function optsKategoriEnum()
    {
        return [
            self::KATEGORI_ENUM_BERKALA => 'Berkala',
            self::KATEGORI_ENUM_SERTA_MERTA => 'Serta Merta',
            self::KATEGORI_ENUM_SETIAP_SAAT => 'Setiap Saat',
            self::KATEGORI_ENUM_DIKECUALIKAN => 'Dikecualikan',
        ];
    }

    /**
     * @return string
     */
    public function displayKategoriEnum()
    {
        return self::optsKategoriEnum()[$this->kategori_enum];
    }

    /**
     * @return bool
     */
    public function isKategoriEnumBerkala()
    {
        return $this->kategori_enum === self::KATEGORI_ENUM_BERKALA;
    }

    public function setKategoriEnumToBerkala()
    {
        $this->kategori_enum = self::KATEGORI_ENUM_BERKALA;
    }

    /**
     * @return bool
     */
    public function isKategoriEnumSertaMerta()
    {
        return $this->kategori_enum === self::KATEGORI_ENUM_SERTA_MERTA;
    }

    public function setKategoriEnumToSertaMerta()
    {
        $this->kategori_enum = self::KATEGORI_ENUM_SERTA_MERTA;
    }

    /**
     * @return bool
     */
    public function isKategoriEnumSetiapSaat()
    {
        return $this->kategori_enum === self::KATEGORI_ENUM_SETIAP_SAAT;
    }

    public function setKategoriEnumToSetiapSaat()
    {
        $this->kategori_enum = self::KATEGORI_ENUM_SETIAP_SAAT;
    }

    /**
     * @return bool
     */
    public function isKategoriEnumDikecualikan()
    {
        return $this->kategori_enum === self::KATEGORI_ENUM_DIKECUALIKAN;
    }

    public function setKategoriEnumToDikecualikan()
    {
        $this->kategori_enum = self::KATEGORI_ENUM_DIKECUALIKAN;
    }

    /**
     * Menghasilkan daftar dropdown hirarkis untuk parent_id
     * @param int|null $excludeId ID yang ingin dikecualikan (biasanya dirinya sendiri saat update)
     * @return array
     */
    public static function getDropdownList($excludeId = null)
    {
        $items = self::find()
            ->orderBy(['parent_id' => SORT_ASC, 'id' => SORT_ASC])
            ->all();

        $list = [];

        $buildTree = function ($parentId = null, $prefix = '') use (&$buildTree, $items, &$list, $excludeId) {
            foreach ($items as $item) {
                if ($item->parent_id == $parentId && $item->id != $excludeId) {
                    $list[$item->id] = $prefix . $item->judul;
                    $buildTree($item->id, $prefix . '-- ');
                }
            }
        };

        $buildTree();
        return $list;
    }


}
