<?php
namespace app\common\model;
use think\Model;

use traits\model\SoftDelete;
/**
 * 商品信息
 */
class Goods Extends Model
{
    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;
    use SoftDelete;
    protected $deleteTime = 'delete_time';
    protected $goods_status1 = [1=>'上架',2=>'下架'];

    protected function getGoodsStatusAttr($value)
    {
        if(empty($value))return $value;
        return $this->goods_status1[$value];
    }
    public function gspecs()
    {
        return $this->hasMany('GoodsSpecs','goods_id','id')->field('id,goods_id,specs_stock,sales_volume,specs_name,specs_img,specs_price');
    }
    public function gother()
    {
        return $this->hasOne('GoodsOther','goods_id','id');
    }

    //小程序商品列表
    public static function getList($map=[],$limit=10){
        return self::where('goods_status',1)
            ->where($map)
            ->field('id,goods_title,goods_img,price,sales_volume')
            ->order('sort_order','desc')
            ->order('id','desc')
            ->paginate($limit);
    }

    public static function getInfo($id){
        return self::with('gspecs,gother')
            ->where('goods_status',1)
            ->find($id);
    }
}
