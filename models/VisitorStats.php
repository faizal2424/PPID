<?php

namespace app\models;

use yii\db\ActiveRecord;

class VisitorStats extends ActiveRecord
{
    public static function tableName()
    {
        return 'visitor_stats';
    }

    public function rules()
    {
        return [
            [['ip_address', 'user_agent', 'url', 'referer','type'], 'string'],
            [['visit_time', 'created_at'], 'safe'],
        ];
    }
}
