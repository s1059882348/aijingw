<?php

namespace app\store\controller;


use addons\epay\library\Service as PayService;
use app\common\controller\Store;
use app\common\model\City;
use app\common\model\LeaseOrder;
use app\common\model\LeaseGoods;
use app\common\model\PayLog;
use app\common\model\LeaseReturnDeposit;
use app\common\library\Pay;
use app\common\model\StoreMoney;
use app\common\model\UserMoney;
use think\Db;
/**
 * 租赁订单
 *
 * @copyright
 * @author suyi
 * @since 2021/1/11
 */
class Order extends Store
{

    protected $noNeedLogin = '';
    protected $noNeedRight = '*';
    protected $layout = '';

    public function _initialize()
    {
        parent::_initialize();
        $this->assign('curr', 13);
    }

    public function order_list()
    {
        $this->assign('order_status',LeaseOrder::$status1);
        $request_data = $this->request->only('time1,time2,keyword,status','post');
        $request_data['keyword_type'] =  $this->request->request('keyword_type',1);//1下单时间，2订单号，3购买者手机号
        $request_data['status'] =  $this->request->request('status',-1);

        $this->assign('request_data',$request_data);
        return $this->view->fetch();
    }

    public function get_list()
    {
        $LeaseOrder = new LeaseOrder();
        $limit = $this->request->request('limit');
        $map = $this->request->only('time1,time2,keyword,status,keyword_type','get');
        $map['store_id'] = $this->auth->id;
        $list = $LeaseOrder->getList($map, $limit);
        $this->success('ok', '', $list);
    }

    //操作订单
    public function edit(){
        $order_id = $this->request->get('id');
        if(empty($order_id)){
            $this->error('参数错误');
        }
        $LeaseOrder = new LeaseOrder();
        $info = $LeaseOrder->getInfo($order_id);
        if(empty($info)){
            $this->error('参数错误1');
        }
        if($info['store_id']!=$this->auth->id){
            $this->error('只能操作自己的数据');
        }
        $city_list=City::column('city_name','city_id');
        $info['address_city']=$city_list[$info['city_id']];

        $this->assign('info',$info);
        $this->assign('order_status',LeaseOrder::$status1);
        return $this->view->fetch();
    }

