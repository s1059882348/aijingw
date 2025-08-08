<?php

namespace app\api\controller;

use app\common\controller\Api;
use app\common\model\User;
use app\common\model\UserMoneyLog;
use app\common\model\StoreRm;
/**
 * 推广
 */
class Rem extends Api
{

    //如果$noNeedLogin为空表示所有接口都需要登录才能请求
    //如果$noNeedRight为空表示所有接口都需要验证权限才能请求
    //如果接口已经设置无需登录,那也就无需鉴权了
    //
    // 无需登录的接口,*表示全部
    protected $noNeedLogin = ['rem_info'];
    // 无需鉴权的接口,*表示全部
    protected $noNeedRight = '*';

    /**
     * 推广页面
     */
    public function rem_info()
    {
        $data=[];
        $date1 = strtotime(date("Y-m-01"));//月初
        $date2 = strtotime(date("Y-m-t"));//月末
        //$data['rem_count'] = User::where('recommend_id',$this->auth->id)->count('id');//获取总人数
        $rem_yeji_sum = User::alias('u')
            ->join('wawa_user_money_log ml','ml.user_id = u.id','left')
            ->where('u.recommend_id',$this->auth->id)
            ->where('ml.type',4)
            ->sum('ml.affect_money');//获取总业绩
        $rem_yeji_sum1 = User::alias('u')
            ->join('wawa_user_money_log ml','ml.user_id = u.id','left')
            ->where('u.recommend_id',$this->auth->id)
            ->where('ml.type',4)
            ->where('ml.create_time','between',[$date1,$date2])
            ->sum('ml.affect_money');//获取当月业绩
        $data['rem_yeji_sum'] = $rem_yeji_sum?abs($rem_yeji_sum):0;
        $data['rem_yeji_sum1'] = $rem_yeji_sum1?abs($rem_yeji_sum1):0;
        $data['rem_count1'] = User::where('recommend_id',$this->auth->id)
            ->where('createtime','between',[$date1,$date2])->count('id');//获取本月总人数
        $data['rem_money_sum']  =   UserMoneyLog::getReSum(['user_id'=>$this->auth->id]);//获取总收益
        $data['rem_money_sum1']  =   UserMoneyLog::getReSum(['user_id'=>$this->auth->id,'create_time'=>['between',[$date1,$date2]]]);//获取本月收益
        $data['rem_code']  =   config('site.api_url').'/register?code='.$this->auth->recommend_code;//推广地址
        $this->success('ok', $data);
    }

    /**
     * 推广列表
     */
    public function rem_list()
    {
        $list = User::get_rem_list($this->auth->id);//获取总人数
        $d = [];
        $www_url = config('site.www_url');
        foreach ($list as $key=>$value){
            $d[$key]['id']     = $value['id'];
            if(!filter_var($value ['avatar'], FILTER_VALIDATE_URL)){
                $d[$key]['avatar'] = $www_url.$value ['avatar'];
            }else{
                $d[$key]['avatar'] = $value['avatar'];//头像
            }
            $d[$key]['name']   = $value['nickname'];//昵称
            $d[$key]['mobile'] = hidecard($value['mobile'], 2);//手机号
            $d[$key]['date']   = date('Y.m.d', $value['createtime']);//冻结余额影响数量
            unset($list[$key]);
        }
        $data['list'] = $d;
        $data['total'] = $list->total();
        $data['current_page'] = $list->currentPage();
        $data['last_page'] = $list->lastPage();
        $this->success('ok', $data);
    }

    public function get_guize(){
        $rmRes  = StoreRm::getInfo($this->auth->md_id);

        $this->success('ok', ['discount_rm'=>$rmRes->discount_rm,'rebate_rm'=>$rmRes->rebate_rm,'recharge_rm'=>$rmRes->recharge_rm,'recommend_rm'=>$rmRes->recommend_rm]);
    }
}
