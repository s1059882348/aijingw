<?php

namespace app\common\model;

use think\Model;
use think\Db;

/**
 * 会员余额日志模型
 */
class UserMoneyLog Extends Model
{

    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;
    // 追加属性
    protected $append = [
    ];
    protected $insert = ['ip'];
    public $type1 = [1=>'线下充值',2=>'提现冻结',3=>'提现成功',
                     4=>'门店消费',5=>'线上充值',6=>'消费返佣',
        7=>'租赁消费',8=>'租赁退回',9=>'租赁押金退回',10=>'购买商品'
    ];

    protected function setIpAttr()
    {
        return request()->ip();
    }
    protected function getTypeAttr($value)
    {
        return $this->type1[$value];
    }

    public static function add_log($data)
    {
        return UserMoneyLog::create($data, true);
    }
    public function guser()
    {
        return $this->hasOne('User','id','user_id')->field('id,mobile');
    }
    //后台使用
    public function guser1()
    {
        return $this->belongsTo('User', 'user_id', 'id', [], 'LEFT')->setEagerlyType(0);
    }
    //用户资金记录
    public static function getUList($map,$limit=10)
    {
        return self::where($map)->order('id','desc')->paginate($limit);
    }

    //用户充值总额,计算等级使用
    public static function getURechargeSum($uid,$money,$md_id)
    {
        //没有门店,则直接返回
        if(empty($md_id))return 1;
        //门店充值金额
        $m = self::where('user_id',$uid)->where('md_id',$md_id)->where('type','in',[1,5])->sum('affect_money');
        $StoreRm=StoreRm::getInfo($md_id);//门店规则
        $z_money = $m+$money;
        if($z_money>= $StoreRm['recharge_rm'][4]){
            return 4;
        }else if($z_money>= $StoreRm['recharge_rm'][3]){
            return 3;
        }else if($z_money>= $StoreRm['recharge_rm'][2]){
            return 2;
        }else{
            return 1;
        }
    }


    //用户门店充值总额
    public static function getURechargeSum1($uid,$md_id)
    {
        //没有门店,则直接返回
        if(empty($md_id))return 0;
        //门店充值金额
        $m = self::where('user_id',$uid)->where('md_id',$md_id)->where('type','in',[1,5])->sum('affect_money');
        return $m?:0;
    }


    //单位时间内消费金额
    public static function getTimeMoney($uid,$md_id,$time1,$time2)
    {
        $m = self::where('user_id',$uid)
            ->where('md_id',$md_id)
            ->where('type',4)
            ->where('create_time','between',[$time1,$time2])
            ->sum('affect_money');
        return $m?$m:0;
    }


    //推荐用户消费,用于计算 推荐人等级
    public static function getUxfSum($recommend_id,$StoreRm)
    {
        //没有门店,则直接返回
        if(empty($StoreRm))return 1;
        $list = Db::name('user')
            ->alias('u')
            ->join('user_money_log ul','ul.user_id=u.id','left')
            ->field('abs(SUM(ul.affect_money)) sum_affect_money')
            ->where('u.recommend_id',$recommend_id)
            ->where('ul.type',4)
            ->where('ul.md_id',$StoreRm->md_id)
            ->group('ul.`user_id`')
            ->having('sum_affect_money>'.$StoreRm['recharge_rm'][2])
            ->select();
        $c_list  = count($list);//满足条件总人数
        if($c_list>= $StoreRm['recommend_rm'][4]){
            return 4;
        }else if($c_list>= $StoreRm['recommend_rm'][3]){
            return 3;
        }else if($c_list>= $StoreRm['recommend_rm'][2]){
            return 2;
        }else{
            return 1;
        }
    }

    //获取用户获得返佣金额
    public static function getReSum($map)
    {
        //当前只有 消费返佣
        return self::where($map)->where('type',6)->sum('affect_money');
    }

}
