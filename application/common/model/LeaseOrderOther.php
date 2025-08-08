<?php
namespace app\common\model;
use think\Model;
/**
 * 租赁订单快照表
 */
class LeaseOrderOther Extends Model
{
    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = false;

    /**
     * 租赁商品下单时信息
     *
     * @param $lease_order_id int 租赁订单ID
     * @param $goods_name string 租赁商品名称
     * @param $goods_img string 租赁商品图片
     * @param $price double 租赁商品价格
     * @param $price_all double  官方售价
     * @return array|bool|float|int|mixed|object|\stdClass|null
     * Date: 2021/1/14
     * Time: 15:04
     */
    public static function addLog($lease_order_id,$goods_name,$goods_img,$price,$price_all){
        $create=self::create([
            'lease_order_id' => $lease_order_id,//
            'goods_name'     => $goods_name,//商品名称
            'goods_img'      => $goods_img,//商品缩略图
            'price'          => $price,// 单价/天
            'price_all'      => $price_all,// 官方售价
        ]);
        return $create;
    }
}
