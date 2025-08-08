<?php
namespace app\common\model;
use think\Model;
use traits\model\SoftDelete;
/**
 * 商品规格信息
 */
class GoodsSpecs Extends Model
{

    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;
    use SoftDelete;
    protected $deleteTime = 'delete_time';

    public function goods()
    {
        //Goods 的id 然后在此表对应的ID
        return $this->hasOne('Goods','id','goods_id');
    }
    //购物车商品信息
    public static function getGwcList($ids){
        return self::alias('gs')
            ->field('g.id,g.goods_title,g.goods_status,g.goods_img,gs.id specs_id,gs.specs_name,gs.specs_img,gs.specs_stock,gs.specs_price')
            ->join('goods g','g.id=gs.goods_id')
            ->where('gs.id','in',$ids)
            ->select();
    }
}
