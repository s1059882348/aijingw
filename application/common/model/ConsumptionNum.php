<?php

namespace app\common\model;

use think\Model;

/**
 * 消费档次
 */
class ConsumptionNum Extends Model
{
    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';

    public static function getInfo($md_id){
        $ConsumptionNumRes  = self::find($md_id);
        if(empty($ConsumptionNumRes)){
            $data['md_id'] = $md_id;
            $data['money1'] = 198;
            $data['money2'] = 258;
            $data['money3'] = 398;
            $data['name1'] = '套餐一';
            $data['name2'] = '套餐二';
            $data['name3'] = '套餐三';
            ConsumptionNum::create($data, true);
            $ConsumptionNumRes  = self::find($md_id);
        }
        return $ConsumptionNumRes;
    }

}
