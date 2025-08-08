<?php

namespace app\api\controller;

use app\common\controller\Api;
use app\common\library\Ems;
use app\common\library\Sms;
use app\common\library\Wx;
use fast\Random;
use think\Validate;
use think\Loader;
use think\Hook;
use think\Db;
use app\common\model\User as Users;
use app\common\model\UserMoney;
use app\common\model\UserWx;
use app\common\model\Store;
use app\common\model\StoreInfo;
use app\common\model\LeaseOrder;
use app\common\model\StoreHd2;
use app\common\model\UserHd2;

/**
 * 会员接口
 */
class User extends Api
{
    protected $noNeedLogin = ['login', 'mobilelogin', 'register','register1', 'resetpwd','wx_login'];
    protected $noNeedRight = '*';

    public function _initialize()
    {
        parent::_initialize();
        $auth = $this->auth;
        //注册成功事件
        Hook::add('user_register_successed', function ($user) use ($auth) {
            $hb = $this->request->post('hb');//是否送红包
            if(!empty($hb)){
                $StoreHd2Res = StoreHd2::getInfo1($auth->md_id,time());//优惠券
                //优惠券存在，并且 领取数量小于 当前设置数量
                if(!empty($StoreHd2Res) && $StoreHd2Res->num1<$StoreHd2Res->num){
                    Db::startTrans();
                    try{
                        $StoreHd2Res->num1++;
                        //领完了，活动终止
                        if($StoreHd2Res->num==$StoreHd2Res->num1){
                            $StoreHd2Res->status = 1;
                        }
                        UserHd2::addHd($user->id,$StoreHd2Res->id,$StoreHd2Res->title,$StoreHd2Res->amount_satisfy,$StoreHd2Res->amount_less,$StoreHd2Res->time2);
                        $StoreHd2Res->save();
                        Db::commit();
                    } catch (\Exception $e) {
                        // 回滚事务
                        Db::rollback();
                    }
                }
            }
        });
    }

    /**
     * 会员中心
     */
    public function index()
    {
        $www_url = config('site.www_url');
        $kftel = config('site.xcx_tel1');
        $user_money = UserMoney::get($this->auth->id);
        $userinfo = $this->auth->getUserinfo();
        $userinfo['freeze_money'] = $user_money['freeze_money'];
        $userinfo['money'] = $user_money['money'];
        $userinfo['mobile'] = hidecard($userinfo['mobile'],2);
        $userinfo['user_id'] = $userinfo['user_id']+12478;
        $userinfo['avatar'] = $www_url.$userinfo['avatar'];
        $userinfo['level'] = $this->auth->level;
        $userinfo['is_md'] = true;
        $userinfo['store_name']='未绑定';
        $userinfo['tel']=$kftel;
        if($this->auth->md_id=='0'){
            $userinfo['is_md'] = false;
            $userinfo['md_list'] = Store::field('id,store_name')->where('status',1)->select();
        }else{
            $userinfo['store_name'] = Store::where('id',$this->auth->md_id)->value('store_name');
        }
        unset($userinfo['username']);
        unset($userinfo['createtime']);
        unset($userinfo['expires_in']);
        unset($userinfo['expiretime']);

        $lease_info['status2']=LeaseOrder::getStatusNum($this->auth->id,2);//待收货个数
        $lease_info['status4']=LeaseOrder::getStatusNum($this->auth->id,[4,5,6]);//待归还个数
        $lease_info['is_open']=false;//隐藏
        $this->success('',['userinfo' => $userinfo,'lease_info'=>$lease_info]);
    }

    //绑定门店
    public function bd_md(){
        $md_id = $this->request->post('md_id');
        if($this->auth->md_id!='0'){
            $this->success('已绑定门店,无需再绑');
        }
        $md_res = Store::get($md_id);
        if(empty($md_res)){
            $this->error('门店信息错误');
        }
        $User=$this->auth->getUser();
        $User->md_id = $md_id;//头像
        $User->save();
        $this->success('绑定成功',['store_name'=>$md_res->store_name]);
    }

    /**
     * 注册会员
     *
     * @param string $username 用户名
     * @param string $password 密码
     * @param string $email    邮箱
     * @param string $mobile   手机号
     * @param string $code   验证码
     */
    public function register()
    {
        if($this->request->isPost()){
            $password = $this->request->request('password');
            $account = $this->request->request('mobile');
            $code = $this->request->request('code');
            $recommend_code = $this->request->post('recommend_code');//邀请人
            $md_id = $this->request->post('md_id');//门店ID
            $data = [
                'mobile'         => $account,
                'password'       => $password,
                'code'           => $code,
            ];

            $validata = Loader::validate('Register');
            if(!$validata->check($data)){
                $this->error(__($validata->getError()));
            }
            $recommend_res = Users::where('recommend_code',$recommend_code)->field('id,md_id')->find();
            if(empty($md_id)){
                //$md_id = isset($recommend_res->md_id)?$recommend_res->md_id:0;
                $md_id = 0;//20210303改为门店ID不跟随推荐人
            }
            $extend = ['recommend_id'=>isset($recommend_res->id)?$recommend_res->id:0,'recommend_code'=>inviteCode($account),'md_id'=>$md_id];
            $extend['nickname'] =$extend['recommend_code'];
            if ($this->auth->register($account, $password, '', $account,$extend)) {
                $data = ['userinfo' => $this->auth->getUserinfo(),'hb_msg'=>'恭喜您被体验现金红包砸中 '];
                $this->success(__('Sign up successful'), $data);
            } else {
                $this->error($this->auth->getError());
            }
        }
    }
    /**
     * 会员登录
     *
     * @param string $account  账号
     * @param string $password 密码
     */
    public function login()
    {
        $account = $this->request->request('account');
        $password = $this->request->request('password');
        if (!$account || !$password) {
            $this->error(__('Invalid parameters'));
        }
        $ret = $this->auth->login($account, $password);
        if ($ret) {
            $data = ['userinfo' => $this->auth->getUserinfo()];
            $this->success(__('Logged in successful'), $data);
        } else {
            $this->error($this->auth->getError());
        }
    }

