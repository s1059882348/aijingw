<?php

namespace app\common\model;

use think\Model;

class SeoKind extends Model
{
    // 自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';

    // 追加属性
    protected $append = [

    ];


    protected static function init()
    {
        self::afterInsert(function ($row) {

        });
    }


    public static function getKindValue()
    {
        $result = [];
        $data =  self::field('id as kind,name')->distinct(true)->select();
        foreach ($data as $m)
        {
            $result[$m['kind']] = $m['name'];
        }
        return $result;
    }

    public static function getTypeList()
    {
        $result = [];
        $data =  self::where("pid","0")->field('id as kind,name')->distinct(true)->select();
        foreach ($data as $m)
        {
            $result[$m['kind']] = $m['name'];
        }
        return $result;
    }

    public static function getPidArr($pid)
    {
        $str = "kind in(";
        $data =  self::where('pid',$pid)->field('id')->distinct(true)->select();
        $i = 0;
        $str .="$pid";
        foreach($data as $m){
            $str .=" , ";
            $str .=$m['id'];
            $i++;
        }
        $str .= ")";
        return $str;
    }

    /**
     * 返回简称对应的记录
     * @param $jc string 栏目简称
     * @return array|false|\PDOStatement|string|Model
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    public  function getJc($jc){
        return self::where('name_jc',$jc)->where('status',1)->find();
    }
}
