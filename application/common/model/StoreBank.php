<?php

namespace app\common\model;

use think\Model;
use traits\model\SoftDelete;
/**
 * 商家银行卡规则
 */
class StoreBank Extends Model
{

    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;
    use SoftDelete;
    protected $deleteTime = 'delete_time';


    //
    public static function getInfo($md_id){
        return self::where('md_id',$md_id)->find();
    }

}
