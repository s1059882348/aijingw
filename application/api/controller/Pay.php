<?php

namespace app\api\controller;

use app\common\controller\Api;
use app\common\model\GoodsHistory;
use app\common\model\GoodsOrder;
use app\common\model\GoodsShoppingCart;
use app\common\model\GoodsSpecs;
use app\common\model\LeaseGoods;
use app\common\model\PayLog;
use app\common\model\PayReturnLog;
use app\common\model\UserMoney;
use app\common\model\UserMoneyLog;
use app\common\model\UserMsg;
use app\common\model\User;
use app\common\model\LeaseOrder;
use app\common\model\LeaseOrderOther;
use app\common\model\UserAddress;
use app\common\model\RechargeXx as Recharge;
use addons\epay\library\Service as PayService;
use Yansongda\Pay\Pay as Pays;
use app\common\library\Wx;
use app\common\library\Pay as Pay1;
use think\Loader;
use think\Db;

use app\common\model\StoreRm;
use app\common\model\Store as StoreM;
use app\common\model\UserHd2;
use app\common\model\StoreMoney;


use app\common\model\Goods;
use app\common\model\City;

/**
 * Class Agreement
 * @package app\index\controller
 */
class Pay extends Api
{

    protected $noNeedLogin = ['wx_notifyx','wx_tk_notifyx'];
    protected $noNeedRight = '*';
    protected $layout = '';
    protected $pay_type = [
        '微信支付','支付宝'
    ];

    public function _initialize()
    {
        parent::_initialize();
    }
    /**
     * 订单号
     * 日期:2019/5/8 16:57
     */
    private function orderid($uid,$type=1){
        return Pay1::orderid($uid,$type);
    }

