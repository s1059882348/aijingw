<?php

namespace app\common\validate;

use think\Validate;

class Storewithdrawal extends Validate
{

    protected $rule = [
        'money'    => 'require|number',
    ];

    protected $message = [
        'money.number'         => '提现金额格式错误',
    ];

    protected $field = [
        'money'    => '提现金额'
    ];


}