<?php

namespace app\api\controller;

use app\common\controller\Api;
use app\common\model\Goods as Goods1;
use app\common\model\GoodsType;
use app\common\model\Banner;
use app\common\model\GoodsShoppingCart;
use app\common\model\GoodsSpecs;
use app\common\model\GoodsOrder;
use app\common\model\City;
use app\common\model\UserMoney;
use app\common\model\UserAddress;
use app\common\model\GoodsHistory;
use think\Db;

/**
 * 商城接口
 */
class Goods extends Api
{
    protected $noNeedLogin = ['getGoodsIndex','getGoodsList','getInfo'];
    protected $noNeedRight = ['*'];

    /**
     * 商城首页
     */
    public function getGoodsIndex(){
        $list = Goods1::getList();
        $list1 = [];
        $api_url = config('site.www_url');
        foreach ($list as $key=>$value){
            if(!filter_var($value['goods_img'], FILTER_VALIDATE_URL)){
                $value['goods_img']=$api_url.$value['goods_img'];
            }
            $list1[] = [
                'id'           => $value['id'],//商品ID
                'goods_title'   => $value['goods_title'],//商品名称
                'goods_img'   => $value['goods_img'],//主图
                'price'   => $value['price'],//价格
                'sales_volume'   => $value['sales_volume'],//销量
            ];
        }

        $return_data['list'] = $list1;
        $return_data['total'] = $list->total();
        $return_data['current_page'] = $list->currentPage();
        $return_data['last_page'] = $list->lastPage();
        $Banner=Banner::getList(7);
        $return_data['banner']=$this->banner($Banner,$api_url);
        $return_data['goods_type'] = GoodsType::order('sort_order','desc')->limit(5)->column('id,type_name,type_img');
        $this->success('请求成功',$return_data);
    }

    /**
     * 商城列表
     */
    public function getGoodsList(){
        $type_id = $this->request->post('type_id');
        if(empty($type_id)){
            $this->error('参数错误');
        }
        $list = Goods1::getList(['type_id'=>$type_id]);
        if(empty($list)){
            $this->error('参数错误1');
        }
        $list1 = [];
        $api_url = config('site.www_url');
        foreach ($list as $key=>$value){
            if(!filter_var($value['goods_img'], FILTER_VALIDATE_URL)){
                $value['goods_img']=$api_url.$value['goods_img'];
            }
            $list1[] = [
                'id'           => $value['id'],//商品ID
                'goods_title'   => $value['goods_title'],//商品名称
                'goods_img'   => $value['goods_img'],//主图
                'price'   => $value['price'],//价格
                'sales_volume'   => $value['sales_volume'],//销量
            ];
        }
        $return_data['list'] = $list1;
        $return_data['total'] = $list->total();
        $return_data['current_page'] = $list->currentPage();
        $return_data['last_page'] = $list->lastPage();
        $return_data['goods_type'] = GoodsType::order('sort_order','desc')->limit(5)->column('id,type_name,type_img');
        $return_data['goods_type_title'] = $return_data['goods_type'][$type_id];
        $this->success('请求成功',$return_data);
    }
    public function getInfo(){
        //，规格(图片，名称，销量，id)
        $id = $this->request->post('id');
        if(empty($id)){
            $this->error('参数错误');
        }
        $Info = Goods1::getInfo($id);
        if(empty($Info)){
            $this->error('商品已下架');
        }
        $api_url = config('site.www_url');
        $goods_banner = [];
        foreach (explode(',',$Info->gother->goods_banner) as $goods_bannerK=>$goods_bannerV){
            if(!filter_var($goods_bannerV, FILTER_VALIDATE_URL)){
                $goods_banner[]=['imgurl'=>$api_url . $goods_bannerV];
            }
        }
        $goods_info = [
            'id'    =>  $id,
            'goods_title'    =>  $Info->goods_title,
            'goods_img'    =>  $Info->goods_img,
            'price'    =>  $Info->price,
            'label'    =>  '热销',
            'sales_volume'    =>  $Info->sales_volume,
        ];
        $goods_specs = [];
        foreach ($Info->gspecs as $gspecsK=>$gspecsV){
            if(!filter_var($gspecsV->specs_img, FILTER_VALIDATE_URL)){
                $gspecsV->specs_img=$api_url . $gspecsV->specs_img;
            }
            $goods_specs[]=[
                'id'           => $gspecsV->id,
                'specs_img'    => $gspecsV->specs_img,
                'specs_name'   => $gspecsV->specs_name,
                'specs_price'   => $gspecsV->specs_price,
                'sales_volume' => $gspecsV->sales_volume,
                'is_stock' => $gspecsV->specs_stock>0?true:false,
            ];
        }
        $return_data['goods_banner'] = $goods_banner;
        $return_data['content'] = preg_replace('/<[img].*?src=[\"](.*?(?:[\.jpg|\.jpeg|\.png|\.gif|\.bmp]))[\"].*?[\/]?>/','<img src="'.$api_url.'$1" style="max-width:100%;display:block">',$Info->gother->content);
        $return_data['goods_info'] = $goods_info;
        $return_data['goods_specs'] = $goods_specs;
        $return_data['kefu_tel'] = config('site.kftel');
        $this->success('请求成功',$return_data);
    }

