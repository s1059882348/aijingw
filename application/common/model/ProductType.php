<?php
namespace app\common\model;
use think\Model;
use think\Db;
use traits\model\SoftDelete;
/**
 * 产品分类信息-PC端展示
 */
class ProductType Extends Model
{
    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;
    use SoftDelete;
    protected $deleteTime = 'delete_time';


}
