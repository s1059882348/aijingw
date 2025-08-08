<?php

namespace app\common\model;

use think\Model;
use traits\model\SoftDelete;
/**
 * 用户收款信息
 */
class UserBank Extends Model
{

    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;
    use SoftDelete;
    protected $deleteTime = 'delete_time';

    public $bank_type_arr = [
        '1' =>  '中国工商银行',
        '2' =>  '中国建设银行',
        '3' =>  '中国银行',
        '4' =>  '交通银行',
        '5' =>  '中国农业银行',
        '6' =>  '招商银行',
        '7' =>  '中国邮政储蓄银行',
        '8' =>  '中国光大银行',
        '9' =>  '中国民生银行',
        '10' =>  '平安银行',
        '11' =>  '浦发银行',
        '12' =>  '中信银行',
        '13' =>  '兴业银行',
        '14' =>  '华夏银行',
        '15' =>  '广发银行',
    ];
    public $bank_type_arr1 = [
        '1' =>  ['name'=>'中国工商银行','jc'=>'ICBC'],
        '2' =>  ['name'=>'中国建设银行','jc'=>'CCB'],
        '3' =>  ['name'=>'中国银行','jc'=>'BOC'],
        '4' =>  ['name'=>'交通银行','jc'=>'COMM'],
        '5' =>  ['name'=>'中国农业银行','jc'=>'ABC'],
        '6' =>  ['name'=>'招商银行','jc'=>'CMB'],
        '7' =>  ['name'=>'中国邮政储蓄银行','jc'=>'PSBC'],
        '8' =>  ['name'=>'中国光大银行','jc'=>'CEB'],
        '9' =>  ['name'=>'中国民生银行','jc'=>'CMBC'],
        '10' =>  ['name'=>'平安银行','jc'=>'SPABANK'],
        '11' =>  ['name'=>'浦发银行','jc'=>'SPDB'],
        '12' =>  ['name'=>'中信银行','jc'=>'CITIC'],
        '13' =>  ['name'=>'兴业银行','jc'=>'CIB'],
        '14' =>  ['name'=>'华夏银行','jc'=>'HXBANK'],
        '15' =>  ['name'=>'广发银行','jc'=>'GDB'],
    ];
    public function getBankTypeAttr($value)
    {
        return $this->bank_type_arr[$value];
    }

    public static function getList($map,$limit=10)
    {
        return self::where($map)->paginate($limit);
    }
    public static function getUList($uid)
    {
        return self::where('user_id',$uid)->select();
    }
}
