<?php 

namespace app\rbac;

use yii\rbac\Rule;

class OwnPermohonanRule extends Rule
{
    public $name = 'isOwnPermohonan';

    public function execute($user, $item, $params)
    {
        // Pastikan 'model' dikirim ke RBAC check
        return isset($params['model']) && $params['model']->created_by == $user;
    }
}