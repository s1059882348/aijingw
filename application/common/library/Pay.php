<?php

namespace app\common\library;

use addons\epay\library\Service as PayService;
use app\common\model\PayReturnLog;

class Pay
{

    /**
     * 订单号
     * 日期:2019/5/8 16:57
     */
    public static function orderid($uid,$type=1){
        if($type==1){
            $order = 'wxpay'.$uid.'-'.time().mt_rand(100,999);
        }elseif ($type==2 || $type==4){
            //租赁订单
            $order = 'lease'.$uid.'-'.time().mt_rand(100,999);
        }elseif ($type==3){
            //退款
            $order = 'refund'.$uid.'-'.time().mt_rand(100,999);
        }else{
            $order = 'wxpay'.$uid.'-'.time().mt_rand(100,999);
        }
        return $order;
    }
    /**
     * 退款
     *
     * @param $out_trade_no string 原付款订单号
     * @param $uid int 退款用户ID
     * @param $type int 类型1租赁押金退款 2审核不通过退款
     * @param $total_fee double 原付款订单金额
     * @param $refund_fee double 退款金额
     * @param string $refund_desc 退款原因
     * Date: 2021/1/13
     * Time: 17:11
     */
    public function refund($out_trade_no,$uid,$total_fee,$refund_fee,$refund_desc='退款',$type=1){
        $params = [
            'out_trade_no'  => $out_trade_no,//商户付款订单号
            'out_refund_no' => $this->orderid($uid, 3),//商户退款单号
            'total_fee'     => $total_fee * 100,//订单金额
            'refund_fee'    => $refund_fee * 100,//退款金额
            'refund_desc'   => $refund_desc,//退款原因
        ];
        $PayLog = new PayReturnLog;
        $PayLog->uid = $uid;
        $PayLog->order_num = $params['out_refund_no'];
        $PayLog->money = $refund_fee;
        $PayLog->types = $type;
        $PayLog->pay_order = $out_trade_no;
        $pay_type='wechat';
        $pay = PayService::createPay($pay_type);
        $refundData = $pay->driver($pay_type)->gateway('miniapp')->refund($params);
        if($refundData['result_code']=='SUCCESS'){
            $PayLog->wx_order = $refundData['refund_id'];
            $PayLog->save();
            return $refundData;
        }else{
            return false;
        }
    }

    //退款中订单查询 $order_num退款订单号
    public static function refundFind($order_num){
        $pay_type='wechat';
        $pay = PayService::createPay($pay_type);
        $refundData = $pay->driver($pay_type)->gateway('miniapp')->refund_find($order_num);
        switch ($refundData['refund_status_0']){
            case 'SUCCESS':
                //退款成功
                $return_status = 1;
                break;
            case 'REFUNDCLOSE':
                //退款关闭
                $return_status = 3;
                break;
            case 'CHANGE':
                //退款异常 退款到银行发现用户的卡作废或者冻结了，导致原路退款银行卡失败，可前往商户平台（pay.weixin.qq.com）-交易中心，手动处理此笔退款
                $return_status = 4;
                break;
            default:
                //PROCESSING—退款处理中
                $return_status = 0;
                break;
        }
        return $return_status;
    }
}
