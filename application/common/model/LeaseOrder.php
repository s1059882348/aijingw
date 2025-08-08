<?php
namespace app\common\model;
use think\Model;
use traits\model\SoftDelete;
/**
 * 租赁订单表
 */
class LeaseOrder Extends Model
{
    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;
    use SoftDelete;
    protected $deleteTime = 'delete_time';
    protected $insert = ['ip'];
    //订单状态
    public static $status1 = [1=>'已付款-待发货',0=>'待付款',2=>'通过-发货中',
                              3=>'不通过',4=>'使用中',5=>'提交归还-待审核',6=>'已逾期-待归还'
        ,7=>'退回押金中',8=>'退款失败'
        ,10=>'已完成',20=>'已取消'];
    protected function setIpAttr()
    {
        return request()->ip();
    }

    public static function getOrderInfo($order){
        return self::where('order_num',$order)->find();
    }
    //过期变更状态
    public static function endTime(){
        self::where('create_time','lt',time()-1800)->where('status', 0)->update(['status' => 20]);
    }

    /**
     * 添加租赁订单
     *
     * @param $lease_id string 租赁商品ID
     * @param $user_id int 用户ID
     * @param $lease_deposit double 租赁押金
     * @param $lease_amount double 租赁合计金额(初始总金额)
     * @param $lease_day int 租赁天数(初始)
     * @param $order_num string 订单编号
     * @param $freight int 运费
     * @param $address_id int 地址ID
     * @param $LeaseGoodsInfo object 租赁商品信息
     * Date: 2021/1/12
     * Time: 16:36
     */
    public static function addOrder($lease_id,$user_id,$lease_deposit,$lease_amount,$lease_day,$order_num,$freight,$address_id,$LeaseGoodsInfo){
        self::where('user_id', $user_id)->where('status', 0)->update(['status' => 20]);
        $create=self::create([
            'lease_id'      => $lease_id,//租赁商品ID
            'user_id'       => $user_id,//用户ID
            'freight'       => $freight,//运费
            'address_id'    => $address_id,//地址ID
            'lease_deposit' => $lease_deposit,//租赁押金
            'lease_amount'  => $lease_amount,// 租赁金额(初始总金额)
            'lease_amounts' => $lease_amount,// 租赁金额(当前)
            'lease_day'     => $lease_day,// 租赁天数(当前)
            'lease_days'    => $lease_day,// 租赁天数(当前)
            'store_id'    => $LeaseGoodsInfo['store_id'],// 门店ID
            'order_num'     => $order_num
        ]);
        LeaseOrderOther::addLog($create->lease_order_id,$LeaseGoodsInfo['goods_name'],$LeaseGoodsInfo['goods_img'],$LeaseGoodsInfo['price'],$LeaseGoodsInfo['price_all']);
        return $create->lease_order_id;
    }

    /**
     * 余额支付
     *
     * @param $lease_id string 租赁商品ID
     * @param $user_id int 用户ID
     * @param $lease_deposit double 租赁押金
     * @param $lease_amount double 租赁合计金额(初始总金额)
     * @param $lease_day int 租赁天数(初始)
     * @param $freight int 运费
     * @param $address_id int 地址ID
     * @param $LeaseGoodsInfo object 租赁商品信息
     * Date: 2021/1/15
     * Time: 16:34
     * Author: 谢志安
     */
    public static function addOrder1($lease_id,$user_id,$lease_deposit,$lease_amount,$lease_day,$freight,$address_id,$LeaseGoodsInfo){
        self::where('user_id', $user_id)->where('status', 0)->update(['status' => 20]);
        $create=self::create([
            'lease_id'      => $lease_id,//租赁商品ID
            'user_id'       => $user_id,//用户ID
            'freight'       => $freight,//运费
            'address_id'    => $address_id,//地址ID
            'lease_deposit' => $lease_deposit,//租赁押金
            'lease_amount'  => $lease_amount,// 租赁金额(初始总金额)
            'lease_amounts' => $lease_amount,// 租赁金额(当前)
            'lease_day'     => $lease_day,// 租赁天数(当前)
            'lease_days'    => $lease_day,// 租赁天数(当前)
            'store_id'      => $LeaseGoodsInfo['store_id'],// 门店ID
            'status'        => 1,// 已支付
            'pay_type'      => 1
        ]);
        LeaseOrderOther::addLog($create->lease_order_id,$LeaseGoodsInfo['goods_name'],$LeaseGoodsInfo['goods_img'],$LeaseGoodsInfo['price'],$LeaseGoodsInfo['price_all']);
        return $create->lease_order_id;
    }

