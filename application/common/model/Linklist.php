<?php

namespace app\common\model;

use think\Model;

/**
 * 友情链接
 */
class Linklist Extends Model
{

    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;
    public static function getList()
    {
        return self::order('id','desc')->select();
    }

}
