<?php

namespace app\api\controller;

use app\common\controller\Api;
use app\common\model\Withdrawal;
use think\Loader;
use think\Db;
use think\Cache;
use app\common\model\RechargeXx as Recharge;
use app\common\model\UserMoney;
use app\common\model\UserMoneyLog;
use app\common\model\UserBank;
use app\common\model\User;
use app\common\model\StoreInfo;
use app\common\model\StoreRm;
use app\common\library\Paycode;
use app\common\model\ConsumptionNum;

/**
 * Class Agreement
 * @package app\index\controller
 */
class Money extends Api
{

    protected $noNeedLogin = [];
    protected $noNeedRight = '*';


    public function _initialize()
    {
        parent::_initialize();
    }

    /**
     * 获取付款码
     * 日期:2019/5/8 16:57
     */
    public function get_code(){
        $time = 60;
        $code = Paycode::set_code($this->auth->id,$this->auth->md_id,$time);
        if(empty($code)){
            $this->error('服务器错误');
        }
        $user_money = UserMoney::get($this->auth->id);
        $storeInfo = StoreInfo::with('gstore')->where('id',$this->auth->md_id)->find();
        $data['code']       = $code;
        $data['time']       = $time;
        $data['money']      = $user_money['money'];
        $data['store_name'] = $storeInfo->gstore->store_name;
        if(!filter_var($storeInfo->md_img, FILTER_VALIDATE_URL)){
            $data['md_img']     = config('site.www_url').$storeInfo->md_img;
        }else{
            $data['md_img']     = $storeInfo->md_img;
        }
        $this->success('ok',$data);
    }

