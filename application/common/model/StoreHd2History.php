<?php

namespace app\common\model;

use think\Model;
/**
 * 店铺优惠券规则历史记录
 */
class StoreHd2History Extends Model
{

    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;

}
