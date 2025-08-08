<?php
namespace app\common\model;
use think\Model;
use traits\model\SoftDelete;
/**
 * 商品类目
 */
class GoodsType Extends Model
{
    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;
    use SoftDelete;
    protected $deleteTime = 'delete_time';

    public static function getKindValue()
    {
        $result = [];
        $data =  self::field('id as kind,type_name')->distinct(true)->select();
        foreach ($data as $m)
        {
            $result[$m['kind']] = $m['type_name'];
        }
        return $result;
    }

}
