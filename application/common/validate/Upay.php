<?php

namespace app\common\validate;

use think\Validate;
use app\common\library\Sms;
//店家 收款
class Upay extends Validate
{

    protected $rule = [
        'amount' => 'require|checl_amount',//金额
        'code'      => 'require|length:4',//验证码
    ];

    protected $message = [
        'amount.require'   => '金额不能为空',
        'code.require'   => '付款码不能为空',
        'code.length'   => '付款码必须为4位',
    ];


    /**
     * 金额
     * @param $value
     * @return bool|string
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * 日期:2019/5/5 21:17
     */
    protected function checl_amount($value,$rule,$data)
    {
        if($value<0)return '消费金额不能小于0';
        $mark = preg_match('/^([1-9][\d]{0,9}|0)(\.[\d]{1,2})?$/',$value);
        return $mark ? true:'消费金额格式错误';
    }

}