    public function wx_pay()
    {
        //检测是否已经保存过微信,如果是返回登陆信息
        $code = $this->request->request('code');
        $money = $this->request->request('money');
        $pay_type = $this->request->request('pay_type')?:0;
        $request_data['money'] = $money;
        $request_data['pay_type'] = $pay_type;
        //log_new($request_data);
        $validata = Loader::validate('Pay');
        if(!$validata->check($request_data)){
            $this->error($validata->getError());
        }
        $Wx = new Wx;
        $jscode2session = $Wx::jscode2session($code);

        //不等于1，则返回错误信息
        if($jscode2session['code']!='1'){
            $this->error($jscode2session['msg']);
        }
        $Openid = $jscode2session['data']['openid'];
        $params = [
            'amount'=>$money,
            'orderid'=> $this->orderid($this->auth->id,$pay_type),
            'type'=>"wechat",
            'title'=>"爱境",
            'notifyurl'=>"https://api.aijingw.com/wx_notifyx",
            'method'=>"miniapp",
            'openid'=>$Openid
        ];
        $PayLog = new PayLog;
        $PayLog->uid = $this->auth->id;
        $PayLog->orderid = $params['orderid'];
        $PayLog->money = $money;
        $PayLog->pay_type = $pay_type;
        //未做金额验证，后面加上
        //租赁订单
        if($pay_type==2){
            $this->ac_lease_order($PayLog);
        }elseif ($pay_type==4){
            //租赁订单再次支付
            $this->ac_lease_order1($PayLog);
        }elseif ($pay_type==10){
            //商城订单支付
            $this->ac_goods_order($PayLog);
        }elseif ($pay_type==11){
            //商城订单再次支付
            $this->ac_goods_order1($PayLog);
        }else{
            $PayLog->save();
        }
        $this->success('OK',json_decode(PayService::submitOrder($params)));
    }
    private function ac_goods_order($PayLog){
        $address_id = $this->request->request('address_id');//地址ID
        $goods_info_arr = $this->request->request('goods_info_arr');//商品信息
        $amount_sum = $this->request->request('amount_sum')?:0;//订单商品金额
        $freight = $this->request->request('freight')?:0;//运费 未做验证
        $shopping_cart = $this->request->request('shopping_cart')?:0;//是否是购物车
        if(empty($goods_info_arr)){
            $this->error('商品信息错误');
        }
        $goods_info_obj = json_decode(htmlspecialchars_decode($goods_info_arr));//商品信息转JSON
        if(empty($address_id)){
            $UserAddressRes = UserAddress::getdefault($this->auth->id);
        }else{
            $UserAddressRes = UserAddress::get($address_id);
        }
        //验证
        if(empty($UserAddressRes) || $UserAddressRes->user_id !=$this->auth->id){
            $this->error('地址信息错误');
        }
        $goods_ids = [];//取出商品信息-进行对比 总价是否正确 数量是否充足
        $goods_arr = [];//检测商品数量
        $GoodsShoppingCartArr = [];//购物车信息
        foreach ($goods_info_obj as $g_info_key=>$g_info_value){
            if(!filter_var($g_info_value->specs_id, FILTER_VALIDATE_INT)){
                $this->error('商品信息错误');
            }
            if(!filter_var($g_info_value->num, FILTER_VALIDATE_INT)){
                $this->error('商品信息错误');
            }
            $goods_ids[] = $g_info_value->specs_id;
            $goods_arr[$g_info_value->specs_id] = $g_info_value->num;
            $GoodsShoppingCartArr[$g_info_value->specs_id] = ['num'=>1,'is_remove'=>true];
        }
        $list = GoodsSpecs::getGwcList($goods_ids);
        $amount_sum1 = 0;//计算出来的价格
        foreach ($list as $key1=>$value1){
            if($value1['goods_status']!='1'){
                $this->error('提交订单内有下架商品');
            }
            if($goods_arr[$value1['specs_id']]>$value1['specs_stock']){
                $this->error('提交订单内有商品库存不足');
            }
            $goods_history_id = GoodsHistory::where('goods_id',$value1['id'])->order('id','desc')->value('id');
            $amount_sum1 += ($value1['specs_price']*$goods_arr[$value1['specs_id']]);
            $list[$key1]['goods_history_id'] = $goods_history_id?:'0';//商品快照ID
        }
        //计算出来的价格比提交的大 或者 2个价格不相等
        if($amount_sum1>$amount_sum || $amount_sum1!=$amount_sum){
            $this->error('订单价格有误,请返回上一页');
        }
        //验证end
        $address_city=City::where('city_id',$UserAddressRes['city_id'])->value('city_name');
        // 启动事务
        Db::startTrans();
        try{
            foreach ($list as $key2=>$value2){
                $order = time().$this->auth->id.mt_rand(100,999);
                $heji_amount = getFloatValue($value2['specs_price']*$goods_arr[$value2['specs_id']],2);
                $addLogData = [
                    'goods_id' => $value2['id'],//商品ID
                    'user_id' => $this->auth->id,//用户ID
                    'goods_amount' => $heji_amount,//合计金额
                    'discount_amounts' => $heji_amount,//优惠后金额
                    'goods_num' => $goods_arr[$value2['specs_id']],//订单商品数量
                    'freight' => 0,//运费
                    'order_num' => $order,//订单编号，每个订单不一样
                    'pay_order' => $PayLog->orderid,//平台支付订单号，可以一样 多个商品一起付
                    'address_id' => $address_id,//地址ID
                    'pay_type' => 0,//0微信支付1余额支付
                    'specs_id' => $value2['specs_id'],//规格ID

                    'goods_title' => $value2['goods_title'],//商品名称
                    'goods_img' => $value2['goods_img'],//商品缩略图
                    'specs_name' => $value2['specs_name'],//规格名称
                    'specs_img' => $value2['specs_img'],//规格缩略图
                    'price' => $value2['specs_price'],//规格单价
                    'address_name' => $UserAddressRes->name,//收货姓名
                    'address_tel' => $UserAddressRes->tel,//收货手机号
                    'address_other' => $address_city.$UserAddressRes->other,//收货详细地址
                    'goods_history_id' => $value2['goods_history_id'],//收货姓名
                ];
                //添加商品订单
                GoodsOrder::addLog($addLogData);
            }
            $PayLog->save();
            // 提交事务
            Db::commit();
        } catch (\Exception $e) {
            // 回滚事务
            Db::rollback();
            $this->error('服务器繁忙');
        }
        //删除对应的购物车
        if($shopping_cart==1){
            GoodsShoppingCart::addArr($this->auth->id,$GoodsShoppingCartArr);
        }
    }

