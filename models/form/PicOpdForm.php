<?php
namespace app\models\form;

class PicOpdForm extends \yii\base\Model
{
    public $opd_id;
    public $nama_pic;
    public $nomor_wa_pic;
    public $email;

    public function rules()
    {
        return [
            [['opd_id', 'nama_pic', 'nomor_wa_pic', 'email'], 'required'],
            [['opd_id'], 'integer'],
            [['nama_pic', 'email'], 'string', 'max' => 255],
            ['nomor_wa_pic', 'match', 'pattern' => '/^\d+$/', 'message' => 'Nomor WA hanya boleh berisi angka.'],
            ['nomor_wa_pic', 'string', 'min' => 10, 'max' => 15],
            ['email', 'email'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'opd_id' => 'Nama OPD',
            'nama_pic' => 'Nama PIC',
            'nomor_wa_pic' => 'Nomor Whatsapp PIC',
            'email' => 'Email PIC',
        ];
    }
}
