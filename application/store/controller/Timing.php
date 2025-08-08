<?php

namespace app\store\controller;

use app\common\controller\Store;
use app\common\model\LeaseOrder;
use app\common\model\LeaseReturnDeposit;
use app\common\model\PayReturnLog;
use app\common\library\Pay;
use think\Db;
/**
 * 定时任务
 *
 * @copyright
 * @author suyi
 * @since 2021/1/11
 */
class Timing extends Store
{

    protected $noNeedLogin = '*';
    protected $noNeedRight = '*';
    protected $layout = '';

    public function _initialize()
    {
        parent::_initialize();
    }
    //退款中订单查询
    public function query_refund(){
        $PayReturnLog = new PayReturnLog;
        $list = $PayReturnLog::getList0();
        if(empty($list)){
            echo '无退款中订单';
        }
        $updateList1 = [];//批量更新退款订单号
        $refund_order_arr = [];//需要更新其它表退款成功的退款订单号
        $refund_order_arr1 = [];//需要更新其它表退款失败的退款订单号
        foreach ($list as $key=>$value){
            dump($value['types']);
            $refundStatus = Pay::refundFind($value['order_num']);
            //订单状态还是退款中
            if($refundStatus==0)continue;
            $updateList1[]=[
                'id'    =>  $value['id'],
                'status'    =>  $refundStatus,
            ];
            //审核不通过退款 不需要操作其它表了
            if($value['types']==2)continue;
            if($refundStatus==1){
                $refund_order_arr[]=$value['order_num'];
            }
            if($refundStatus!=1){
                $refund_order_arr1[]=$value['order_num'];
            }
        }
        //更新订单号
        $PayReturnLog->isUpdate()->saveAll($updateList1);
        $LeaseReturnDeposit =new LeaseReturnDeposit;
        $LeaseOrder =new LeaseOrder;
        $time = time();
        //更新退款成功的订单
        if(!empty($refund_order_arr)){
            $up_arr1 = [];
            $up_arr2 = [];
            $LeaseReturnDepositList = $LeaseReturnDeposit::getOrderList($refund_order_arr);
            foreach ($LeaseReturnDepositList as $key1=>$value1){
                $up_arr1[]=[
                    'id'=> $value1['id'],
                    'status'=> 1,
                    'time1'=> $time,
                ];
                $up_arr2[]=[
                    'lease_order_id'=> $value1['lease_order_id'],
                    'status'=> 10,
                    'time4'=> $time,
                ];
            }
            $LeaseReturnDeposit->isUpdate()->saveAll($up_arr1);
            $LeaseOrder->isUpdate()->saveAll($up_arr2);
        }
        //更新退款失败的订单
        if(!empty($refund_order_arr1)){
            $up_arr3 = [];
            $up_arr4 = [];
            $LeaseReturnDepositList1 = $LeaseReturnDeposit::getOrderList($refund_order_arr1);
            foreach ($LeaseReturnDepositList1 as $key2=>$value2){
                $up_arr3[]=[
                    'id'=> $value2['id'],
                    'status'=> 2,
                    'time1'=> $time,
                ];
                $up_arr4[]=[
                    'lease_order_id'=> $value2['lease_order_id'],
                    'status'=> 8,
                ];
            }
            $LeaseReturnDeposit->isUpdate()->saveAll($up_arr3);
            $LeaseOrder->isUpdate()->saveAll($up_arr4);
        }
        echo '更新成功';
    }

    //逾期订单更新
    public function update_overdue(){
        $LeaseOrder = new LeaseOrder();
        $data = $LeaseOrder->where('status','in','4,6')->select();
        $data = json_decode(json_encode($data),true);
        $savedata = [];
        if($data){
            $time = time();
            foreach($data as $key=>$value){
                if($value['time_end'] && $time > $value['time_end']){
                    $overdue_day = ceil(($time - $value['time_end'])/86400);
                    $overdue_amount = sprintf("%.2f",$overdue_day*($value['lease_amount']/$value['lease_day']));//逾期金额 = 逾期天数*(租赁合计/租赁天数)
                    $savedata[] = [
                        'lease_order_id'=>$value['lease_order_id'],
                        'status'=>6,
                        'overdue_amount'=>$overdue_amount,
                    ];
                }
            }
        }
        if($savedata){
            var_dump($savedata);exit;
            $LeaseOrder->isUpdate()->saveAll($savedata);
        }
    }
}