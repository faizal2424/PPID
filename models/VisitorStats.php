<?php

namespace app\models;

use yii\db\ActiveRecord;

class VisitorStats extends ActiveRecord
{
    public static function tableName()
    {
        return 'visitor_stats';
    }
}