    /**
     * 充值
     */
    public function recharge()
    {
        $data = $this->request->only(['money','recharge_img'],'post');
        $validata = Loader::validate('Recharge');
        if(!$validata->check($data)){
            $this->error($validata->getError());
        }
        $Recharge=new Recharge;
        $data['uid'] = $this->auth->id;
        $data['types'] = 2;
        $Recharge->data($data);
        if($Recharge->save()){
            $this->success('提交成功');
        }else{
            $this->error('服务器繁忙,稍后再试');
        }
    }
    /**
     * 支付信息
     */
    public function get_fk()
    {
        $level = User::where('id',$this->auth->md_id)->value('level');
        $rmRes  = StoreRm::getInfo($this->auth->md_id);
        $zk = $rmRes->discount_rm[$level];
        $data['zk'] =   $zk;
        $ConsumptionNumRes  = ConsumptionNum::getInfo($this->auth->md_id);
        $data['data'] = [
            2=>$ConsumptionNumRes->money1,
            3=>$ConsumptionNumRes->money2,
            4=>$ConsumptionNumRes->money3,
        ];
        $this->success('ok',$data);
    }
    /**
     * 充值信息
     */
    public function get_recharge()
    {
        $rmRes  = StoreRm::getInfo($this->auth->md_id);
        $data = [
            2=>[
                'money' => $rmRes->recharge_rm[2],
                'text' => "升级为{$rmRes->level_arr[2]}会员",
                'name' => $rmRes->level_arr[2],
                'zk' => $rmRes->discount_rm[2]*10,
                'fy' => $rmRes->rebate_rm[2]*100,
            ],
            3=>[
                'money' => $rmRes->recharge_rm[3],
                'text' => "升级为{$rmRes->level_arr[3]}会员",
                'name' => $rmRes->level_arr[3],
                'zk' => $rmRes->discount_rm[3]*10,
                'fy' => $rmRes->rebate_rm[3]*100,
            ],
            4=>[
                'money' => $rmRes->recharge_rm[4],
                'text' => "升级为{$rmRes->level_arr[4]}会员",
                'name' => $rmRes->level_arr[4],
                'zk' => $rmRes->discount_rm[4]*10,
                'fy' => $rmRes->rebate_rm[4]*100,
            ]
        ];
        $this->success('ok',$data);
    }
    /**
     * 充值信息1 20201118上线后上面可去除
     */
    public function get_recharge1()
    {
        $rmRes  = StoreRm::getInfo($this->auth->md_id);
        //充值总额
        $RechargeSum = UserMoneyLog::getURechargeSum1($this->auth->id,$this->auth->md_id);
        $recharge_rm2 = $rmRes->recharge_rm[2]-$RechargeSum;
        $recharge_rm3 = $rmRes->recharge_rm[3]-$RechargeSum;
        $recharge_rm4 = $rmRes->recharge_rm[4]-$RechargeSum;
        //您当前是普通会员,再充值xx元即可成为黄金会员
        $data1 = [];
        if($recharge_rm2>0){
            //您当前是普通会员,再充值xx元即可成为黄金会员
            $data1[2]=[
                'money' => $recharge_rm2,
                'text' => "还需充值{$recharge_rm2}元,升级为{$rmRes->level_arr[2]}会员",
                'name' => $rmRes->level_arr[2],
                'zk' => $rmRes->discount_rm[2]*10,
                'fy' => $rmRes->rebate_rm[2]*100,
            ];
        }elseif ($recharge_rm3>0){
            $data1[3]=[
                'money' => $recharge_rm3,
                'text' => "还需充值{$recharge_rm3}元,升级为{$rmRes->level_arr[3]}会员",
                'name' => $rmRes->level_arr[3],
                'zk' => $rmRes->discount_rm[3]*10,
                'fy' => $rmRes->rebate_rm[3]*100,
            ];
        }elseif($recharge_rm4>0){
            $data1[4]=[
                'money' => $recharge_rm4,
                'text' => "还需充值{$recharge_rm4}元,升级为{$rmRes->level_arr[4]}会员",
                'name' => $rmRes->level_arr[4],
                'zk' => $rmRes->discount_rm[4]*10,
                'fy' => $rmRes->rebate_rm[4]*100,
            ];
        }

        $data['data1'] = $data1;
        $data['data2'] = [
            10=>[
                'money'=>$rmRes->recharge_rm[2],
                'name'=>$rmRes->level_arr[2].'会员',
                'zk' => $rmRes->discount_rm[2]*10,
                'fy' => $rmRes->rebate_rm[2]*100,
                ],
            11=>[
                'money'=>$rmRes->recharge_rm[3],
                'name'=>$rmRes->level_arr[3].'会员',
                'zk' => $rmRes->discount_rm[3]*10,
                'fy' => $rmRes->rebate_rm[3]*100,
            ],
            12=>[
                'money'=>$rmRes->recharge_rm[4],
                'name'=>$rmRes->level_arr[4].'会员',
                'zk' => $rmRes->discount_rm[4]*10,
                'fy' => $rmRes->rebate_rm[4]*100,
            ],
        ];
        $this->success('ok',$data);
    }



    /**
     * 充值记录
     */
    public function recharge_log()
    {
        $map['uid'] = $this->auth->id;
        $list=Recharge::getUList($map);
        $imgArr = [];
        $data1 = [];
        foreach ($list as $key=>$value){
            $data1[$key]['id']          = $value['id'];
            $data1[$key]['recharge_img']       = $value['recharge_img'];//凭证
            $data1[$key]['num']       = $value['money'];//数量
            $data1[$key]['status']       = $value['status'];//状态
            $data1[$key]['types']       = $value['types'];//充值方式
            $data1[$key]['date']       = date('y-m-d H:i',$value['create_time']);//时间
            $imgArr[] = $value['recharge_img'];
            unset($list[$key]);
        }
        $data['list'] = $data1;
        $data['imgArr'] = $imgArr;
        $data['total'] = $list->total();
        $data['current_page'] = $list->currentPage();
        $data['last_page'] = $list->lastPage();
        $this->success('ok',$data);
    }


    /**
     * 提现信息
     */
    public function get_withdrawal()
    {
        $user_money = UserMoney::get($this->auth->id);
        $find = UserBank::where('user_id',$this->auth->id)->find();
        $data['money'] = $user_money['money'];
        $data['withdrawal_money'] = $user_money['withdrawal_money'];
        $data['is_bank'] = empty($find)?true:false;//没银行卡为真
        $this->success('ok',$data);
    }

