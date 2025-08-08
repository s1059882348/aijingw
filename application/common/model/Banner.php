<?php

namespace app\common\model;

use think\Model;

/**
 * banner
 */
class Banner Extends Model
{

    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;

    public $banner_status=[1=>'显示',2=>'隐藏'];
    public $banner_type=[1=>'pc',2=>'wap',3=>'案例分享',4=>'店面展示',5=>'产品展示',6=>'审核banner',7=>'商城首页'];
    //获取器
    //类型
    public function getBannerTypeAttr($value)
    {
        return $this->banner_type[$value];
    }
    public function getBannerStatusAttr($value)
    {
        return $this->banner_status[$value];
    }

    public static function getList($type=1)
    {
        return self::order('sort','desc')->where('banner_type',$type)->select();
    }
}
