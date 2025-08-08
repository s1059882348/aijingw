<?php

namespace app\common\validate;

use think\Validate;
use app\common\library\Sms;
//优惠券
class Hd2 extends Validate
{

    protected $rule = [
        'hd2_title'      => 'require|max:30',//优惠券名称
        'hd2_num'      => 'require|number|between:0,1000000',//优惠券总数
        'hd2_amount_less' => 'require|number|between:0,1000000|mj1',//减多少钱
        'hd2_amount_satisfy'      => 'require|number|between:0,1000000',//满多少钱
        'hd2_info'      => 'require|max:200',//优惠券说明
        'hd2_status'      => 'require|in:0,1',//启停
        'hd2_time1'      => 'require|dateFormat:Y-m-d H:i:s',//开始时间
        'hd2_time2'      => 'require|dateFormat:Y-m-d H:i:s',//结束时间
    ];

    protected $field = [
        'hd2_title'      => '优惠券名称',//优惠券名称
        'hd2_num'      => '总数量',//优惠券总数
        'hd2_amount_less' => '减多少钱',//减多少钱
        'hd2_amount_satisfy'      => '满多少钱',//满多少钱
        'hd2_info'      => '优惠券说明',//优惠券说明
        'hd2_status'      => '启停',//启停
        'hd2_time1'      => '开始时间',//开始时间
        'hd2_time2'      => '结束时间',//结束时间
    ];

    //判断 减的金额是否大于满的金额
    protected function mj1($value,$rule,$data){
        if($value>$data['hd2_amount_satisfy'])return "减多少钱不可大于满多少钱";
        return true;
    }


}