    /**
     * 会员wx登录
     *
     * @param string $account  账号
     * @param string $password 密码
     */
    public function wx_login()
    {
        $code = $this->request->request('code');
        $iv = $this->request->request('iv');
        $encryptedData = $this->request->request('encryptedData');
        $Wx = new Wx;
        $jscode2session = $Wx::jscode2session($code);
        //不等于1，则返回错误信息
        if($jscode2session['code']!='1'){
            $this->error($jscode2session['msg']);
        }
        //检测是否已经保存过微信,如果是返回登陆信息
        $UserWx1 = UserWx::getOpenid($jscode2session['data']['openid']);
        //存在，直接登陆
        if(!empty($UserWx1)){
            $this->auth->direct($UserWx1->user_id);
        }else{
            $decryptData = $Wx->decryptData( $encryptedData, $iv,$jscode2session['data']['session_key'] );
            //解码失败
            if($decryptData['code']!='1'){
                $this->error('参数错误，请使用帐号密码登陆');
            }

            //检测手机号是否已注册
            $Users =Users::where('mobile',$decryptData['phone'])->find();
            $UserWx = new UserWx;
            //不存在，则注册
            if(empty($Users)){
                $recommend_code = $this->request->post('recommend_code')?:'';//邀请人
                $md_id = $this->request->post('md_id');//门店ID
                $recommend_res = Users::where('recommend_code',$recommend_code)->field('id,md_id')->find();
                if(empty($md_id)){
                   //$md_id = isset($recommend_res->md_id)?$recommend_res->md_id:0;
                    $md_id = 0;//20210303改为不跟随推荐人
                }
                $extend = ['recommend_id'=>isset($recommend_res->id)?$recommend_res->id:0,'recommend_code'=>inviteCode($decryptData['phone']),'md_id'=>$md_id];
                $extend['nickname'] =$extend['recommend_code'];
                //密码设置为当前时间戳的MD5
                $this->auth->register($decryptData['phone'], md5(time()), '', $decryptData['phone'],$extend);
                $UserWx->user_id     = $this->auth->id;
            }else{
                //存在,直接登陆
                $this->auth->direct($Users->id);
                $UserWx->user_id = $Users->id;
            }
            //保存微信信息在返回登陆信息
            $UserWx->openid      = $jscode2session['data']['openid'];//微信当前应用标识符
            $UserWx->session_key = $jscode2session['data']['session_key'];//会话密钥
            $UserWx->unionid     = $jscode2session['data']['unionid'];//微信平台的唯一标识符
            $UserWx->phone       = $decryptData['phone'];//微信手机号
            $UserWx->save();
        }
        $data['userinfo'] = $this->auth->getUserinfo();
        $data['hb_msg'] = '恭喜您被体验现金红包砸中';
        $this->success(__('Logged in successful'), $data);
    }

    /**
     * 注销登录
     */
    public function logout()
    {
        $this->auth->logout();
        $this->success(__('Logout successful'));
    }

    /**
     * 个人头像
     */
    public function up_avatar()
    {
        $Common=new Common;
        $data=$Common->upload1();
        if($data['code']=='0')$this->error($data['msg']);
        //账号注册时需要开启事务,避免出现垃圾数据
        $User=$this->auth->getUser();
        $User->avatar = $data['data']['url'];//头像
        $User->save();
        $this->success($data['msg'], [
            'url' => $data['data']['url']
        ]);
    }
    /**
     * 修改个人信息
     */
    public function profile()
    {
        $nickname = $this->request->post("nickname");
        //账号注册时需要开启事务,避免出现垃圾数据
        $User=$this->auth->getUser();
        $User->nickname = $nickname;//昵称
        $User->save();
        $this->success('修改成功');
    }


    /**
     * 修改密码
     */
    public function changepwd()
    {
        $data = $this->request->only(['oldpassword','newpassword','renewpassword'],'post');
        $validata = Loader::validate('Changepwd');
        if(!$validata->check($data)){
            $this->error(__($validata->getError()));
        }
        $ret = $this->auth->changepwd($data['newpassword'], $data['oldpassword']);
        if ($ret) {
            $this->success(__('Reset password successful'), url('index/member/index'));
        } else {
            $this->error($this->auth->getError());
        }
    }

    //安全中心
    public function safety()
    {
        $data['mobile'] =  hidecard($this->auth->mobile,2);
        $www_url = config('site.www_url');
        $data['avatar'] = $www_url.$this->auth->avatar;
        $this->success('ok',$data);
    }

    /**
     * 重置密码
     *
     * @param string $mobile      手机号
     * @param string $newpassword 新密码
     * @param string $captcha     验证码
     */
    public function resetpwd()
    {
        $mobile = $this->request->request("mobile");
        $newpassword = $this->request->request("password");
        $captcha = $this->request->request("code");
        $data = [
            'mobile'         => $mobile,
            'password'       => $newpassword,
            'code'           => $captcha,
        ];
        $validata = Loader::validate('Resetpwd');
        if(!$validata->check($data)){
            $this->error(__($validata->getError()));
        }
        $user = Users::getByMobile($mobile);
        if (!$user) {
            $this->error(__('User not found'));
        }
        //模拟一次登录
        $this->auth->direct($user->id);
        $ret = $this->auth->changepwd($newpassword, '', true);
        if ($ret) {
            $this->success(__('Reset password successful'));
        } else {
            $this->error($this->auth->getError());
        }
    }
}
