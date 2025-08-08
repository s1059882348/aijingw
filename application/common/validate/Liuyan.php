<?php

namespace app\common\validate;

use think\Validate;

//团长申请 规则验证
class Liuyan extends Validate
{

    protected $rule = [
        'name' => 'max:15',//称呼
        'tel'      => 'require|regex:^1\d{10}$',//手机号
        'content'      => 'max:200',//内容
    ];

    protected $message = [
        'tel.require' => '手机号不能为空',
        'tel.regex'   => '手机号格式错误',
    ];

    protected $field = [
        'name' => '称呼',
        'tel'          => '手机号',
        'content'          => '内容',
    ];

}