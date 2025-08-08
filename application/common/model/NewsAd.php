<?php

namespace app\common\model;

use think\Model;

/**
 * NewsAd
 */
class NewsAd Extends Model
{

    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;

    public $ad_type=[1=>'门店',2=>'租赁'];
    public $ad_type1=[1=>'顶部',2=>'底部'];
    //获取器
    //类型
    public function getAdTypeAttr($value)
    {
        return $this->ad_type[$value];
    }
    public function getAdType1Attr($value)
    {
        return $this->ad_type1[$value];
    }

    public static function getList($type=1)
    {
        return self::order('sort','desc')->select();
    }

    //$type1 1顶部 2底部
    public static function getTypeInfo($type1=1){
        return self::where('ad_type1',$type1)
            ->find();
    }
}
