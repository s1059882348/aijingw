<?php

namespace app\common\model;

use think\Model;
use traits\model\SoftDelete;
/**
 * 提现记录
 */
class Withdrawal Extends Model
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
    public function guser()
    {
        return $this->hasOne('User','id','uid')->field('id,mobile');
    }
    public function gbank()
    {
        return $this->hasOne('UserBank','id','bank_id')->removeOption('soft_delete');;
    }
    //用户提现记录
    public static function getUList($map,$limit=10)
    {
        return self::where($map)
            ->field('id,uid,money,status,create_time')
            ->order('id','desc')
            ->paginate($limit);
    }
}
