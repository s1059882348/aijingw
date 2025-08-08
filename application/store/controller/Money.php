<?php

namespace app\store\controller;

use app\common\controller\Store;
use app\common\model\StoreMoneyLog;
use app\common\model\ConsumptionNum;
use think\Loader;

class Money extends Store
{

    protected $noNeedLogin = '';
    protected $noNeedRight = '*';
    protected $layout = '';

    public function _initialize()
    {
        parent::_initialize();
    }

    public function money_list()
    {
        $request_data = $this->request->only('time1,time2','post');
        $map=[];
        if(!empty($request_data['time1']) && !empty($request_data['time2'])){
            $time1 = strtotime($request_data['time1']);
            $time2 = strtotime($request_data['time2']);
            if($time1>$time2){
                $time3 = $time2;
                $time2 = $time1;
                $time1 = $time3;
            }
            $map['create_time'] = ['between',[$time1,$time2]];
        }
        $map['md_id'] = $this->auth->id;
        $map['type'] = 4;
        $StoreMoneyInfo = StoreMoneyLog::getInfo($map);
        $this->assign('StoreMoneyInfo',$StoreMoneyInfo);
        $this->assign('curr',2);
        $this->assign('request_data',$request_data);
        return $this->view->fetch();
    }

    public function get_list(){
        $StoreMoneyLog = new StoreMoneyLog;
        $request_data = $this->request->only('time1,time2','get');
        $map=[];
        if(!empty($request_data['time1']) && !empty($request_data['time2'])){
            $time1 = strtotime($request_data['time1']);
            $time2 = strtotime($request_data['time2']);
            if($time1>$time2){
                $time3 = $time2;
                $time2 = $time1;
                $time1 = $time3;
            }
            $map['uml.create_time'] = ['between',[$time1,$time2]];
        }
        $map['uml.md_id'] = $this->auth->id;
        $limit = $this->request->request('limit');
        $list=$StoreMoneyLog->getStoreList($map,$limit);
        $this->success('ok','',$list);
    }

