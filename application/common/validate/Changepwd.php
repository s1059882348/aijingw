<?php

namespace app\common\validate;

use think\Validate;


class Changepwd extends Validate
{

    protected $rule = [
        'oldpassword'   => 'require|length:6,16',
        'newpassword'   => 'require|length:6,16',
        'renewpassword' => 'require|length:6,16|confirm:newpassword',
    ];

    protected $field = [
        'oldpassword'   => '旧密码',
        'newpassword'   => '新密码',
        'renewpassword' => '确认新密码'
    ];

}