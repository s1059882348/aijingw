<?php

namespace app\common\model;
use think\Model;
class SeoLabel extends Model
{
    public static function getList(){
        return self::select();
    }
}