<?php

namespace app\common\validate;


use think\Validate;


class Spwd extends Validate
{

    protected $rule = [
        'new_pwd' => 'require|length:6,16|confirm:new_pwd1',
    ];

    protected $message = [
        'new_pwd.require'  => '新密码不能为空',
        'new_pwd.length'   => '新密码长度为6到16位',
        'new_pwd.confirm'   => '新密码和确认密码不一致',
    ];

}