<?php

namespace app\store\controller;
use app\common\controller\Store;
use app\common\model\StoreBank;
use app\common\model\UserBank;
use app\common\model\StoreMoney;
use app\common\model\StoreWithdrawal;
use think\Loader;
use think\Db;
class Bank extends Store
{

    protected $noNeedLogin = '';
    protected $noNeedRight = '*';
    protected $layout = '';

    public function _initialize()
    {
        parent::_initialize();
    }

    public function index(){
        $UserBank = new UserBank;
        $StoreBankRes = StoreBank::getInfo($this->auth->id);
        $this->assign('StoreBankRes',$StoreBankRes);
        $this->assign('bank_type_arr',$UserBank->bank_type_arr);
        $this->assign('curr',7);
        return $this->view->fetch();
    }

    public function set_bank(){
        $request_data = $this->request->only(['bank_name','bank_num','bank_type','bank_other'],'post');
        $validata = Loader::validate('Storebank');
        if(!$validata->check($request_data)){
            $this->error($validata->getError());
        }
        $StoreBankRes = StoreBank::getInfo($this->auth->id);
        if(!empty($StoreBankRes)){
            $StoreBankRes->delete();
        }
        $StoreBankRes =new StoreBank;
        $StoreBankRes->md_id = $this->auth->id;
        $StoreBankRes->bank_name = $request_data['bank_name'];
        $StoreBankRes->bank_num = $request_data['bank_num'];
        $StoreBankRes->bank_type = $request_data['bank_type'];
        $StoreBankRes->bank_other = $request_data['bank_other'];
        Db::startTrans();
        try {
            $StoreBankRes->save();
            Db::commit();
        } catch (Exception $e) {
            Db::rollback();
            $this->error('服务器繁忙,稍后再试');
        }
        $this->success('操作成功');
    }

    public function withdrawal(){
        $StoreBankRes = StoreBank::getInfo($this->auth->id);
        if(empty($StoreBankRes)){
            $this->error('请先绑定提现信息后再提现',url('store/bank/index'));
        }
        if($this->request->isPost()){
            $request_data = $this->request->only(['money'],'post');
            $validata = Loader::validate('Storewithdrawal');
            if(!$validata->check($request_data)){
                $this->error($validata->getError());
            }
            $StoreWithdrawal =new StoreWithdrawal;
            Db::startTrans();
            try {
                $StoreMoney = StoreMoney::get($this->auth->id);
                $ye = getFloatValue($StoreMoney->money-$request_data['money'],2);
                if($ye < 0)$this->error('可用余额不足');
                $data['md_id'] = $this->auth->id;
                $data['money'] = $request_data['money'];
                $data['bank_id'] = $StoreBankRes->id;
                $StoreWithdrawal->data($data);
                $StoreWithdrawal->save();
                StoreMoney::up_money($StoreMoney,-$data['money'],$data['money'],2,'申请提现,提现金额冻结');
                Db::commit();
            } catch (Exception $e) {
                Db::rollback();
                $this->error('服务器繁忙,稍后再试');
            }
            $this->success('操作成功');
        }
        $StoreMoneyRes = StoreMoney::get($this->auth->id);
        $UserBank = new UserBank;
        $this->assign('StoreBankRes',$StoreBankRes);
        $this->assign('bank_type_arr',$UserBank->bank_type_arr);
        $this->assign('StoreMoneyRes',$StoreMoneyRes);
        $this->assign('curr',8);
        return $this->view->fetch();
    }


    public function get_withdrawal_list(){
        $UserBank = new UserBank;
        $StoreWithdrawal =new StoreWithdrawal;
        $limit = $this->request->request('limit');
        $list=$StoreWithdrawal->getList([],$limit);
        $data1 = [];
        foreach ($list as $key=>$value){
            $data1[$key]['money'] = $value['money'];
            $data1[$key]['bank_name'] = $value['bank_name'].'--'.$value['bank_num'].'--'.$UserBank->bank_type_arr[$value['bank_type']];
            $data1[$key]['status'] = $value['status'];
            $data1[$key]['create_time'] = date('Y-m-d H:i',$value['create_time']);
        }
        $data['list'] = $data1;
        $data['total'] = $list->total();
        $this->success('ok','',$data);
    }


}
