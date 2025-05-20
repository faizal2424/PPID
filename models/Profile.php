<?php

namespace app\models;
use app\models\Opd;

use Da\User\Model\Profile as BaseProfile;

class Profile extends BaseProfile
{
    public function rules()
    {
        return [
            [['nomor_wa_pic'], 'string', 'max' => 20],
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