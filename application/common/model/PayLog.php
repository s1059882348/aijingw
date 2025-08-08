<?php

namespace app\common\model;

use think\Model;
use traits\model\SoftDelete;
/**
 * 订单记录
 */
class PayLog Extends Model
{

    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;
    use SoftDelete;
    protected $deleteTime = 'delete_time';
    protected $insert = ['ip'];
    public $status1 = [1=>'成功',0=>'未支付',2=>'失败'];
    protected function setIpAttr()
    {
        return request()->ip();
    }
    public function getStatusAttr($value)
    {
        return $this->status1[$value];
    }
    public function guser()
    {
        return $this->hasOne('User','id','uid')->field('id,mobile');
    }
    //用户充值记录
    public static function getUList($map,$limit=10)
    {
        return self::where($map)
            ->order('id','desc')
            ->field('id,uid,orderid,money,status,types,create_time')
            ->paginate($limit);
    }
    //订单号查询
    public static function getOrder($order)
    {
        return self::where('orderid',$order)->find();
    }
}
