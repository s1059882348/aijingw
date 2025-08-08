<?php

namespace app\common\model;

use think\Model;

/**
 * 授权推广,未使用2020-09-27
 */
class StoreRe Extends Model
{

    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;
    // 追加属性
    protected $append = [
    ];

    public $status1=[1=>'授权中',2=>'已取消'];

    protected function getStatusAttr($value)
    {
        return $this->status1[$value];
    }
    protected function getCreateTimeAttr($value)
    {
        return date('Y-m-d H:i',$value);
    }

    public function guser()
    {
        return $this->hasOne('User','id','user_id')->field('id,mobile');
    }

    //店面-授权记录
    public static function getStoreList($md_id,$limit=10)
    {
        return self::
        alias('sr')
            ->where('sr.md_id',$md_id)
            ->field('u.mobile,sr.id,sr.status,sr.proportion,sr.create_time')
            ->join('user u','u.id=sr.user_id')
            ->order('sr.create_time','desc')
            ->paginate($limit);
    }

    //店面-用户授权 返佣额度
    public static function getIsRe($md_id,$user_id)
    {
        return self::where('md_id',$md_id)
            ->where('user_id',$user_id)
            ->where('status',1)
            ->find();
    }
}
