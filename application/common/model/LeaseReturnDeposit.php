<?php
namespace app\common\model;
use think\Model;
/**
 * 租赁押金退回表
 */
class LeaseReturnDeposit Extends Model
{
    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;
    //订单状态
    public static $status1 = [1=>'已退款',0=>'退款中',2=>'退款失败'];

    public static function addLog($lease_order_id,$return_deposit,$order_num,$wx_order){
        $create=self::create([
            'lease_order_id' => $lease_order_id,//租赁订单id
            'return_deposit' => $return_deposit,//退还押金金额
            'order_num'      => $order_num,//退款订单编号
            'wx_order'       => $wx_order,//微信退款订单编号
        ]);
        return $create->id;
    }

    public static function getOrderList($order_arr){
        return self::field('id,lease_order_id')
            ->where('status',0)
            ->where('order_num','in',$order_arr)
            ->select();
    }

}
