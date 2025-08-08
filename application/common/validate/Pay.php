<?php

namespace app\common\validate;

use think\Validate;
//微信支付 初始提交验证
class Pay extends Validate
{

    protected $rule = [
        'money' => 'require|checl_amount',//金额
        'pay_type'      => 'require|in:0,1,2,3,4,10,11',//支付类型  0充值1消费付款
    ];

    protected $message = [
        'money.require'   => '金额不能为空',
        'pay_type.require'   => '参数错误',
        'pay_type.in'   => '参数错误1',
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
        if($value<=0)return '金额必须大于0';
        $mark = preg_match('/^([1-9][\d]{0,9}|0)(\.[\d]{1,2})?$/',$value);
        return $mark ? true:'金额格式错误';
    }

}