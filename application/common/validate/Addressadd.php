<?php

namespace app\common\validate;

use think\Validate;
use app\common\model\City;

class Addressadd extends Validate
{

    protected $rule = [
        'name'     => 'require|max:20',
        'tel'      => 'require|regex:^1\d{10}$',
        'city_id'  => 'require|iscity',
        'other'    => 'require|max:100',
        'defaults' => 'require|in:0,1',
    ];

    protected $field = [
        'name'     => '收货人姓名',
        'tel'      => '收货人手机号',
        'city_id'  => '城市ID',
        'other'    => '详细地址',
        'defaults' => '默认',
    ];
    protected $message  =   [
        'defaults.in' => '参数错误1',
    ];

    /**
     * 验证城市
     */
    protected function iscity($value,$rule,$data)
    {
        $res = City::find($value);
        return !empty($res) ? true:'参数错误2';
    }

}