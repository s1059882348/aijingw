<?php

namespace app\store\controller;

use app\common\controller\Store;
use app\common\model\UserMoney;
use app\common\model\StoreMoney;
use think\Cookie;
use think\Hook;
use think\Db;
use think\Loader;
use app\common\library\Tncode;
use app\common\library\Paycode;
use app\common\model\User as Users;
use app\common\model\StoreRm;
use app\common\model\Store as StoreM;
use app\common\model\UserMoneyLog;
use app\common\model\StoreHd1;
use app\common\model\UserHd2;


class User extends Store
{

    protected $noNeedLogin = 'login,get_code,check_code';
    protected $noNeedRight = '*';
    protected $layout = '';


    public function _initialize()
    {
        parent::_initialize();
        $auth = $this->auth;
        //监听注册登录注销的事件
        Hook::add('user_login_successed', function ($user) use ($auth) {
            $expire = input('post.keeplogin') ? 30 * 86400 : 0;
            Cookie::set('uid', $user->id, $expire);
            Cookie::set('token', $auth->getToken(), $expire);
            if(isMobile()){
                header('Location:'.url('store/user/index'));
            }
        });
    }


    public function index()
    {
        if(isMobile()){
            return $this->fetch('user/index_m');
        }
        $re_code = config('site.api_url')."/register?md_id=".$this->auth->id;
        $this->assign('store_name', $this->auth->store_name);
        $this->assign('re_code',$re_code);
        $this->assign('curr',1);
        return $this->fetch();
    }
    public function get_user_info(){
        $mobile = $this->request->request('mobile');
        $user = Users::where('mobile',$mobile)->field('level')->find();
        if(empty($user)){
            $this->error('用户不存在');
        }else{
            $rmRes  = StoreRm::getInfo($this->auth->id);
            $data['level_name'] = $user->level;
            $data['level'] = $user->getData('level');
            $data['level_zk'] = $rmRes->discount_rm[$data['level']];
            $this->success('ok', '',$data);
        }
    }
    public function pay(){
        $data = $this->request->only(['amount','code'],'post');
        $validata = Loader::validate('Upay');
        if(!$validata->check($data)){
            $this->error(__($validata->getError()));
        }
        $check_code = Paycode::check_code($data['code'],$this->auth->id);
        if($check_code['code']!=1){
            $this->error($check_code['msg']);
        }
        $user = Users::where('id',$check_code['uid'])->field('id,md_id,level,recommend_id')->find();
        if(empty($user)){
            $this->error('用户不存在');
        }
        if($user->md_id!='0' && $user->md_id!=$this->auth->id){
            $this->error('非本门店用户');
        }
        $time = time();
        $StoreHd1Res = StoreHd1::getInfo1($this->auth->id,$time);//满减
        UserHd2::upExpired();//用户优惠券过期
        $UserHd2Res = UserHd2::getUInfo($user->id);//优惠券
        //满减
        $mj_money = 0;//满减金额
        if(!empty($StoreHd1Res)){
            if($data['amount']>=$StoreHd1Res->mj_max){
                $mj_money=$StoreHd1Res->mj_amonut;
            }
        }
        //满减end
        //优惠券
        $yh_money = 0;//优惠金额
        if(!empty($UserHd2Res)){
            if($data['amount']>=$UserHd2Res->amount_satisfy){
                $yh_money=$UserHd2Res->amount_less;
            }
        }
        //优惠券end
        //满减大于等于优惠券  则使用满减
        if($mj_money>=$yh_money){
            if($mj_money>0){
                $less_money = $mj_money;
                $less_type = 1;//1满减 2优惠
            }else{
                $less_money = 0;
                $less_type = 0;//1满减 2优惠
            }
        }else{
            $less_money = $yh_money;
            $less_type = 2;
        }

        $rmRes  = StoreRm::getInfo($this->auth->id);
        $level_data['level_name'] = $user->level;//会员等级名称
        $level_data['level'] = $user->getData('level');//会员等级
        //$level_data['level_zk'] = $level_data['level']==1?1:$rmRes->discount_rm[$level_data['level']];//会员等级折扣
        $level_data['level_zk'] = $rmRes->discount_rm[$level_data['level']];//会员等级折扣 20201031
        $less_msg = '';
        $less_amount = $data['amount'];
        if($less_money>0){
            //减少金额
            $less_amount = getFloatValue($data['amount']-$less_money,2);
            if($less_type==1){
                $less_msg = "门店满减活动,满{$StoreHd1Res->mj_max}元减{$StoreHd1Res->mj_amonut}元,";
            }else{
                $less_msg = "使用优惠券,满{$UserHd2Res->amount_satisfy}元减{$UserHd2Res->amount_less}元,";
            }
        }
        $data['amount1']  = getFloatValue($less_amount*$level_data['level_zk'],2);
        $msg = '门店消费:'.$data['amount1'].'元,原价:'.$data['amount'].'元,'.$less_msg.''.$level_data['level_name'].'折扣';
        Db::startTrans();
        try {
            //使用优惠券
            if($less_type==2){
                $UserHd2Res->status = 1;
                $UserHd2Res->save();
            }
            $storeInfo = StoreM::get($this->auth->id);
            $UserMoney = UserMoney::get($user->id);
            $StoreMoney = StoreMoney::get($this->auth->id);
            if($data['amount1']>$UserMoney->money)$this->error('当前余额不足');
            $yh = $level_data['level_zk']<1?1:0;//是否折扣
            UserMoney::up_money($UserMoney,-$data['amount1'],0,4,$msg,$this->auth->id,0,0,-$data['amount'],$yh,$less_type);
            StoreMoney::up_money($StoreMoney,$data['amount1'],0,4,$msg,$user->id,$data['amount'],$yh);//门店记录,门店金额

            //推荐人不为空,表示有返佣,并且查看是否可以变更推荐人等级
            if(!empty($user->recommend_id)){
                $recommend_user = Users::where('id',$user->recommend_id)->field('id,md_id,level')->find();
                $recommend_level = $recommend_user->getData('level');
                $yj_money = getFloatValue($rmRes->rebate_rm[$recommend_level]*$data['amount1'],2);//佣金比例*消费金额=返佣金额
                $ReUserMoney = UserMoney::get($user->recommend_id);//获取推广人 当前余额信息
                $ReMsg1  = '门店消费'.$data['amount1'].'元,返佣'.$yj_money.'元';
                UserMoney::up_money($ReUserMoney,$yj_money,0,6,$ReMsg1,$this->auth->id,$yj_money,$user->id);
                $StoreMoney1 = StoreMoney::get($this->auth->id);
                StoreMoney::up_money($StoreMoney1,-$yj_money,0,6,$ReMsg1,$user->id);//返佣后,门店扣除金额
                if($recommend_level<4){
                    $res_level = UserMoneyLog::getUxfSum($user->recommend_id,$rmRes);
                    //获取的等级,比当前等级高,当前等级替换为获取的
                    if($recommend_level < $res_level){
                        $recommend_user->level = $res_level;
                        $recommend_user->save();
                    }
                }
            }
            //如果没绑定门店,则绑定第一次
            if($user->md_id=='0'){
                $user->md_id = $this->auth->id;
                $user->save();
            }
            $storeInfo->sales_num++;
            $storeInfo->save();//订单增加
            Db::commit();
        } catch (Exception $e) {
            Db::rollback();
            $this->error('服务器繁忙,稍后再试');
        }
        //清除付款码
        Paycode::rm_code($data['code'],$this->auth->id);
        $this->success('支付成功');
    }
    //退出登录
    public function logout()
    {
        $this->auth->logout();
        $this->success('退出成功', url('store/user/login'));
    }
    //登录
    public function login()
    {
        $url = $this->request->get('url',url("store/user/index"));
        if ($this->request->isPost()) {
            $username = $this->request->post('username');
            $password = $this->request->post('pwd');
            if (!$username || !$password) {
                $this->error('账号密码不能为空');
            }
            $code = $this->request->post('code');
            if(!$this->check_code1($code)){
                $this->error('验证码错误');
            }
            $result = $this->auth->login($username, $password, 86400);
            if ($result === true) {
                $this->success('登录成功');
            } else {
                $msg = $this->auth->getError();
                $msg = $msg ? $msg : '账户或者密码不正常';
                $this->error($msg, $url);
            }
        }
        // 根据客户端的cookie,判断是否可以自动登录
        if ($this->auth->autologin()) {
            $this->redirect($url);
        }
        $this->assign('url',$url);
        if(isMobile()){
            $this->assign('isMobile',true);
        }
        return $this->view->fetch();
    }

    /**
     * 滑动验证码
     */
    public function get_code()
    {
        $tn  = new Tncode();
        $tn->make();
    }
    /**
     * 校验验证码1
     */
    private function check_code1($code)
    {
        $tn  = new Tncode();
        if($tn->check($code,true)){
            return true;
        }else{
            return false;
        }
    }
    /**
     * 校验验证码
     */
    public function check_code()
    {
        $tn  = new Tncode();
        if($tn->check($this->request->get('tn_r'))){
            return json(['status'=>1]);
        }else{
            return json(['status'=>0]);
        }
    }
}
