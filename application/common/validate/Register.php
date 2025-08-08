<?php

namespace app\common\validate;


use think\Db;
use think\Validate;
use app\common\library\Sms;


class Register extends Validate
{

    protected $rule = [
        'password' => 'require|length:6,16',
        'code' => 'require|checkSms',
        'mobile' => 'regex:^1\d{10}$',
    ];

    protected $message = [
        'password.require'  => '密码不能为空',
        'code.require'      => '验证码不能为空',
        'password.length'   => '密码长度为6到16位',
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
        //if($value=='000000')return true;//测试直接返回真
        $mark = Sms::check($data['mobile'], $value,  'register');
        return $mark ? true:'短信验证码错误';
    }



}