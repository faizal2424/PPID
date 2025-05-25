<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "kategori_berita".
 *
 * @property int $id
 * @property string $nama
 * @property int|null $parent_id
 * @property string|null $slug
 *
 * @property KategoriBerita $parent
 * @property KategoriBerita[] $children
 */
class KategoriBerita extends ActiveRecord
{
    public static function tableName()
    {
        return 'kategori_berita';
    }

    public function rules()
    {
        return [
            [['nama'], 'required'],
            [['parent_id'], 'integer'],
            [['nama', 'slug'], 'string', 'max' => 100],
            [['slug'], 'unique'],
            [['parent_id'], 'exist', 'skipOnError' => true, 'targetClass' => self::class, 'targetAttribute' => ['parent_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nama' => 'Nama Kategori',
            'parent_id' => 'Induk Kategori',
            'slug' => 'Slug',
        ];
    }

    public function getParent()
    {
        return $this->hasOne(self::class, ['id' => 'parent_id']);
    }

    public function getChildren()
    {
        return $this->hasMany(self::class, ['parent_id' => 'id']);
    }

   public function getFullPath()
    {
        $paths = [$this->nama];
        $parent = $this->parent;

        while ($parent) {
            array_unshift($paths, $parent->nama);
            $parent = $parent->parent;
        }

        return implode(" > ", $paths);
    }

}
