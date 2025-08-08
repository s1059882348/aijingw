<?php

namespace app\common\validate;


use think\Db;
use think\Validate;
use app\common\library\Sms;


class AddBank extends Validate
{

    protected $rule = [
        'bank_name'  => 'require|max:30',
        'bank_num'   => 'require|max:50',
        'bank_type'  => 'require|between:1,15',
        'bank_other' => 'require|max:100',
    ];

    protected $field = [
        'bank_name'  => '收款人',
        'bank_num'   => '银行卡号',
        'bank_type'  => '银行名称',
        'bank_other' => '支行地址'
    ];

}