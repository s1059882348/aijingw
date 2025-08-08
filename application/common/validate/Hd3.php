<?php

namespace app\common\validate;

use think\Validate;
use app\common\library\Sms;
//礼品活动
class Hd3 extends Validate
{

    protected $rule = [
        'hd3_title'          => 'require|max:30',//活动名称
        'hd3_gift'           => 'require|max:30',//礼品名称
        'hd3_num'            => 'require|number|between:0,1000000',//总数量
        'hd3_amount_satisfy' => 'require|number|between:0,1000000',//消费多少可领
        'hd3_info'           => 'require|max:200',//礼品活动说明
        'hd3_status'         => 'require|in:0,1',//启停
        'hd3_time1'          => 'require|dateFormat:Y-m-d H:i:s',//开始时间
        'hd3_time2'          => 'require|dateFormat:Y-m-d H:i:s',//结束时间
    ];

    protected $field = [
        'hd3_title'          => '活动名称',//活动名称
        'hd3_gift'           => '礼品名称',//礼品名称
        'hd3_num'            => '总数量',//总数量
        'hd3_amount_satisfy' => '消费多少可领',//消费多少可领
        'hd3_info'           => '礼品活动说明',//礼品活动说明
        'hd3_status'         => '启停',//启停
        'hd3_time1'          => '开始时间',//开始时间
        'hd3_time2'          => '结束时间',//结束时间
    ];




}