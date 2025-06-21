<?php
namespace app\models\form;

class PicOpdForm extends \app\models\Profile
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
            [['nomor_wa_pic'], 'match', 'pattern' => '/^08\d{8,11}$/', 'message' => 'Nomor WA harus diawali 08 dan terdiri dari maksimal 13 digit'],
            ['nomor_wa_pic', 'string', 'min' => 10, 'max' => 13],
            ['nomor_wa_pic', 'unique', 'targetClass' => \app\models\Profile::class, 'message' => 'Nomor WA sudah digunakan.'],
            ['email', 'email'],
            ['opd_id', 'validateOpdAvailability'],
        ];
    }

    public function validateOpdAvailability($attribute, $params)
    {
        if (\app\helpers\OpdHelper::isOpdAlreadyUsed($this->$attribute)) {
            $this->addError($attribute, 'OPD ini sudah memiliki PIC aktif.');
        }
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
