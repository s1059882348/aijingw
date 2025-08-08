<?php

namespace app\store\controller;

use app\common\behavior\Tx;
use app\common\controller\Store;
use app\common\library\Sms as Smslib;
use app\common\model\SmsGroupRecord;
use app\common\model\StoreMoney;
use app\common\model\User;
use think\Db;
use think\Hook;
use app\common\library\Tncode;
use app\common\library\Tncode1;
use app\common\model\Store as Store1;

/**
 * 手机短信接口
 */
class Sms extends Store
{
    protected $noNeedLogin = '*';
    protected $noNeedRight = '*';
    protected $check_event = ['login','register','resetpwd'];//需要验证码后才发送的事件

    /**
     * 发送验证码
     *
     * @param string $mobile 手机号
     * @param string $event 事件名称
     */
    public function send()
    {
        $mobile = $this->request->request("mobile");
        $event = $this->request->request("event");
        $event = $event ? $event : 'register';
        //需要验证滑动验证码的事件
        if(in_array($event, $this->check_event))
        {
            $captcha_key = $this->request->request("captcha_key");
            if($captcha_key){
                $tn  = new Tncode1;
            }else{
                $tn  = new Tncode;
            }
            $code = $this->request->request("code");
            if(!$tn->check($code,true))$this->error(__('验证码错误'));
        }else{
            //不验证滑动验证码则验证登陆
            //检测是否登录 后面如果要做APP的 新写个不用验证的
            if (!$this->auth->isLogin()) {
                $this->error(__('Please login first'));
            }
            if(!$mobile)$mobile=$this->auth->tel;//获取当前手机号的验证码
        }

        if (!$mobile || !\think\Validate::regex($mobile, "^1\d{10}$")) {
            $this->error(__('手机号不正确'));
        }
        $last = Smslib::get($mobile, $event);
        if ($last && time() - $last['createtime'] < 60) {
            $this->error(__('发送频繁'));
        }
        $ipSendTotal = \app\common\model\Sms::where(['ip' => $this->request->ip()])->whereTime('createtime', '-1 hours')->count();
        if ($ipSendTotal >= 5) {
            $this->error(__('发送频繁'));
        }
        if ($event) {
            $userinfo = Store1::getByTel($mobile);
            if ($event == 'register' && $userinfo) {
                //已被注册
                $this->error(__('已被注册'));
            } elseif (in_array($event, ['changemobile','safe2']) && $userinfo) {
                //被占用
                $this->error(__('已被占用'));
            } elseif (in_array($event, ['changepwd', 'resetpwd','consumption']) && !$userinfo) {
                //未注册
                $this->error(__('未注册'));
            }
        }
        $ret = Smslib::send($mobile, null, $event);
        if ($ret) {
            $this->success(__('发送成功'));
        } else {
            $this->error(__('发送失败，请检查短信配置是否正确'));
        }
    }

    /**
     * 检测验证码
     *
     * @param string $mobile 手机号
     * @param string $event 事件名称
     * @param string $captcha 验证码
     */
    public function check()
    {
        $mobile = $this->request->request("mobile");
        $event = $this->request->request("event");
        $event = $event ? $event : 'register';
        $captcha = $this->request->request("captcha");

        if (!$mobile || !\think\Validate::regex($mobile, "^1\d{10}$")) {
            $this->error(__('手机号不正确'));
        }
        if ($event) {
            $userinfo = User::getByMobile($mobile);
            if ($event == 'register' && $userinfo) {
                //已被注册
                $this->error(__('已被注册'));
            } elseif (in_array($event, ['changemobile']) && $userinfo) {
                //被占用
                $this->error(__('已被占用'));
            } elseif (in_array($event, ['changepwd', 'resetpwd']) && !$userinfo) {
                //未注册
                $this->error(__('未注册'));
            }
        }
        $ret = Smslib::check($mobile, $captcha, $event);
        if ($ret) {
            $this->success(__('成功'));
        } else {
            $this->error(__('验证码不正确'));
        }
    }

    /**
     * 群发短信
     * @return string
     * @throws \Exception
     */
    public function group(){
        $this->assign('curr',14);
        return $this->view->fetch();
    }

    /**
     * 群发短信
     */
    public function sendSmsBatch(){
        if($this->request->isPost()){
            $data  = $this->request->only(['phones','content'],'post');
            if(!$data['phones']){
                $this->error('手机号不能为空');
            }
            if(!$data['content']){
                $this->error('短信内容不能为空');
            }
            $content = "【爱境】".trim($data['content']);
            $phones = explode(',',$data['phones']);
            $mobiles = [];
            foreach($phones as $value){
                if(preg_match("/^1[34578]{1}\d{9}$/", $value)){
                   $mobiles[] = $value;
                }
            }
            if(!$mobiles){
                $this->error('请填写正确手机号格式');
            }
            $count = count($mobiles);
            if($count > 500){
                $this->error('手机号太多');
            }
            $tx = new Tx();
            $mobiles = implode(',',$mobiles);
            $result = $tx::notice($mobiles,$content);
            if($result['result'] != '0')
            {
                $result['description'] = iconv("gb2312//IGNORE","utf-8",$result['description']);
                $this->error($result['description']);
            }else{
                // 启动事务
                Db::startTrans();

                try{
                    $data = [
                        'store_id'=>$this->auth->id,
                        'mobiles'=>$mobiles,
                        'content'=>$content,
                        'times'=>$count,
                        'create_time'=>date('Y-m-d H:i:s'),
                    ];
                    $model = new SmsGroupRecord();
                    $model->save($data);
                    $StoreMoney = StoreMoney::get($this->auth->id);
                    $single_sms_fee = 0.2;
                    $money = $single_sms_fee * $count;
                    StoreMoney::up_money($StoreMoney,-$money,0,8,'群发'.$count.'条短信，扣费'.$money.'元');

                    Db::commit();
                } catch (\Exception $e) {
                    // 回滚事务
                    Db::rollback();
                    $this->error('操作失败');
                }
            }

            $this->success('操作成功',url('store/sms/record'));
        }
    }

    //群发短信记录
    public function record(){
        $this->assign('curr',14);
        return $this->view->fetch();
    }

    //群发短信记录
    public function get_record(){
        $MODEL = new SmsGroupRecord();
        $map['store_id'] = $this->auth->id;
        $limit = $this->request->request('limit');
        $list=$MODEL->getList($map,$limit);
        $this->success('ok','',$list);
    }
}
