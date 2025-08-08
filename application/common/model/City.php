<?php

namespace app\common\model;

use think\Model;

/**
 * 城市ID
 */
class City Extends Model
{
    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = false;

    public static function getCityId($name){
        return self::where('city_name',$name)->value('city_id');
    }
}