    private function ac_goods_order1($PayLog){
        $goods_order_id = $this->request->request('goods_order_id');//订单ID
        $GoodsOrder= new GoodsOrder;
        $GoodsOrderInfo = $GoodsOrder->get($goods_order_id);
        if(empty($GoodsOrderInfo) || $GoodsOrderInfo->user_id != $this->auth->id){
            $this->error('参数错误');
        }
        if($GoodsOrderInfo->status!=0){
            $this->error('订单必须为待支付状态');
        }
        //提交的金额 不等于 押金+运费+订单金额 返回错误信息
        if($PayLog->money != getFloatValue($GoodsOrderInfo->goods_amount+$GoodsOrderInfo->freight,2)){
            $this->error('重新支付订单金额不正确');
        }
        //验证end
        // 启动事务
        Db::startTrans();
        try{
            $GoodsOrderInfo->pay_order = $PayLog->orderid;
            $GoodsOrderInfo->save();
            $PayLog->save();
            // 提交事务
            Db::commit();
        } catch (\Exception $e) {
            // 回滚事务
            Db::rollback();
            $this->error('服务器繁忙');
        }
    }

    private function ac_lease_order($PayLog){
        $address_id = $this->request->request('address_id');//地址ID
        $lease_deposit = $this->request->request('lease_deposit')?:0;//支付押金
        $lease_id = $this->request->request('lease_id')?:0;//租赁商品ID
        $lease_day = $this->request->request('lease_day')?:3;//租赁天数
        $freight = $this->request->request('freight')?:0;//运费 未做验证
        $lease_amount = $this->request->request('lease_amount')?:0;//租赁金额
        if(empty($address_id)){
            $UserAddressRes = UserAddress::getdefault($this->auth->id);
            if(!empty($UserAddressRes)){
                $address_id=$UserAddressRes->id;
            }
        }else{
            $UserAddressRes = UserAddress::get($address_id);
        }
        //验证
        if(empty($UserAddressRes) || $UserAddressRes->user_id !=$this->auth->id){
            $this->error('地址信息错误');
        }
        $LeaseGoods= new LeaseGoods;
        $LeaseGoodsInfo = $LeaseGoods->getInfo($lease_id);
        $deposit=$LeaseGoodsInfo->goods_deposit;
        if($lease_deposit!=$deposit){
            $this->error('押金金额验证错误');
        }
        $min_day = LeaseGoods::$min_day;
        if($lease_day < $min_day){
            $this->error("租赁天数不能小于{$min_day}天");
        }
        if($lease_amount!=getFloatValue($LeaseGoodsInfo->price*$lease_day,2)){
            $this->error('租赁金额验证错误');
        }
        //验证end
        // 启动事务
        Db::startTrans();
        try{
            //添加租赁订单
            LeaseOrder::addOrder($lease_id,$this->auth->id,$lease_deposit,$lease_amount,$lease_day,$PayLog->orderid,$freight,$address_id,$LeaseGoodsInfo);
            $PayLog->save();
            // 提交事务
            Db::commit();
        } catch (\Exception $e) {
            // 回滚事务
            Db::rollback();
            $this->error('服务器繁忙');
        }
    }