    public function add_gwc(){
        $param = $_POST['shopping_cart_arr'];
        //本地没有新增或者换设备第一次登录获取
        if(empty($param)){
            $info = GoodsShoppingCart::find($this->auth->id);
            if(empty($info)){
                $return_data['shopping_cart'] = [];
            }else{
                $return_data['shopping_cart'] = $info->shopping_cart;
            }
            $this->success('请求成功1',$return_data);
        }
        $param =json_decode($param,true);
        foreach ($param as $key=>$value){
            if(!filter_var($key, FILTER_VALIDATE_INT)){
                unset($param[$key]);
            }
            if(!filter_var($value['num'], FILTER_VALIDATE_INT)){
                unset($param[$key]);
            }
        }
        //过滤后有新增的数据

        if(!empty($param)){
            $return_data['shopping_cart'] = GoodsShoppingCart::addArr($this->auth->id,$param);
        }else{
            //过滤后无新增的数据 直接返回数据
            $info = GoodsShoppingCart::find($this->auth->id);
            //没有创建过 则返回空
            if(empty($info)){
                $return_data['shopping_cart'] = [];
            }else{
                $return_data['shopping_cart'] = $info->shopping_cart;
            }
        }
        $this->success('请求成功2',$return_data);
    }
    //购物车商品信息
    public function get_gwc_info(){
        $param = $_POST['shopping_cart_arr'];
        $param =json_decode($param,true);
        $goods_arr = [];
        $goods_ids = [];
        foreach ($param as $key=>$value){
            if(!filter_var($key, FILTER_VALIDATE_INT)){
                unset($param[$key]);
            }
            if(!filter_var($value['num'], FILTER_VALIDATE_INT)){
                unset($param[$key]);
            }
            $goods_ids[] = $key;
            $goods_arr[$key] = $value['num'];
        }
        if(!empty($goods_ids)){
            $list = GoodsSpecs::getGwcList($goods_ids);
            $api_url = config('site.www_url');
            foreach ($list as $key1=>$value1){
                $list[$key1]['ban'] = false;
                $list[$key1]['ban_msg'] = '';
                if($value1['goods_status']!='1'){
                    $list[$key1]['ban'] = true;
                    $list[$key1]['ban_msg'] = '商品已下架';
                }
                if($goods_arr[$value1['specs_id']]>$value1['specs_stock']){
                    $list[$key1]['ban'] = true;
                    $list[$key1]['ban_msg'] = '库存不足';
                }
                if(!filter_var($value1['goods_img'], FILTER_VALIDATE_URL)){
                    $list[$key1]['goods_img']=$api_url.$value1['goods_img'];
                }
                if(!filter_var($value1['specs_img'], FILTER_VALIDATE_URL)){
                    $list[$key1]['specs_img']=$api_url.$value1['specs_img'];
                }
                $list[$key1]['num'] = $goods_arr[$value1['specs_id']];
                unset($list[$key1]['goods_status']);
                unset($list[$key1]['specs_stock']);
            }
            $this->success('请求成功',$list);
        }else{
            $this->error('参数错误');
        }
    }
    //获取提交订单信息
    public function get_submit_info(){
        $address_id = $this->request->post('address_id');
        $addressRes=UserAddress::getdefault($this->auth->id);//取默认的
        if(!empty($address_id)){
            $addressRes1=UserAddress::getInfo1($address_id,$this->auth->id);
        }
        $city_list=City::column('city_name','city_id');
        if(empty($addressRes1)){
            if(empty($addressRes)){
                $Rdata['address']=['msg'=>'您还未添加地址,去添加'];
            }else{
                $Rdata['address']=[
                    'id'    => $addressRes->id,
                    'name'  => $addressRes->name,
                    'tel'   => $addressRes->tel,
                    'city'  => $city_list[$addressRes->city_id],
                    'other' => $addressRes->other,
                ];
            }
        }else{
            $Rdata['address']=[
                'id'    => $addressRes1->id,
                'name'  => $addressRes1->name,
                'tel'   => $addressRes1->tel,
                'city'  => $city_list[$addressRes1->city_id],
                'other' => $addressRes1->other,
            ];
        }
        $user_money = UserMoney::get($this->auth->id);
        $Rdata['user_money']=$user_money['money'];
        $Rdata['freight']= '0.00';
        $this->success('请求成功',$Rdata);
    }
    //处理banner数据
    private function banner($Banner,$api_url)
    {
        $data = [];
        foreach ($Banner as $key=>$value){
            $data[$key]['picture']     = $api_url.$value['banner_img'];//图片地址
            $data[$key]['title']       = '';//标题
            $data[$key]['description'] = '';//描述
            $data[$key]['desc_wrap']   = false;//是否显示标题
            unset($Banner[$key]);
        }
        return $data;
    }

