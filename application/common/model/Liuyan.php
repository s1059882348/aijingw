<?php

namespace app\common\model;

use think\Model;

/**
 * 留言
 */
class Liuyan Extends Model
{

    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;
    protected $insert = ['ip'];
    public $status1=[1=>'已处理',0=>'未处理'];
    protected function setIpAttr()
    {
        return request()->ip();
    }
    public function getStatusAttr($value)
    {
        return $this->status1[$value];
    }
}
