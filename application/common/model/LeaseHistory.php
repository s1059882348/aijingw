<?php

namespace app\common\model;

use think\Model;
/**
 * 租赁商品基本信息历史记录
 */
class LeaseHistory Extends Model
{

    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;
}