    /**
     * 订单列表
     *
     * @param $map
     * @param $limit
     * @return array|false|\PDOStatement|string|\think\Collection
     */
    public static function getList($map,$limit)
    {
        $where = ['lo.lease_order_id'=>['gt',0]];
        if($map['store_id']){
            $where['lg.store_id'] = $map['store_id'];
        }
        if($map['keyword_type'] == 1){
            if(!empty($map['time1'])){
                $where['lo.create_time'] = ['egt',strtotime($map['time1'])];
            }
            if(!empty($map['time2'])){
                $where['lo.create_time'] = ['lt',strtotime('+1 day',strtotime($map['time2']))];
            }
        }else{
            if($map['keyword']){
                if($map['keyword_type'] == 2){
                    $where['lo.order_num'] = ['like','%'.$map['keyword'].'%'];
                }
                if($map['keyword_type'] == 3){
                    $where['u.username'] = ['like','%'.$map['keyword'].'%'];
                }
            }
        }
        if($map['status'] != -1){
            $where['lo.status'] = $map['status'];
        }
        $data =  self::alias('lo')
            ->where($where)
            ->join('lease_goods lg','lg.id = lo.lease_id','left')
            ->join('user u','u.id = lo.user_id','left')
            ->field('lo.*,u.username,u.nickname')
            ->order('lo.lease_order_id','desc')
            ->limit($limit)
            ->paginate($limit);
        $new_data = [];
        if($data){
            $new_data = $data;
            foreach($data as $key=>$value){
                $new_data[$key]['status_name'] = self::$status1[$value['status']];
                $new_data[$key]['create_time_date'] = date('Y-m-d H:i:s',$value['create_time']);
            }
        }
        return $new_data;
    }

    /**
     * 用户订单列表
     *
     * @param $id
     * Date: 2021/1/14
     * Time: 13:29
     */
    public static function getXcxList($user_id,$status,$limit=10){
        return $data =  self::alias('lo')
            ->where('lo.user_id',$user_id)
            ->where('lo.status','in',$status)
            ->join('lease_order_other lot','lot.lease_order_id=lo.lease_order_id','left')
            ->field('lot.goods_name,lo.create_time,lo.status,lo.lease_order_id,lo.lease_id,lo.lease_deposit,lo.lease_amounts,lo.time_start,lo.time_end,lo.order_num,lo.express_num')
            ->order('lo.lease_order_id','desc')
            ->paginate($limit);
    }
    public function getInfo($id){
        return $this->alias('lo')
            ->field('a.name address_name,a.tel address_tel,a.city_id,a.other address_other,lo.store_id,lot.goods_name,lot.goods_img,lot.price,u.mobile,lo.overdue_amount,lo.lease_order_id,lo.lease_id,lo.lease_deposit,lo.lease_amounts,lo.freight,lo.lease_days,lo.status,lo.time_start,lo.time_end,lo.create_time,lo.order_num,lo.express_num')
            ->where('lo.lease_order_id',$id)
            ->join('lease_order_other lot','lot.lease_order_id=lo.lease_order_id','left')
            ->join('user u','u.id=lo.user_id','left')
            ->join('user_address a','a.id=lo.address_id','left')
            ->find();
    }
    //小程序订单信息
    public static function getInfo1($id){
        return self::alias('lo')
            ->field('s.store_name,lo.store_id,lo.lease_order_id,lo.lease_id,lo.user_id,lo.lease_deposit,lo.lease_amounts,lo.freight,lo.lease_days,lo.status,lo.time_start,lo.time_end,lo.create_time,lo.order_num,lo.express_num,a.name,a.tel,a.city_id,a.other,lot.goods_name,lot.goods_img,lot.price')
            ->where('lo.lease_order_id',$id)
            ->join('lease_order_other lot','lot.lease_order_id=lo.lease_order_id','left')
            ->join('store s','s.id=lo.store_id','left')
            ->join('user_address a','a.id=lo.address_id','left')
            ->find();
    }
    //小程序用户中心获取 状态个数
    public static function getStatusNum($uid,$status)
    {
        return self::where('user_id',$uid)
            ->where('status','in',$status)
            ->count('lease_order_id');
    }
}