    private function ac_lease_order1($PayLog){
        $lease_order_id = $this->request->request('lease_order_id');//订单ID
        $LeaseOrder= new LeaseOrder;
        $LeaseOrderInfo = $LeaseOrder->get($lease_order_id);
        if(empty($LeaseOrderInfo) || $LeaseOrderInfo->user_id != $this->auth->id){
            $this->error('参数错误');
        }
        if($LeaseOrderInfo->status!=0){
            $this->error('订单必须为待支付状态');
        }
        //提交的金额 不等于 押金+运费+订单金额 返回错误信息
        if($PayLog->money != getFloatValue($LeaseOrderInfo->lease_deposit+$LeaseOrderInfo->freight+$LeaseOrderInfo->lease_amounts,2)){
            $this->error('重新支付订单金额不正确');
        }
        //验证end
        // 启动事务
        Db::startTrans();
        try{
            $LeaseOrderInfo->order_num = $PayLog->orderid;
            $LeaseOrderInfo->save();
            $PayLog->save();
            // 提交事务
            Db::commit();
        } catch (\Exception $e) {
            // 回滚事务
            Db::rollback();
            $this->error('服务器繁忙');
        }
    }

    //支付回调
    public function wx_notifyx()
    {
        $data = isset($GLOBALS['HTTP_RAW_POST_DATA']) ? $GLOBALS['HTTP_RAW_POST_DATA'] : file_get_contents("php://input");
        if(empty($data)){
            return "error3";
        }
        $config = PayService::getConfig('wechat');
        $pay = new Pays($config);
        if (!$pay->driver('wechat')->gateway()->verify($data)) {
            return '签名错误';
        }
        //你可以在这里你的业务处理逻辑,比如处理你的订单状态、给会员加余额等等功能
        $xml=simplexml_load_string($data, 'SimpleXMLElement', LIBXML_NOCDATA);
//        log_new($xml->appid);
//        log_new($xml->out_trade_no);
        //下面这句必须要执行,且在此之前不能有任何输出
        return $this->handle_data($xml->out_trade_no,$xml->transaction_id);
    }



