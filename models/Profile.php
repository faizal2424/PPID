<?php

namespace app\models;
use app\models\Opd;

use Da\User\Model\Profile as BaseProfile;

class Profile extends BaseProfile
{
    public function rules()
    {
        return [
            [['nomor_wa_pic'], 'match', 'pattern' => '/^08\d{8,11}$/', 'message' => 'Nomor WA harus diawali 08 dan terdiri dari maksimal 13 digit'],
            [['nomor_wa_pic'], 'string', 'max' => 13],
            [['is_verified', 'verified_by'], 'integer'],
            ['is_verified', 'in', 'range' => [0, 1]],
            ['verified_at', 'safe'], // safe artinya bisa diisi secara mass-assignment dan valid sebagai datetime
        ];
    }
 
    public function getLocalTimeZone(?\DateTime $dateTime = null)
    {
        return parent::getLocalTimeZone($dateTime);
    }

    public function getOpd()
    {
        return $this->hasOne(Opd::class, ['id' => 'opd_id']);
    }

}