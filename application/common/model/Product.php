<?php
namespace app\common\model;
use think\Model;
use think\Db;
use traits\model\SoftDelete;
/**
 * 产品基本信息-PC端展示
 */
class Product Extends Model
{
    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;
    use SoftDelete;
    protected $deleteTime = 'delete_time';

    public function ps()
    {
        return $this->hasOne('ProductShopping','product_id','id');
    }

    //小程序 产品列表 未写完 未使用
    public static function getList1($map=[],$limit=10){
        return self::wiht('ps')
            ->where($map)
            ->field('id,type_id,product_name,product_img,content')->order('sort_order','desc')
            ->order('sort_order','desc')
            ->order('id','desc')
            ->paginate($limit);
    }


    public static function getList($map=[],$limit=10){
        return self::where($map)->field('id,type_id,product_name,product_img')->order('sort_order','desc')->order('id','desc')->paginate($limit);
    }
    public static function getInfo($map=[]){
        return self::where($map)->field('id,score,type_id,product_name,product_img,content')->find();
    }
}
