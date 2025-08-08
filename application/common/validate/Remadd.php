<?php

namespace app\common\validate;

use think\Validate;
use app\common\library\Sms;
//店家 授权推广
class Remadd extends Validate
{

    protected $rule = [
        'mobile'      => 'require|regex:^1\d{10}$',//手机号
        'proportion' => 'require|between:0,100',//返佣比例
        'status'      => 'require|in:1,2',//是否授权
    ];

    protected $message = [
        'mobile.require' => '手机号不能为空',
        'mobile.regex'   => '手机号格式错误',
        'proportion.require'   => '返佣比例不能为空',
        'proportion.between'   => '返佣比例需在0-100之间',
        'status.require'   => '授权不能为空',
        'status.in'   => '授权溢出',
    ];



}