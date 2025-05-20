<?php
namespace app\models\form;

use Da\User\Form\LoginForm;
use yii\captcha\CaptchaValidator;

class LoginFormCustom extends LoginForm
{
    public $captcha;

    public function rules()
    {
        return array_merge(parent::rules(), [
            ['captcha', 'required'],
            ['captcha', 'captcha'],
        ]);
    }
}