    //获取商品列表
    public function getOrderList(){
        GoodsOrder::endTime();//过期订单变更
        $type_id = $this->request->post('type_id');
        switch ($type_id){
            //0待付款 1已付款 2发货 3已完成 4退货退款 5不退货退款 20废单
            //全部
            case 0:
                $status = '0,1,2,3,4,5,6,20';
                break;
            //待付款
            case 1:
                $status = '0';
                break;
            //待发货
            case 2:
                $status = '1';
                break;
            //待收货
            case 3:
                $status = '2';
                break;
            default:
                $status = '0,1,2,3,4,5,6,7,20';
                break;
        }
        $list = GoodsOrder::getXcxList($this->auth->id,$status);
        $list1 = [];
        $api_url = config('site.www_url');
        foreach ($list as $key=>$value){
            if(!filter_var($value['specs_img'], FILTER_VALIDATE_URL)){
                $value['specs_img']=$api_url.$value['specs_img'];
            }
            $list1[] = [
                'id'            => $value['goods_order_id'],//订单ID
                'goods_name'    => $value['goods_title'],//商品名称
                'goods_num'    => $value['goods_num'],//订单商品数量
                'order_num'    => $value['order_num'],//订单编号
                'goods_id'      => $value['goods_id'],//商品ID
                'specs_id'      => $value['specs_id'],//规格ID
                'goods_title'      => $value['goods_title'],//商品标题
                'price'      => $value['price'],//订单单价
                'goods_amount'      => $value['goods_amount'],//订单合计金额
                'specs_name'      => $value['specs_name'],//商品规格
                'specs_img'      => $value['specs_img'],//商品规格
                'status'        => $value->getData('status'),//状态
                'status1'       => $value['status'],//
            ];
        }
        $return_data['list'] = $list1;
        $return_data['total'] = $list->total();
        $return_data['current_page'] = $list->currentPage();
        $return_data['last_page'] = $list->lastPage();
        $this->success('请求成功',$return_data);
    }
    /**
     * 未支付订单 取消
     *
     * Date: 2021/1/14
     * Time: 16:43
     */
    public function cancel_order(){
        $id =$this->request->post('id');
        $info = GoodsOrder::get($id);
        if($info['user_id'] != $this->auth->id){
            $this->error('参数错误');
        }
        if($info['status'] == 20){
            $this->error('已取消');
        }
        if($info['status'] != 0){
            $this->error('只能取消未付款订单');
        }
        $info->status = 20;
        $info->save();
        $this->success('取消成功');
    }

