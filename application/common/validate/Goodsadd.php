<?php

namespace app\common\validate;

use think\Validate;
//租赁商品添加验证
class Goodsadd extends Validate
{
    protected $rule = [
        'goods_name' => 'require|max:50',//商品名称
        'goods_img'  => 'require',//商品缩略图
        'price'      => 'require|number',//租赁价/天
        'price_load' => 'require|number|price_loads',//挂牌价
        'price_all'  => 'number',//官方售价
        'content'    => 'require',//详情描述
    ];

    protected $field = [
        'goods_name' => '商品名称',//
        'goods_img'  => '商品主图',//
        'price'      => '租赁价',//租赁价/天
        'price_load' => '挂牌价',//挂牌价
        'price_all'  => '官方售价',//官方售价
        'content'    => '详情描述',//
    ];

    //判断 挂牌价不能小于租赁价
    protected function price_loads($value,$rule,$data){
        if($value<$data['price'])return "挂牌价不能小于租赁价";
        return true;
    }


}