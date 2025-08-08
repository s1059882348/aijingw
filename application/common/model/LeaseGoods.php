<?php
namespace app\common\model;
use think\Model;
use traits\model\SoftDelete;
/**
 * 租赁商品信息
 */
class LeaseGoods Extends Model
{
    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;
    use SoftDelete;
    protected $deleteTime = 'delete_time';
    protected $goods_status1 = [1=>'上架',2=>'下架'];
    public static $deposit1 = '3999.00';//默认押金
    public static $day_list = [3,5,7,10,15];//默认租赁天数
    public static $min_day = 3;//最低天数

    public function gstore()
    {
        return $this->hasOne('Store','id','store_id')->field('id,store_name');
    }

    protected function getGoodsStatusAttr($value)
    {
        if(empty($value))return $value;
        return $this->goods_status1[$value];
    }
    //商品列表 商家中心使用
    public static function getList($map,$limit=10)
    {
        return self::where($map)
            ->field('id,goods_name,goods_img,price,price_load,sales_volume,price_all,goods_status')
            ->order('id','desc')
            ->paginate($limit);
    }
    //商品列表 门店详情小程序
    public static function getList1($map,$limit=10)
    {
        return self::where($map)
            ->where('goods_status',1)
            ->field('id,goods_name,goods_img,price,price_load,sales_volume,price_all')
            ->order('id','desc')
            ->limit($limit)
            ->select();
    }
    //商品列表 商品信息
    public static function getInfo($id)
    {
        return self::alias('lg')
            ->where('lg.id',$id)
            ->where('lg.goods_status',1)
            ->join('store s','s.id = lg.store_id','left')
            ->join('lease_other lo','lo.lease_id = lg.id','left')
            ->field('s.store_name,lg.goods_tel,lg.goods_deposit,lg.store_id,lo.content,lg.id,lg.goods_name,lg.goods_img,lg.price,lg.price_load,lg.sales_volume,lg.price_all')
            ->order('lg.id','desc')
            ->find();
    }
    //小程序所有租赁商品列表
    public static function getLeaseGoodsList($limit=10){
        return self::alias('lg')
            ->where('lg.goods_status',1)
            ->join('store s','s.id = lg.store_id','left')
            ->field('s.store_name,lg.store_id,lg.id,lg.goods_name,lg.goods_img,lg.price,lg.price_load,lg.sales_volume,lg.price_all')
            ->order('lg.id','desc')
            ->paginate($limit);
    }
}
