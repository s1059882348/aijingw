<?php

namespace app\common\validate;

use think\Validate;


class Recharge extends Validate
{

    protected $rule = [
        'money'        => 'require|number',
        'recharge_img' => 'require|url',
    ];

    protected $message = [
        'money.require'        => '充值金额不能为空',
        'money.number'         => '充值金额格式错误',
        'recharge_img.require' => '凭证不能为空',
        'recharge_img.url'     => '凭证不是正常的URL',
    ];

}