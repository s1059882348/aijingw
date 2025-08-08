<?php

namespace app\common\model;

use think\Model;
use traits\model\SoftDelete;
/**
 * 退款记录
 */
class PayReturnLog Extends Model
{

    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;
    use SoftDelete;
    protected $deleteTime = 'delete_time';
    public $status1 = [1=>'成功',0=>'退款处理中',2=>'退款异常',3=>'退款关闭'];

    public function getStatusAttr($value)
    {
        return $this->status1[$value];
    }

    //获取退款中的订单
    public static function getList0(){
        return self::where('status',0)->limit(20)->order('id','asc')->select();
    }
}
