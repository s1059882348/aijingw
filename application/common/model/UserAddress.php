<?php

namespace app\common\model;

use think\Model;
use traits\model\SoftDelete;
/**
 * 用户地址信息
 */
class UserAddress Extends Model
{

    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;
    use SoftDelete;
    protected $deleteTime = 'delete_time';

    public static function getList($map,$limit=10)
    {
        return self::where($map)->order('defaults','asc')->paginate($limit);
    }

    public static function getdefault($uid)
    {
        return self::where('user_id',$uid)->where('defaults',0)->find();
    }
    //获取用户信息
    public static function getInfo1($id,$uid)
    {
        return self::where('user_id',$uid)->where('id',$id)->find();
    }
}
