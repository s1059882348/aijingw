<?php

namespace app\common\validate;

use think\Validate;
use app\common\library\Sms;
use app\common\model\User;

class Withdrawal extends Validate
{

    protected $rule = [
        'money'    => 'require|number',
        'code'     => 'require|code',
    ];

    protected $message = [
        'money.number'         => '提现金额格式错误',
    ];

    protected $field = [
        'money'    => '提现金额',
        'code'     => '短信验证码'
    ];

    /**
     * 验证短信验证码
     * @param $value
     * @return bool|string
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * 日期:2019/5/5 21:17
     */
    protected function code($value,$rule,$data)
    {
        $mark = Sms::check($data['mobile'], $value,  'withdrawal');
        return $mark ? true:'短信验证码错误';
    }

}