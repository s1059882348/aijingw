<?php

namespace app\common\model;
use think\Model;

/**
 * 短息群发记录
 * @copyright
 * @author suyi
 * @since 2021/1/22
 */
class SmsGroupRecord Extends Model
{


    //记录列表
    public static function getList($map,$limit=10)
    {
        return self::where($map)
            ->field('*')
            ->order('id','desc')
            ->paginate($limit);
    }


}