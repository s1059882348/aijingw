<?php

namespace app\common\validate;


use think\Db;
use think\Validate;
use app\common\library\Sms;


class Login extends Validate
{

    protected $rule = [
        'account'   => 'require|regex:^1\d{10}$',
        'password'  => 'require|length:6,16',
    ];

    protected $message = [
        'account.require'  => '手机号不能为空',
        'account.regex'   => '手机号格式错误',
        'password.require' => '密码不能为空',
        'password.length'  => '密码长度为6到16位',
    ];





}