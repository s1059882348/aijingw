<?php

namespace app\common\validate;


use think\Validate;


class Consumption extends Validate
{

    protected $rule = [
        'money1'  => 'require|float|between:0,1000000',
        'money2'   => 'require|float|between:0,1000000',
        'money3'  => 'require|float|between:0,1000000',
        'name1'  => 'require|max:15',
        'name2'  => 'require|max:15',
        'name3'  => 'require|max:15',
    ];

    protected $field = [
        'money1'  => '消费档次一',
        'money2'   => '消费档次二',
        'money3'  => '消费档次三',
        'name1'  => '档次一名称',
        'name2'  => '档次二名称',
        'name3'  => '档次三名称',
    ];

}