    /**
     * 提现
     */
    public function withdrawal()
    {
        $data = $this->request->only(['money','code'],'post');
        $data['mobile'] = $this->auth->mobile;
        $validata = Loader::validate('Withdrawal');
        if(!$validata->check($data)){
            $this->error($validata->getError());
        }
        $UserBank = UserBank::where('user_id',$this->auth->id)->find();
        if(empty($UserBank)){
            $this->error('请绑定银行卡后再提现');
        }
        $Withdrawal=new Withdrawal;
        unset($data['mobile']);
        unset($data['password']);
        unset($data['code']);
        //需要开启事务,避免出现垃圾数据

        Db::startTrans();
        try {
            $UserMoney = UserMoney::get($this->auth->id);
            $ye = getFloatValue($UserMoney->money-$data['money'],2);
            if($ye < 0)$this->error('可用余额不足');
            if(($UserMoney->withdrawal_money-$data['money']) < 0)$this->error('可提现额度不足');

            $data['uid'] = $this->auth->id;
            $data['bank_id'] = $UserBank->id;
            $Withdrawal->data($data);
            $Withdrawal->save();
            UserMoney::up_money($UserMoney,-$data['money'],$data['money'],2,'申请提现,提现金额冻结,可提现额度减少',$this->auth->md_id,-$data['money']);
            Db::commit();
        } catch (Exception $e) {
            Db::rollback();
            $this->error('服务器繁忙,稍后再试');
        }
        $this->success('提交成功');

    }
    /**
     * 提现记录
     */
    public function withdrawal_log()
    {
        $map['uid'] = $this->auth->id;
        $list=Withdrawal::getUList($map);
        $data1 = [];
        foreach ($list as $key=>$value){
            $data1[$key]['id']      = $value['id'];
            $data1[$key]['num']     = $value['money'];//数量
            $data1[$key]['status']  = $value['status'];//状态
            $data1[$key]['date']    = date('y-m-d H:i', $value['create_time']);//时间
            unset($list[$key]);
        }
        $data['list'] = $data1;
        $data['total'] = $list->total();
        $data['current_page'] = $list->currentPage();
        $data['last_page'] = $list->lastPage();
        $this->success('ok',$data);
    }

    /**
     * 资金记录
     */
    public function money_log()
    {
        $map['user_id'] = $this->auth->id;
        $list = UserMoneyLog::getUList($map,10);
        $data['list'] = self::news_handler($list);
        $data['total'] = $list->total();
        $data['current_page'] = $list->currentPage();
        $data['last_page'] = $list->lastPage();
        $this->success('ok',$data);
    }
    /**
     * 资金明细
     */
    public function money_info()
    {
        $id = $this->request->post('id');
        if(empty($id))$this->error('参数错误');
        $map['id'] = $id;
        $map['user_id'] = $this->auth->id;
        $field = 'type,affect_money,affect_freeze_money,before,after,freeze_money,after_freeze_money,affect_withdrawal_money,freeze_withdrawal_money,after_withdrawal_money,memo,create_time';
        $data = UserMoneyLog::where($map)->field($field)->find();
        $data['create_time'] = date('Y-m-d H:i:s',$data['create_time']);
        $this->success('ok',$data);
    }
    public static function news_handler($list)
    {
        if(empty($list))return $list;
        $data = [];
        foreach ($list as $key=>$value){
            $data[$key]['id']          = $value['id'];
            $data[$key]['type_name']       = $value['type'];//标题
            $data[$key]['money']       = $value['affect_money'];//余额影响数量
            $data[$key]['money1']       = $value['after'];//变更后余额
            $data[$key]['dj_money']       = $value['affect_freeze_money'];//冻结余额影响数量
            $data[$key]['dj_money1']       = $value['after_freeze_money'];//变更后冻结余额
            $data[$key]['date']       = date('y-m-d',$value['create_time']);//时间
            $data[$key]['date1']       = date('H:i',$value['create_time']);//时间
            unset($list[$key]);
        }
        return $data;
    }
}