    /**
     * 余额支付
     */
    public function balance_pay()
    {
        $address_id = $this->request->request('address_id');//地址ID
        $goods_info_arr = $this->request->request('goods_info_arr');//商品信息
        $amount_sum = $this->request->request('amount_sum')?:0;//订单商品金额
        $freight = $this->request->request('freight')?:0;//运费 未做验证
        $money = $this->request->request('money')?:0;//支付总金额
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
        $user_money = UserMoney::get($this->auth->id);
        if($money>$user_money->money){
            $this->error('余额不足');
        }
        //验证end
        $address_city=City::where('city_id',$UserAddressRes['city_id'])->value('city_name');
        // 启动事务
        Db::startTrans();
        try{
            $times = time();
            foreach ($list as $key2=>$value2){
                $order = $times.$this->auth->id.mt_rand(100,999);
                $heji_amount = getFloatValue($value2['specs_price']*$goods_arr[$value2['specs_id']],2);
                $addLogData = [
                    'goods_id' => $value2['id'],//商品ID
                    'user_id' => $this->auth->id,//用户ID
                    'goods_amount' => $heji_amount,//合计金额
                    'discount_amounts' => $heji_amount,//优惠后金额
                    'goods_num' => $goods_arr[$value2['specs_id']],//订单商品数量
                    'freight' => 0,//运费
                    'order_num' => $order,//订单编号，每个订单不一样
                    'pay_order' => '',//平台支付订单号，可以一样 多个商品一起付
                    'pay_time' => $times,//支付时间
                    'address_id' => $address_id,//地址ID
                    'pay_type' => 1,//0微信支付1余额支付
                    'status' => 1,//1已付款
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
                GoodsOrder::addLog1($addLogData);
                $GoodsSpecsInfo = GoodsSpecs::with('goods')->find($value2['specs_id']);
                $GoodsSpecsInfo->sales_volume =  $GoodsSpecsInfo->sales_volume+$goods_arr[$value2['specs_id']];//规格销量
                $GoodsSpecsInfo->specs_stock =  $GoodsSpecsInfo->specs_stock-$goods_arr[$value2['specs_id']];//规格库存
                $GoodsSpecsInfo->goods->sales_volume =  $GoodsSpecsInfo->goods->sales_volume+$goods_arr[$value2['specs_id']];//商品销量
                $GoodsSpecsInfo->goods->stock =  $GoodsSpecsInfo->goods->stock-$goods_arr[$value2['specs_id']];//商品库存
                $GoodsSpecsInfo->together('goods')->save();
            }
            UserMoney::up_money($user_money,-$money,0,10,"购买商品支出合计：{$money}元",0,0,0,-$money);
            // 提交事务
            Db::commit();
        } catch (\Exception $e) {
            // 回滚事务
            Db::rollback();
            $this->error('服务器繁忙');
        }
        //验证end
        //删除对应的购物车
        if($shopping_cart==1){
            GoodsShoppingCart::addArr($this->auth->id,$GoodsShoppingCartArr);
        }
        $this->success('支付成功,等待发货');
    }

    /**
     * 已创建的订单信息-待处理
     */
    public function order_info()
    {
        $id =$this->request->post('id');
        GoodsOrder::endTime();//过期订单变更
        $info = GoodsOrder::getInfo1($id);
        if(empty($info)){
            $this->error('参数错误');
        }
        if($info['user_id'] != $this->auth->id){
            $this->error('参数错误1');
        }
        $return_data['status']=$info->getData('status');
        $return_data['status1']=$info['status'];//订单状态
        $return_data['id']=$info['goods_order_id'];//订单ID
        $return_data['express_num']=$info['express_num'];//物流订单号
        $return_data['goods_amount']=$info['goods_amount'];//订单总价
        $return_data['freight']=$info['freight'];//订单运费
        //商品信息
        $return_data['goods_title']=$info['goods_title'];//商品标题
        $api_url = config('site.www_url');
        if(!filter_var($info['specs_img'], FILTER_VALIDATE_URL)){
            $info['specs_img']=$api_url . $info['specs_img'];
        }
        $return_data['specs_img']=$info['specs_img'];//规格图片
        $return_data['price']=$info['price'];//单价
        $return_data['goods_num']=$info['goods_num'];//商品数量
        $return_data['specs_name']=$info['specs_name'];//规格名称
        $return_data['specs_id']=$info['specs_id'];//规格ID
        $return_data['goods_id']=$info['goods_id'];//商品ID
        //商品信息end
        //地址信息
        $address_data['address_name']=$info['address_name'];
        $address_data['address_tel']=$info['address_tel'];
        $address_data['address_other']=$info['address_other'];
        //地址信息end
        $return_data['countdown_time']=$info['create_time']-(time()-1800);
        //0待付款 1已付款 2发货 3已完成 4退货退款 5不退货退款 20废单
        switch ($return_data['status']){
            case 1:
                $return_data['tips_msg'] = '等待平台发货';
                break;
            case 2:
                $return_data['tips_msg'] = "等待收货";
                break;
            case 3:
                $return_data['tips_msg'] = '已完成订单';
                break;
            case 4:
                $return_data['tips_msg'] = "退货退款";
                break;
            case 5:
                $return_data['tips_msg'] = "不退货退款";
                break;
            case 20:
                $return_data['tips_msg'] = '订单已取消，可重新下单';
                break;
        }
        $this->success('请求成功',['info'=>$return_data,'address'=>$address_data,'tel'=>config('site.kftel')]);
    }
}
