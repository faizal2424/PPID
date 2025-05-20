<?php 

namespace app\rbac;

use Yii;
use yii\rbac\Rule;

class OwnRequestRule extends Rule
{
    public $name = 'isOwnRequest';

    public function execute($user, $item, $params)
    {
        return isset($params['model']) && $params['model']->created_by == $user;
    }
}
