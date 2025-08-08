<?php

namespace app\common\model;

use think\Model;

/**
 * 门店余额日志模型
 */
class StoreMoneyLog Extends Model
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
        7=>'租赁收入',8=>'短信消费'
    ];

    protected function setIpAttr()
    {
        return request()->ip();
    }
    protected function getTypeAttr($value)
    {
        return $this->type1[$value];
    }
    protected function getCreateTimeAttr($value)
    {
        return date('Y-m-d H:i',$value);
    }
    public static function add_log($data)
    {
        return StoreMoneyLog::create($data, true);
    }
    public function guser()
    {
        return $this->hasOne('User','id','user_id')->field('id,mobile');
    }
    //店面-总数据
    public static function getInfo($map)
    {
        return self::
            where($map)
            ->field("count(`id`) cid,sum(`affect_money`) smoney")
            ->find();
    }

    //店面-资金记录
    public static function getStoreList($map,$limit=10)
    {
        return self::
            alias('uml')
            ->where($map)
            ->field('u.mobile,uml.id,uml.type,uml.affect_money,uml.memo,uml.create_time')
            ->join('user u','u.id=uml.user_id')
            ->order('uml.id','desc')
            ->paginate($limit);
    }

}
