<?php

namespace app\common\validate;

use think\Validate;
use app\common\library\Sms;
//满减活动
class Hd1 extends Validate
{

    protected $rule = [
        'hd1_mj_amonut' => 'require|number|between:0,1000000|mj1',//减多少钱
        'hd1_mj_max'      => 'require|number|between:0,1000000',//满多少钱
        'hd1_status'      => 'require|in:0,1',//启停
        'hd1_time1'      => 'require|dateFormat:Y-m-d H:i:s',//开始时间
        'hd1_time2'      => 'require|dateFormat:Y-m-d H:i:s',//结束时间
    ];

    protected $field = [
        'hd1_mj_amonut'   => '减多少钱',
        'hd1_mj_max'   => '满多少钱',
        'hd1_status'   => '启停',
        'hd1_time1'   => '开始时间',
        'hd1_time2'   => '结束时间',
    ];

    //判断 减的金额是否大于满的金额
    protected function mj1($value,$rule,$data){
        if($value>$data['hd1_mj_max'])return "减多少钱不可大于满多少钱";
        return true;
    }


}