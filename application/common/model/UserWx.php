<?php

namespace app\common\model;

use think\Model;

/**
 * 用户微信
 */
class UserWx Extends Model
{

    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = false;

    public static function getOpenid($openid){
        return self::where('openid',$openid)->find();
    }
    //获取openid
    public static function getOpenidS($user_id){
        return self::where('user_id',$user_id)->value('openid');
    }
}
