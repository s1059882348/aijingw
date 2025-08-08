<?php

namespace app\common\validate;

use think\Validate;
use app\common\library\Sms;
//推广规则设置
class RmEdit extends Validate
{

    protected $rule = [
        'discount_rm' => 'require|checl_discount_rm',//折扣规则
        'recharge_rm'      => 'require|checl_recharge_rm',//充值规则
        'recommend_rm'      => 'require|checl_recommend_rm',//推广规则
        'rebate_rm'      => 'require|checl_rebate_rm',//返佣规则
    ];

    protected $message = [
        'proportion.require'   => '折扣规则不能为空',
        'discount_rm.require'   => '充值规则不能为空',
        'recommend_rm.require'   => '推广规则不能为空',
        'rebate_rm.require'   => '返佣规则不能为空',
    ];


    //判断有没有超出规则的
    private function eq_arr($arr){
        return !(array_keys($arr)===[2,3,4]);
    }
    //判断有没有超出规则的
    private function eq_arr1($arr){
        return !(array_keys($arr)===[1,2,3,4]);
    }

    /**
     * 折扣规则
     */
    protected function checl_discount_rm($value,$rule,$data)
    {
        if($this->eq_arr1($value))return '折扣规则参数错误1';
        $v1 = 1;
        foreach ($value as $k=>$v){
            if(empty($v))return '折扣规则不能设置为空';
            if(!filter_var($v,FILTER_VALIDATE_FLOAT))return '折扣规则只能填写数字';
            if($v>1 || $v<0){
                return '折扣规则不能大于10折或小于0折';
            }
            if($v>$v1){
                return '折扣规则只能是递减折扣';
            }
            $v1 = $v;
        }
        return true;
    }
    /**
     * 充值规则
     */
    protected function checl_recharge_rm($value,$rule,$data)
    {
        if($this->eq_arr($value))return '充值规则参数错误1';
        $v1 = 0;
        foreach ($value as $k=>$v){
            if(empty($v))return '充值规则不能设置为空';
            if(!filter_var($v,FILTER_VALIDATE_FLOAT))return '充值规则只能填写数字';
            if($v>1000000 || $v<0){
                return '充值金额不能大于100万元或小于0元';
            }
            if($v<$v1){
                return '充值金额只能是递增填写';
            }
            $v1 = $v;
        }
        return true;
    }

    /**
     * 推广规则
     */
    protected function checl_recommend_rm($value,$rule,$data)
    {
        if($this->eq_arr($value))return '推广规则参数错误1';
        $v1 = 0;
        foreach ($value as $k=>$v){
            if(empty($v))return '推广规则不能设置为空';
            if(!filter_var($v,FILTER_VALIDATE_FLOAT))return '推广规则只能填写数字';
            if($v>10000 || $v<0){
                return '推广人数不能大于1万人或小于0人';
            }
            if($v<$v1){
                return '推广人数只能是递增填写';
            }
            $v1 = $v;
        }
        return true;
    }
    /**
     * 返佣规则
     */
    protected function checl_rebate_rm($value,$rule,$data)
    {
        if($this->eq_arr1($value))return '返佣规则参数错误1';
        $v1 = 0;
        foreach ($value as $k=>$v){
            if(empty($v))return '返佣规则不能设置为空';
            if(!filter_var($v,FILTER_VALIDATE_FLOAT))return '返佣规则只能填写数字';
            if($v>1 || $v<0){
                return '返佣比例不能大于100%或小于0%';
            }
            if($v<$v1){
                return '返佣比例只能是递增填写';
            }
            $v1 = $v;
        }
        return true;
    }


}