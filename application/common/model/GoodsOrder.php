<?php
namespace app\common\model;
use think\Model;

use traits\model\SoftDelete;
/**
 * 商品订单信息
 */
class GoodsOrder Extends Model
{
    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;
    use SoftDelete;
    protected $deleteTime = 'delete_time';
    // 0待付款 1已付款 2发货 3已完成 4退货退款 5不退货退款 20废单
    public static $status1 = [0=>'待付款',1=>'已付款',2=>'待收货',3=>'已完成',4=>'退货退款',5=>'不退货退款',20=>'已取消'];
    public static $pay_type1 = [0=>'微信支付',1=>'余额支付'];

    protected $insert = ['ip'];
    protected function setIpAttr()
    {
        return request()->ip();
    }
    protected function getStatusAttr($value)
    {
        if(empty($value) && $value!=0)return $value;
        return self::$status1[$value];
    }
    protected function getPayTypeAttr($value)
    {
        if(empty($value) && $value!=0)return $value;
        return self::$pay_type1[$value];
    }

    public function gother()
    {
        //goods_order_id 的id 然后在此表对应的ID
        return $this->hasOne('GoodsOrderOther','goods_order_id','goods_order_id');
    }
    public function guser()
    {
        //User 的id 然后在此表对应的ID
        return $this->hasOne('User','id','user_id')->field('id,mobile');
    }

    //过期变更状态
    public static function endTime(){
        self::where('create_time','lt',time()-1800)->where('status', 0)->update(['status' => 20]);
    }
    /**
     * 用户订单列表
     *
     * @param $id
     * Date: 2021/1/14
     * Time: 13:29
     */
    public static function getXcxList($user_id,$status,$limit=10){
         $data =  self::alias('go')
            ->where('go.user_id',$user_id)
            ->where('go.status','in',$status)
            ->join('goods_order_other got','got.goods_order_id=go.goods_order_id','left')
            ->field('go.order_num,go.goods_amount,go.status,go.goods_num,go.goods_order_id,go.goods_id,go.specs_id,got.goods_title,got.goods_img,got.price,got.specs_name,got.specs_img')
            ->order('go.goods_order_id','desc')
            ->paginate($limit);
        return $data;
    }

    //小程序订单信息
    public static function getInfo1($id){
        return self::alias('go')
            ->field('go.goods_order_id,go.specs_id,go.goods_id,go.user_id,go.status,go.express_num,go.goods_num,go.goods_amount,go.freight,go.create_time,got.goods_title,got.price,got.specs_name,got.specs_img,got.address_name,got.address_tel,got.address_other')
            ->where('go.goods_order_id',$id)
            ->join('goods_order_other got','got.goods_order_id=go.goods_order_id','left')
            ->find();
    }

    public static function addLog($data=[]){
        $create=self::create([
            'goods_id'         => $data['goods_id'],//商品ID
            'user_id'          => $data['user_id'],//用户ID
            'goods_amount'     => $data['goods_amount'],//合计金额
            'discount_amounts' => $data['goods_amount'],//优惠后金额
            'goods_num' => $data['goods_num'],//订单商品数量
            'freight'          => $data['freight'],//运费
            'order_num'        => $data['order_num'],//订单编号，每个订单不一样
            'pay_order'        => $data['pay_order'],//平台支付订单号，可以一样 多个商品一起付
            'address_id'       => $data['address_id'],//地址ID
            'pay_type'         => $data['pay_type'],//0微信支付1余额支付
            'specs_id'      => $data['specs_id'],//规格ID
        ]);
        GoodsOrderOther::create([
            'goods_order_id' => $create->goods_order_id,//订单ID
            'goods_title'    => $data['goods_title'],//商品名称
            'goods_img'      => $data['goods_img'],//商品缩略图
            'specs_name'     => $data['specs_name'],//规格名称
            'specs_img'      => $data['specs_img'],//规格缩略图
            'price'          => $data['price'],//规格单价
            'address_name'   => $data['address_name'],//收货姓名
            'address_tel'    => $data['address_tel'],//收货手机号
            'address_other'  => $data['address_other'],//收货详细地址
            'goods_history_id'  => $data['goods_history_id'],//当前最新快照ID
        ]);
        return $create->goods_order_id;
    }

    //余额支付
    public static function addLog1($data=[]){
        $create=self::create([
            'goods_id'         => $data['goods_id'],//商品ID
            'user_id'          => $data['user_id'],//用户ID
            'goods_amount'     => $data['goods_amount'],//合计金额
            'discount_amounts' => $data['goods_amount'],//优惠后金额
            'goods_num' => $data['goods_num'],//订单商品数量
            'freight'          => $data['freight'],//运费
            'order_num'        => $data['order_num'],//订单编号，每个订单不一样
            'pay_order'        => $data['pay_order'],//平台支付订单号，可以一样 多个商品一起付
            'address_id'       => $data['address_id'],//地址ID
            'pay_type'         => $data['pay_type'],//0微信支付1余额支付
            'specs_id'      => $data['specs_id'],//规格ID
            'status'      => $data['status'],//支付成功
            'pay_time'      => $data['pay_time'],//支付时间
        ]);
        GoodsOrderOther::create([
            'goods_order_id' => $create->goods_order_id,//订单ID
            'goods_title'    => $data['goods_title'],//商品名称
            'goods_img'      => $data['goods_img'],//商品缩略图
            'specs_name'     => $data['specs_name'],//规格名称
            'specs_img'      => $data['specs_img'],//规格缩略图
            'price'          => $data['price'],//规格单价
            'address_name'   => $data['address_name'],//收货姓名
            'address_tel'    => $data['address_tel'],//收货手机号
            'address_other'  => $data['address_other'],//收货详细地址
            'goods_history_id'  => $data['goods_history_id'],//当前最新快照ID
        ]);
        return $create->goods_order_id;
    }

    //商品支付订单回调
    public static function getHandleList($pay_order){
        return self::field('goods_order_id,goods_id,user_id,goods_num,specs_id')->where('pay_order',$pay_order)->where('status',0)->select();
    }

}
