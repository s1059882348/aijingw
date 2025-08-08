<?php

namespace app\common\model;

use think\Model;

/**
 * 会员余额
 */
class UserMoney Extends Model
{

    /**
     * 外层需加事务控制
     * @param $user_money object 余额对象
     * @param $money int 余额变动金额
     * @param $freeze_money int 冻结余额变动金额
     * @param $type int 变动类型
     * @param $memo string 变动原因
     * @param $md_id int 门店ID,门店消费时记录门店ID
     * @param $withdrawal_money int 可提现额度影响金额
     * @param $to_user_id int 关联的用户ID
     * @param $original_price int 原价
     * @param $is_yh1 int 使用那种优惠
     * @param $is_yh int 会员折扣
     * Date: 2020/5/25
     * Time: 15:05
     */
    public static function up_money($user_money,$money,$freeze_money,$type,$memo,$md_id=0,$withdrawal_money=0,$to_user_id=0,$original_price=0,$is_yh=0,$is_yh1=0)
    {
        $data ['user_id']             = $user_money->user_id;
        $data ['type']                = $type;
        $data ['affect_money']        = $money;
        $data ['affect_freeze_money'] = $freeze_money;
        $data ['before']              = $user_money->money;//变更前余额
        $data ['after']               = getFloatValue($user_money->money + $money, 2);//变更后余额
        $data ['freeze_money']        = $user_money->freeze_money;//变更前冻结余额
        $data ['after_freeze_money']  = getFloatValue($user_money->freeze_money + $freeze_money, 2);//变更后冻结余额
        $data ['memo']                = $memo;//备注
        $data ['md_id']               = $md_id;//门店ID

        $data ['is_yh1']               = $is_yh1;//使用那种优惠
        $data ['is_yh']     = $is_yh;
        $data ['original_price'] = $original_price;//原价

        $data ['affect_withdrawal_money'] = $withdrawal_money;//可提现额度影响
        $data ['freeze_withdrawal_money'] = $user_money->withdrawal_money;//变更前提现额度
        $data ['after_withdrawal_money']  = getFloatValue($user_money->withdrawal_money + $withdrawal_money, 2);//变更后提现额度
        $data ['to_user_id']  = $to_user_id;//关联的用户ID
        $user_money->money            = $data ['after'];
        $user_money->freeze_money     = $data ['after_freeze_money'];
        $user_money->withdrawal_money     = $data ['after_withdrawal_money'];
        UserMoneyLog::add_log($data);
        $user_money->save();
    }


    /**
     * 外层需加事务控制  在线支付 增加资金记录,资金不变动
     * @param $user_money object 余额对象
     * @param $money int 余额变动金额
     * @param $freeze_money int 冻结余额变动金额
     * @param $type int 变动类型
     * @param $memo string 变动原因
     * @param $md_id int 门店ID,门店消费时记录门店ID
     * @param $withdrawal_money int 可提现额度影响金额
     * @param $to_user_id int 关联的用户ID
     * @param $original_price int 原价
     * @param $is_yh1 int 使用那种优惠
     * @param $is_yh int 会员折扣
     * Date: 2020/5/25
     * Time: 15:05
     */
    public static function on_line_money($user_money,$money,$freeze_money,$type,$memo,$md_id=0,$withdrawal_money=0,$to_user_id=0,$original_price=0,$is_yh=0,$is_yh1=0)
    {
        $data ['user_id']             = $user_money->user_id;
        $data ['type']                = $type;
        $data ['affect_money']        = $money;
        $data ['affect_freeze_money'] = $freeze_money;
        $data ['before']              = $user_money->money;//变更前余额
        $data ['after']               = $user_money->money;//变更后余额
        $data ['freeze_money']        = $user_money->freeze_money;//变更前冻结余额
        $data ['after_freeze_money']  = $user_money->freeze_money;//变更后冻结余额
        $data ['memo']                = $memo;//备注
        $data ['md_id']               = $md_id;//门店ID

        $data ['is_yh1']               = $is_yh1;//使用那种优惠
        $data ['is_yh']     = $is_yh;
        $data ['original_price'] = $original_price;//原价

        $data ['affect_withdrawal_money'] = $withdrawal_money;//可提现额度影响
        $data ['freeze_withdrawal_money'] = $user_money->withdrawal_money;//变更前提现额度
        $data ['after_withdrawal_money']  = $user_money->withdrawal_money;//变更后提现额度
        $data ['to_user_id']  = $to_user_id;//关联的用户ID
        UserMoneyLog::add_log($data);
    }


    /**
     * 外层需加事务控制  手动写入记录时使用
     * @param $user_money object 余额对象
     * @param $money int 余额变动金额
     * @param $freeze_money int 冻结余额变动金额
     * @param $type int 变动类型
     * @param $memo string 变动原因
     * @param $md_id int 门店ID,门店消费时记录门店ID
     * @param $withdrawal_money int 可提现额度影响金额
     * @param $to_user_id int 关联的用户ID
     * Date: 2020/5/25
     * Time: 15:05
     */
    public static function up_money1($user_money,$money,$freeze_money,$type,$memo,$md_id=0,$withdrawal_money=0,$to_user_id=0)
    {
        $data ['user_id']             = $user_money->user_id;
        $data ['type']                = $type;
        $data ['affect_money']        = $money;
        $data ['affect_freeze_money'] = $freeze_money;
        $data ['before']              = $user_money->money;//变更前余额
        $data ['after']               = getFloatValue($user_money->money + $money, 2);//变更后余额
        $data ['freeze_money']        = $user_money->freeze_money;//变更前冻结余额
        $data ['after_freeze_money']  = getFloatValue($user_money->freeze_money + $freeze_money, 2);//变更后冻结余额
        $data ['memo']                = $memo;//备注
        $data ['md_id']               = $md_id;//门店ID

        $data ['ip']                = $user_money->ip;//
        $data ['create_time']                = $user_money->times;//
        $data ['is_true']                = 1;//

        $data ['affect_withdrawal_money'] = $withdrawal_money;//可提现额度影响
        $data ['freeze_withdrawal_money'] = $user_money->withdrawal_money;//变更前提现额度
        $data ['after_withdrawal_money']  = getFloatValue($user_money->withdrawal_money + $withdrawal_money, 2);//变更后提现额度
        $data ['to_user_id']  = $to_user_id;//关联的用户ID
        $user_money->money            = $data ['after'];
        $user_money->freeze_money     = $data ['after_freeze_money'];
        $user_money->withdrawal_money     = $data ['after_withdrawal_money'];
        UserMoneyLog::add_log($data);
        unset($user_money->ip);
        unset($user_money->times);
        $user_money->save();
    }
}
