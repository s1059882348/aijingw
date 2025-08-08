<?php

namespace app\common\validate;

use think\Validate;
use app\common\library\Sms;
//商家变更手机号
class Safe extends Validate
{

    protected $rule = [
        'code' => 'require|checkSms',//当前验证码
        'new_code'      => 'require|checkSms1',//新验证码
    ];

    protected $message = [
        'code.require'   => '验证码不能为空',
        'new_code.require'   => '新验证码不能为空',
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
    protected function checkSms($value,$rule,$data)
    {
        $mark = Sms::check($data['tel1'], $value,  'safe1');
        return $mark ? true:'当前短信验证码错误';
    }

    /**
     * 验证短信验证码
     * @param $value
     * @return bool|string
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * 日期:2019/5/5 21:17
     */
    protected function checkSms1($value,$rule,$data)
    {
        $mark = Sms::check($data['new_tel'], $value,  'safe2');
        return $mark ? true:'新短信验证码错误';
    }
}