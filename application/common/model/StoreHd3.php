<?php

namespace app\common\model;

use think\Model;
use traits\model\SoftDelete;
/**
 * 店铺礼品活动规则
 */
class StoreHd3 Extends Model
{

    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;
    use SoftDelete;
    protected $deleteTime = 'delete_time';


    public static function getInfo($md_id){
        return self::where('md_id',$md_id)->order('id','desc')->find();
    }
    //小程序 门店详情使用
    public static function getInfo1($md_id,$time){
        return self::where('md_id',$md_id)
            ->where('time1','elt',$time)
            ->where('time2','egt',$time)
            ->where('status',0)
            ->order('id','desc')
            ->find();
    }
}
