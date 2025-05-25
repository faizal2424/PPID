<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "hero_slider".
 *
 * @property int $id
 * @property string $judul
 * @property string $image_path
 * @property string $status
 * @property int $sort_order
 * @property string $created_at
 * @property string $updated_at
 */
class HeroSlider extends \yii\db\ActiveRecord
{
public $imageFile;
    /**
     * ENUM field values
     */
    const STATUS_AKTIF = 'aktif';
    const STATUS_ARSIP = 'arsip';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'hero_slider';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['status'], 'default', 'value' => 'aktif'],
            [['sort_order'], 'default', 'value' => 0],
            [['judul', 'image_path'], 'required'],
            [['status'], 'string'],
            [['imageFile'], 'file', 
                'extensions' => 'jpg, jpeg, png',
                'maxSize' => 2 * 1024 * 1024, // 2MB
                'checkExtensionByMimeType' => true,
                'skipOnEmpty' => $this->isNewRecord ? false : true
            ],
            // ['imageFile', 'validateImageDimensions'], // custom validator
            [['sort_order'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['judul'], 'string', 'max' => 150],
            [['image_path'], 'string', 'max' => 255],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
        ];
    }
    public function validateImageDimensions($attribute, $params)
    {
        if ($this->$attribute && !$this->hasErrors()) {
            $imageInfo = getimagesize($this->$attribute->tempName);
            if ($imageInfo === false) {
                $this->addError($attribute, 'File bukan gambar yang valid.');
                return;
            }

            $width = $imageInfo[0];
            $height = $imageInfo[1];

            if ($width !== 1904 || $height !== 405) {
                $this->addError($attribute, 'Ukuran gambar harus tepat 1904x405 piksel.');
            }
        }
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'judul' => 'Judul',
            'image_path' => 'Image Path',
            'status' => 'Status',
            'sort_order' => 'Sort Order',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }


    /**
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_AKTIF => 'aktif',
            self::STATUS_ARSIP => 'arsip',
        ];
    }

    /**
     * @return string
     */
    public function displayStatus()
    {
        return self::optsStatus()[$this->status];
    }

    /**
     * @return bool
     */
    public function isStatusAktif()
    {
        return $this->status === self::STATUS_AKTIF;
    }

    public function setStatusToAktif()
    {
        $this->status = self::STATUS_AKTIF;
    }

    /**
     * @return bool
     */
    public function isStatusArsip()
    {
        return $this->status === self::STATUS_ARSIP;
    }

    public function setStatusToArsip()
    {
        $this->status = self::STATUS_ARSIP;
    }
}
