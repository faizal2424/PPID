<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "tag".
 *
 * @property int $id
 * @property string $nama
 * @property string $slug
 *
 * @property Berita[] $beritas
 */
class Tag extends ActiveRecord
{
    public static function tableName()
    {
        return 'tag';
    }

    public function rules()
    {
        return [
            [['nama', 'slug'], 'required'],
            [['nama', 'slug'], 'string', 'max' => 100],
            [['slug'], 'unique'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nama' => 'Nama Tag',
            'slug' => 'Slug',
        ];
    }

    public function getBeritas()
    {
        return $this->hasMany(Berita::class, ['id' => 'berita_id'])
            ->viaTable('berita_tag', ['tag_id' => 'id']);
    }
}
