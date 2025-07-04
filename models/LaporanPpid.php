<?php

namespace app\models;

use Yii;
use yii\web\UploadedFile;
/**
 * This is the model class for table "ppid_report".
 *
 * @property int $id
 * @property string $category
 * @property string $title
 * @property string|null $slug
 * @property int $year
 * @property string $file_path
 * @property string|null $cover_image
 * @property int|null $highlight
 * @property string|null $status
 * @property string|null $created_at
 * @property string|null $updated_at
 */
class LaporanPpid extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const CATEGORY_LAPORAN = 'laporan';
    const CATEGORY_SURVEY = 'survey';
    const STATUS_DRAFT = 'draft';
    const STATUS_PUBLISHED = 'published';
    const STATUS_ARCHIVED = 'archived';
    public $pdf_file;
    public $image_file;
    private $_oldPdf;
    private $_oldImage;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ppid_report';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['slug', 'cover_image'], 'default', 'value' => null],
            [['category'], 'default', 'value' => 'laporan'],
            [['highlight'], 'default', 'value' => 0],
            [['status'], 'default', 'value' => 'draft'],
            [['category', 'status'], 'string'],
            [['title', 'year', 'file_path','cover_image'], 'required'],
            [['year', 'highlight'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['title', 'slug', 'file_path', 'cover_image'], 'string', 'max' => 255],
            ['category', 'in', 'range' => array_keys(self::optsCategory())],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
            [['pdf_file'], 'file', 'extensions' => 'pdf', 'maxSize' => 1024 * 1024 * 5, 'skipOnEmpty' => true],
            [['image_file'], 'file', 'extensions' => 'jpg,jpeg,png', 'maxSize' => 1024 * 1024 * 2, 'skipOnEmpty' => true],
        ];
    }

    public function uploadFiles()
    {
        if ($this->pdf_file) {
            // Delete old PDF
            if ($this->_oldPdf && file_exists($this->_oldPdf)) {
                @unlink($this->_oldPdf);
            }

            $pdfName = 'uploads/laporan/pdf/' . uniqid() . '.' . $this->pdf_file->extension;
            $this->pdf_file->saveAs($pdfName);
            $this->file_path = $pdfName;
        } else {
            $this->file_path = $this->_oldPdf; // keep old
        }

        if ($this->image_file) {
            // Delete old image
            if ($this->_oldImage && file_exists($this->_oldImage)) {
                @unlink($this->_oldImage);
            }

            $imgName = 'uploads/laporan/images/' . uniqid() . '.' . $this->image_file->extension;
            $this->image_file->saveAs($imgName);
            $this->cover_image = $imgName;
        } else {
            $this->cover_image = $this->_oldImage; // keep old
        }
    }


    public function afterFind()
    {
        parent::afterFind();
        $this->_oldPdf = $this->file_path;
        $this->_oldImage = $this->cover_image;
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'category' => 'Kategori',
            'pdf_file' => 'PDF ( Modul )',
            'image_file' => 'Cover Image',
            'title' => 'Judul',
            'slug' => 'Slug',
            'year' => 'Year',
            'file_path' => 'File Laporan',
            'cover_image' => 'Cover Laporan',
            'highlight' => 'Highlight',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }


    /**
     * column category ENUM value labels
     * @return string[]
     */
    public static function optsCategory()
    {
        return [
            self::CATEGORY_LAPORAN => 'laporan',
            self::CATEGORY_SURVEY => 'survey',
        ];
    }

    /**
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_DRAFT => 'draft',
            self::STATUS_PUBLISHED => 'published',
            self::STATUS_ARCHIVED => 'archived',
        ];
    }

    /**
     * @return string
     */
    public function displayCategory()
    {
        return self::optsCategory()[$this->category];
    }

    /**
     * @return bool
     */
    public function isCategoryLaporan()
    {
        return $this->category === self::CATEGORY_LAPORAN;
    }

    public function setCategoryToLaporan()
    {
        $this->category = self::CATEGORY_LAPORAN;
    }

    /**
     * @return bool
     */
    public function isCategorySurvey()
    {
        return $this->category === self::CATEGORY_SURVEY;
    }

    public function setCategoryToSurvey()
    {
        $this->category = self::CATEGORY_SURVEY;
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
    public function isStatusDraft()
    {
        return $this->status === self::STATUS_DRAFT;
    }

    public function setStatusToDraft()
    {
        $this->status = self::STATUS_DRAFT;
    }

    /**
     * @return bool
     */
    public function isStatusPublished()
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    public function setStatusToPublished()
    {
        $this->status = self::STATUS_PUBLISHED;
    }

    /**
     * @return bool
     */
    public function isStatusArchived()
    {
        return $this->status === self::STATUS_ARCHIVED;
    }

    public function setStatusToArchived()
    {
        $this->status = self::STATUS_ARCHIVED;
    }

    public function slugify($text)
    {
        // Ganti karakter non huruf/angka menjadi tanda strip
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        $text = strtolower($text);

        return empty($text) ? 'n-a' : $text;
    }

}
