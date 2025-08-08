<?php

namespace app\common\model;

use think\Model;
use traits\model\SoftDelete;
/**
 * 推广规则
 */
class StoreRm Extends Model
{

    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;
    use SoftDelete;
    protected $deleteTime = 'delete_time';
    // 追加属性
    protected $append = [
    ];

    public $level_arr = [1=>'普通',2=>'黄金',3=>'铂金',4=>'钻石'];

    public function getDiscountRmAttr($value){
        return unserialize($value);
    }
    public function getRechargeRmAttr($value){
        return unserialize($value);
    }
    public function getRecommendRmAttr($value){
        return unserialize($value);
    }
    public function getRebateRmAttr($value){
        return unserialize($value);
    }
    public function setDiscountRmAttr($value,$data)
    {
        return serialize($value);
    }
    public function setRechargeRmAttr($value){
        return serialize($value);
    }
    public function setRecommendRmAttr($value){
        return serialize($value);
    }
    public function setRebateRmAttr($value){
        return serialize($value);
    }
    //初始化
    public static function setAdd($md_id){
        //折扣
        $discount_rm = [
            1=>1,
            2=>0.9,
            3=>0.8,
            4=>0.7,
        ];
        //充值规则
        $recharge_rm = [
            2=>299,
            3=>899,
            4=>1999,
        ];
        //推广规则
        $recommend_rm = [
            2=>5,
            3=>10,
            4=>20,
        ];
        //返佣规则
        $rebate_rm = [
            1=>0.01,
            2=>0.05,
            3=>0.10,
            4=>0.20,
        ];
        $data=[
            'md_id'  =>$md_id,
            'discount_rm'  =>$discount_rm,
            'recharge_rm'  =>$recharge_rm,
            'recommend_rm'  =>$recommend_rm,
            'rebate_rm'  =>$rebate_rm,
        ];
        return self::create($data);
    }

    public static function getInfo($md_id){
        return self::where('md_id',$md_id)->find();
    }
}
