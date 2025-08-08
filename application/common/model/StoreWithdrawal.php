<?php

namespace app\common\model;

use think\Model;
use traits\model\SoftDelete;
/**
 * 门店提现记录
 */
class StoreWithdrawal Extends Model
{

    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;
    use SoftDelete;
    protected $deleteTime = 'delete_time';
    protected $insert = ['ip'];
    public $status1 = [1=>'成功',0=>'待审',2=>'失败'];
    protected function setIpAttr()
    {
        return request()->ip();
    }
    public function getStatusAttr($value)
    {
        return $this->status1[$value];
    }
    public function gstore()
    {
        return $this->hasOne('Store','id','md_id')->field('id,store_name');
    }
    public function gbank()
    {
        return $this->hasOne('StoreBank','id','bank_id')->removeOption('soft_delete');
    }
    //提现记录
    public static function getList($map=[],$limit=10)
    {
        return self::where($map)
            ->alias('sw')
            ->join('store_bank sb','sb.id=sw.bank_id','left')
            ->field('sw.id,sw.md_id,sw.money,sw.status,sw.create_time,sb.bank_name,sb.bank_num,sb.bank_type,sb.bank_other')
            ->order('sw.id','desc')
            ->paginate($limit);
    }
}