    public function get_list1(){
        $StoreMoneyLog = new StoreMoneyLog;
        $map=[];
        $map['uml.md_id'] = $this->auth->id;
        $map['uml.type'] = 4;
        $list=$StoreMoneyLog->getStoreList($map,5);
        $r_data = [];
        foreach ($list as $key=>$value){
            $r_data[]= [
                'date'  =>  date('m-d H:i:s',$value->getData('create_time')),
                'mobile'  =>  hidecard($value['mobile'],2),
                'affect_money'  => $value['affect_money'],
            ];
        }
        $this->success('ok','',$r_data);
    }
    //资金统计
    public function tj(){
        $request_data = $this->request->only('time1,time2','post');
        $map=[];
        $map['md_id'] = $this->auth->id;
        $map['type'] = 4;
        if(!empty($request_data['time1']) && !empty($request_data['time2'])){
            $time1 = strtotime($request_data['time1']);
            $time2 = strtotime($request_data['time2']);
            if($time1>$time2){
                $time3 = $time2;
                $time2 = $time1;
                $time1 = $time3;
            }
            $map['create_time'] = ['between',[$time1,$time2]];
        }
        $StoreMoneyInfo = StoreMoneyLog::getInfo($map);
        $this->assign('StoreMoneyInfo',$StoreMoneyInfo);
        $this->assign('curr',6);
        $this->assign('request_data',$request_data);
        return $this->view->fetch();
    }
    //资金统计
    public function tj_list(){
        $StoreMoneyLog = new StoreMoneyLog;
        $request_data = $this->request->only('time1,time2','get');
        $map=[];
        $map['type'] = 4;
        $map['md_id'] = $this->auth->id;
        if(!empty($request_data['time1']) && !empty($request_data['time2'])){
            $time1 = strtotime($request_data['time1']);
            $time2 = strtotime($request_data['time2']);
            if($time1>$time2){
                $time3 = $time2;
                $time2 = $time1;
                $time1 = $time3;
            }
            $map['create_time'] = ['between',[$time1,$time2]];
        }
        $limit = $this->request->request('limit');
        $page = $this->request->request('page');
        $limit1 = $limit*($page-1);

        $count=$StoreMoneyLog
            ->field("FROM_UNIXTIME(`create_time`,'%Y-%m-%d') days,COUNT(id) id_num,SUM(affect_money) money_sum")
            ->where($map)
            ->group('days')
            ->order('days','desc')
            ->count();
        $list1 = $StoreMoneyLog
            ->field("FROM_UNIXTIME(`create_time`,'%Y-%m-%d') days,COUNT(id) id_num,SUM(affect_money) money_sum,SUM(original_price) money_sum1")
            ->where($map)
            ->group('days')
            ->order('days','desc')
            ->limit($limit1,$limit)
            ->select();

        //优惠券
        $list2 = $StoreMoneyLog
            ->field("FROM_UNIXTIME(`create_time`,'%Y-%m-%d') days,COUNT(id) num")
            ->where($map)
            ->where('is_yh1',1)
            ->group('days')
            ->order('days','desc')
            ->limit($limit1,$limit)
            ->select();
        //满减
        $list3 = $StoreMoneyLog
            ->field("FROM_UNIXTIME(`create_time`,'%Y-%m-%d') days,COUNT(id) num")
            ->where($map)
            ->where('is_yh1',2)
            ->group('days')
            ->order('days','desc')
            ->limit($limit1,$limit)
            ->select();

        //礼品券
        $list4 = $StoreMoneyLog
            ->field("FROM_UNIXTIME(`create_time`,'%Y-%m-%d') days,COUNT(id) num")
            ->where($map)
            ->where('is_yh1',3)
            ->group('days')
            ->order('days','desc')
            ->limit($limit1,$limit)
            ->select();
        //折扣
        $list5 = $StoreMoneyLog
            ->field("FROM_UNIXTIME(`create_time`,'%Y-%m-%d') days,COUNT(id) num")
            ->where($map)
            ->where('is_yh',1)
            ->group('days')
            ->order('days','desc')
            ->limit($limit1,$limit)
            ->select();
        $arr2 = [];
        foreach ($list2 as $k1=>$v1){
            $arr2[$v1['days']] = $v1['num'];
        }
        $arr3 = [];
        foreach ($list3 as $k2=>$v2){
            $arr3[$v2['days']] = $v2['num'];
        }
        $arr4 = [];
        foreach ($list4 as $k3=>$v3){
            $arr4[$v3['days']] = $v3['num'];
        }
        $arr5 = [];
        foreach ($list5 as $k5=>$v5){
            $arr5[$v5['days']] = $v5['num'];
        }
        $list = [];
        foreach ($list1 as $k=>$v){
            $list[] = [
              'days' =>   $v['days'],
              'id_num' =>   $v['id_num'],
              'money_sum' =>   $v['money_sum'],
              'money_sum1' =>   $v['money_sum1'],
              'num2' =>   isset($arr2[$v['days']])?$arr2[$v['days']]:0,//优惠券
              'num3' =>   isset($arr3[$v['days']])?$arr3[$v['days']]:0,//满减
              'num4' =>   isset($arr4[$v['days']])?$arr4[$v['days']]:0,//礼品券
              'num5' =>   isset($arr5[$v['days']])?$arr5[$v['days']]:0,//折扣
            ];
        }
        $this->success('ok','',['data'=>$list,'total'=>$count]);
    }
    //消费档次
    public function consumption(){
        if($this->request->isPost()){
            $data  = $this->request->only(['money1','money2','money3','name1','name2','name3'],'post');
            $validata = Loader::validate('Consumption');
            if(!$validata->check($data)){
                $this->error(__($validata->getError()));
            }
            $ConsumptionNumRes  = ConsumptionNum::getInfo($this->auth->id);
            $ConsumptionNumRes->money1 = $data['money1'];
            $ConsumptionNumRes->money2 = $data['money2'];
            $ConsumptionNumRes->money3 = $data['money3'];
            $ConsumptionNumRes->name1 = $data['name1'];
            $ConsumptionNumRes->name2 = $data['name2'];
            $ConsumptionNumRes->name3 = $data['name3'];
            $ConsumptionNumRes->save();
            $this->success('操作成功');
        }
        $ConsumptionNumRes  = ConsumptionNum::getInfo($this->auth->id);
        $this->assign('curr',9);
        $this->assign('ConsumptionNumRes',$ConsumptionNumRes);
        return $this->view->fetch();
    }
}