    public function operation(){
        $id =  $this->request->post('id');
        $LeaseOrder = new LeaseOrder();
        $info = $LeaseOrder->get($id);
        if(empty($info)){
            $this->error('参数错误1');
        }
        $LeaseGoodsRes = LeaseGoods::get($info->lease_id);
        if($LeaseGoodsRes->store_id !=$this->auth->id){
            $this->error('只能操作自己的数据');
        }
        //0待付款 3不通过 7退回押金中 10已完成 20废单 不能操作
        if(in_array($info->status,[0,3,7,10,20])){
            $this->error('数据不可操作中');
        }
        //1已付款，等待审核 2通过-发货中 4使用中 5提交归还-待审核 6已逾期-待归还
        $status = $this->request->post('status');
        if(empty($status)){
            $this->error('操作状态错误');
        }
        $infoStatus = $info->status;
        $info->status = $status;
        switch ($infoStatus){
            //已付款，等待审核 只能是2种
            case 1:
                if($status != 2 && $status!=3){
                    $this->error('变更状态错误');
                }
                if($status == 2){
                    $info->express_num = $this->request->post('express_num');
                    $info->time2 = time();
                    if(!$info->save()){
                        $this->error('服务器繁忙');
                    }
                }else{
                    if($info->pay_type==0){
                        $PayLog = PayLog::getOrder($info->order_num);
                        if(empty($PayLog) || $PayLog->getData('status') !=1){
                            $this->error('订单号不存在');
                        }
                        $Pay = new Pay();
                    }

                    // 启动事务
                    Db::startTrans();
                    try{
                        if($info->pay_type==0){
                            $refund=$Pay->refund($info->order_num,$info->user_id,$PayLog->money,$PayLog->money,'商家未接单,退回支付金额',2);
                            if(!$refund){
                                $this->error('退款失败，请联系平台客服');
                            }
                        }else{
                            $user_money = UserMoney::get($info->user_id);
                            $moneys = getFloatValue($info->lease_deposit+$info->lease_amounts+$info->freight,2);
                            UserMoney::up_money($user_money,$moneys,0,8,"线上租赁商家未接单退回：{$moneys}元",$info->store_id,0,0,$moneys);
                        }
                        $info->save();
                        Db::commit();
                    } catch (\Exception $e) {
                        // 回滚事务
                        Db::rollback();
                        $this->error('退款失败，请联系平台客服');
                    }
                }
                break;
            case 2:
                if($status != 4){
                    $this->error('变更状态错误');
                }
                $time_start = $this->request->post('time_start');
                $time_end = $this->request->post('time_end');
                if(empty($time_start)){
                    $this->error('租赁开始时间不能为空');
                }
                if(empty($time_end)){
                    $this->error('租赁到期时间不能为空');
                }
                $time_start1 = strtotime($time_start);
                $time_end1 = strtotime($time_end);
                //开始时间大于结束时间  调整过来
                if($time_start1>$time_end1){
                    $time_start2 = $time_start1;
                    $time_start1 = $time_end1;
                    $time_end1 = $time_start2;
                }
                // 启动事务
                Db::startTrans();
                try{
                    $LeaseGoodsRes->sales_volume = $LeaseGoodsRes->sales_volume+1;
                    $LeaseGoodsRes->save();
                    $info->time_start = $time_start1;
                    $info->time_end = $time_end1;
                    $info->save();
                    Db::commit();
                } catch (\Exception $e) {
                    // 回滚事务
                    Db::rollback();
                    $this->error('服务器繁忙');
                }
                break;
            case 4:
            case 5:
            case 6:
            case 8:
                if($status != 7){
                    $this->error('变更状态错误');
                }
                $refundable_deposit = $this->request->post('refundable_deposit','',FILTER_VALIDATE_FLOAT)?:0;//可退押金
                if($refundable_deposit<0){
                    $this->error('可退押金不能小于0');
                }
                //不退押金
                if($refundable_deposit==0){
                    $info->status = 10;
                    $info->time4 = time();
                }

                if($refundable_deposit>0){
                    $info->status = 7;
                    $refundable_deposit = getFloatValue($refundable_deposit,2);
                    if($info->pay_type==0){
                        $PayLog = PayLog::getOrder($info->order_num);
                        if(empty($PayLog) || $PayLog->getData('status') !=1){
                            $this->error('付款订单号不存在');
                        }
                        $Pay = new Pay();
                    }
                    if($refundable_deposit>$info['lease_deposit']){
                        $this->error('退款金额不能大于租赁押金');
                    }
                    // 启动事务
                    Db::startTrans();
                    try{
                        if($info->pay_type==0){
                            $refund=$Pay->refund($info->order_num,$info->user_id,$PayLog->money,$refundable_deposit,'租赁已完成,退回支付金额',1);
                            if(!$refund){
                                $this->error('退款失败，请联系平台客服');
                            }
                            $LeaseReturnDeposit = new LeaseReturnDeposit;
                            $LeaseReturnDeposit::addLog($info->lease_order_id,$refundable_deposit,$refund['out_refund_no'],$refund['refund_id']);
                        }else{
                            $info->status = 10;//直接完成
                            $user_money = UserMoney::get($info->user_id);
                            UserMoney::up_money($user_money,$refundable_deposit,0,9,"线上租赁完成，退回：{$refundable_deposit}元",$info->store_id,0,0,$refundable_deposit);
                        }
                        //商家收入=租金合计+运费+(押金-退回资金)
                        $moneyAdd = $info->lease_amounts+$info->freight+($info['lease_deposit']-$refundable_deposit);
                        $StoreMoney = StoreMoney::get($this->auth->id);
                        $store_msg = "线上租赁完成，总收入：{$moneyAdd},租金收入：{$info->lease_amounts},运费：{$info->freight}";
                        StoreMoney::up_money($StoreMoney,$moneyAdd,0,7,$store_msg,$info->user_id,$moneyAdd);//门店记录,门店金额
                        $info->save();
                        Db::commit();
                    } catch (\Exception $e) {
                        // 回滚事务
                        Db::rollback();
                        $this->error('退押金失败，请联系平台客服');
                    }
                }
                break;
        }
        $this->success('操作成功',url('store/order/order_list'));
    }

}