    private function handle_data($orderid,$pay_order_id=''){
        // 启动事务
        Db::startTrans();
        try{
            $PayLog = new PayLog;
            $row=$PayLog->where('orderid',$orderid)->find();
            if ($row->getData('status') == '0') {
                if($row->pay_type=='0'){
                    $this->acRecharge($row);
                }elseif ($row->pay_type=='1'){
                    $this->acXiaofei($row);
                }elseif ($row->pay_type=='2' || $row->pay_type=='4'){
                    $this->acLease($row);
                }elseif ($row->pay_type=='10' || $row->pay_type=='11'){
                    //商品订单
                    $this->acGoods($row);
                }
                $row->status = 1;
                $row->pay_orderid = $pay_order_id;
                $row->save();//订单记录更新为已确认
                // 提交事务
                Db::commit();
                return 'success';
            }else{
                Db::rollback();
                return 'error1';
            }
        } catch (\Exception $e) {
            // 回滚事务
            Db::rollback();
            return 'error2';
        }
    }
    //回调商品订单
    private function acGoods($row){
        $HandleList = GoodsOrder::getHandleList($row->orderid);
        foreach ($HandleList as $key=>$value){
            //更新商品库存-销量  支付成功增加销量 和减少库存
            $GoodsSpecsInfo = GoodsSpecs::with('goods')->find($value->specs_id);
            $GoodsSpecsInfo->sales_volume =  $GoodsSpecsInfo->sales_volume+$value->goods_num;//规格销量
            $GoodsSpecsInfo->specs_stock =  $GoodsSpecsInfo->specs_stock-$value->goods_num;//规格库存
            $GoodsSpecsInfo->goods->sales_volume =  $GoodsSpecsInfo->goods->sales_volume+$value->goods_num;//商品销量
            $GoodsSpecsInfo->goods->stock =  $GoodsSpecsInfo->goods->stock-$value->goods_num;//商品库存
            $GoodsSpecsInfo->together('goods')->save();
        }
        GoodsOrder::where('pay_order',$row->orderid)->where('status',0)->update(['pay_time'=>time(),'status'=>1]);
    }
    //回调租赁订单
    private function acLease($row){
        $LeaseOrderRes = LeaseOrder::getOrderInfo($row->orderid);
        if($LeaseOrderRes->status==0 || $LeaseOrderRes->status==20){
            $LeaseOrderRes->status=1;
            $LeaseOrderRes->save();
        }
    }
    //回调处理充值
    private function acRecharge($row){
        $user =User::get($row->uid);
        $level = UserMoneyLog::getURechargeSum($row->uid,$row->money,$user->md_id);
        //获取的等级,比当前等级高,当前等级替换为获取的
        if($user->level < $level){
            $user->level = $level;
            $user->save();
        }
        //增加消息通知
        UserMsg::addLog($row->uid,$this->pay_type[$row->types].'充值成功','您的充值成功');
        //增加充值记录
        Recharge::addLog($row->uid,$row->money,$row->id,$row->types,$user->md_id);
        $UserMoney    = UserMoney::get($row->uid);
        //变更余额,增加资金记录
        UserMoney::up_money($UserMoney,$row->money,0,5,$this->pay_type[$row->types].'充值成功,余额增加:'.$row->money.'元',$user->md_id);

    }
    //回调处理消费付款
    private function acXiaofei($row){
        $user = User::where('id',$row->uid)->field('id,md_id,level,recommend_id')->find();
        $rmRes  = StoreRm::getInfo($user->md_id);
        $level_data['level_name'] = $user->level;//会员等级名称
        $level_data['level'] = $user->getData('level');//会员等级
        $level_data['level_zk'] = $rmRes->discount_rm[$level_data['level']];//会员等级折扣 20201031
        $less_msg = '';
        $less_type = 0;//1满减 2优惠

        $data['amount']  = getFloatValue($row->money/$level_data['level_zk'],2);
        $data['amount1']  = $row->money;
        $msg = '门店消费在线支付:'.$data['amount1'].'元,原价:'.$data['amount'].'元,'.$less_msg.''.$level_data['level_name'].'折扣';

        //处理数据
        $storeInfo = StoreM::get($user->md_id);
        $UserMoney = UserMoney::get($user->id);
        $StoreMoney = StoreMoney::get($user->md_id);
        $yh = $level_data['level_zk']<1?1:0;//是否折扣

        UserMoney::on_line_money($UserMoney,-$data['amount1'],0,4,$msg,$user->md_id,0,0,-$data['amount'],$yh,$less_type);
        StoreMoney::up_money($StoreMoney,$data['amount1'],0,4,$msg,$user->id,$data['amount'],$yh);//门店记录,门店金额

        //推荐人不为空,表示有返佣,并且查看是否可以变更推荐人等级
        if(!empty($user->recommend_id)){
            $recommend_user = User::where('id',$user->recommend_id)->field('id,md_id,level')->find();
            $recommend_level = $recommend_user->getData('level');
            $yj_money = getFloatValue($rmRes->rebate_rm[$recommend_level]*$data['amount1'],2);//佣金比例*消费金额=返佣金额
            $ReUserMoney = UserMoney::get($user->recommend_id);//获取推广人 当前余额信息
            $ReMsg1  = '门店消费'.$data['amount1'].'元,返佣'.$yj_money.'元';
            UserMoney::up_money($ReUserMoney,$yj_money,0,6,$ReMsg1,$user->md_id,$yj_money,$user->id);
            $StoreMoney1 = StoreMoney::get($user->md_id);
            StoreMoney::up_money($StoreMoney1,-$yj_money,0,6,$ReMsg1,$user->id);//返佣后,门店扣除金额
        }

        $storeInfo->sales_num++;
        $storeInfo->save();//订单增加
    }
}
