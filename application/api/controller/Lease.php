<?php

namespace app\api\controller;

use app\common\controller\Api;
use app\common\model\City;
use app\common\model\LeaseGoods;
use app\common\model\LeaseOrder;
use app\common\model\UserAddress;
use app\common\model\UserMoney;
use think\Db;

/**
 * 租赁接口
 */
class Lease extends Api
{
    protected $noNeedLogin = ['getLeaseGoodsList'];
    protected $noNeedRight = ['*'];

    /**
     * 获取所有租赁商品
     */
    public function getLeaseGoodsList(){
        $list = LeaseGoods::getLeaseGoodsList();
        $list1 = [];
        $api_url = config('site.www_url');

        foreach ($list as $key=>$value){
            if(!filter_var($value['goods_img'], FILTER_VALIDATE_URL)){
                $value['goods_img']=$api_url.$value['goods_img'];
            }
            $list1[] = [
                'id'           => $value['id'],//商品ID
                'goods_name'   => $value['goods_name'],//商品名称
                'goods_explain'   => '',//商品名称
                'store_name'   => $value['store_name'],//店铺名称
                'store_id'     => $value['store_id'],//店铺ID
                'goods_img'    => $value['goods_img'],//商品图片
                'price'        => $value['price'],//商品单价
                'sales_volume' => $value['sales_volume'],//商品销量
                'price_all'    => $value['price_all'],//商品售价
            ];
        }
        $return_data['list'] = $list1;
        $return_data['total'] = $list->total();
        $return_data['current_page'] = $list->currentPage();
        $return_data['last_page'] = $list->lastPage();
        //$return_data['bg_img'] = 'https://api.aijingw.com/uploads/20201105/23caba7ec400da0e245462ba7d3b835c.jpg';
        $return_data['bg_img'] = 'https://api.aijingw.com/uploads/20201122/50e9dd1f043fb0c2017f18a9e46ed495.jpg';
        $this->success('请求成功',$return_data);
    }
    /**
     * 首页
     *
     */
    public function getInfo()
    {
        $id = $this->request->post('id');
        if(empty($id)){
            $this->error('参数错误');
        }
        $LeaseGoods= new LeaseGoods;
        $Info = $LeaseGoods->getInfo($id);
        if(empty($Info)){
            $this->error('商品已下架');
        }
        $api_url = config('site.www_url');
        if(!filter_var($Info['goods_img'], FILTER_VALIDATE_URL)){
            $Info['goods_img']=$api_url . $Info['goods_img'];
        }
        $Info['content'] = preg_replace('/<[img].*?src=[\"](.*?(?:[\.jpg|\.jpeg|\.png|\.gif|\.bmp]))[\"].*?[\/]?>/','<img src="'.$api_url.'$1" style="max-width:100%;display:block">',$Info['content']);
        $Rdata['info']=$Info;
        $Rdata['tel']=$Info->goods_tel;

        $Rdata['day_list']=LeaseGoods::$day_list;
        $this->success('请求成功',$Rdata);
    }

    /**
     * 订单信息
     */
    public function order()
    {
        $id = $this->request->post('id');
        $day = $this->request->post('day')?:3;
        $address_id = $this->request->post('address_id');
        if(empty($id)){
            $this->error('参数错误');
        }
        $min_day = LeaseGoods::$min_day;
        if($day < $min_day){
            $this->error("租赁天数不能小于{$min_day}天");
        }
        $LeaseGoods= new LeaseGoods;
        $Info = $LeaseGoods->getInfo($id);
        $api_url = config('site.www_url');
        if(!filter_var($Info['goods_img'], FILTER_VALIDATE_URL)){
            $Info['goods_img']=$api_url . $Info['goods_img'];
        }
        $deposit = LeaseGoods::$deposit1;
        if($Info->price_all>0){
            $deposit=$Info->price_all*0.8;
        }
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

        $Rdata['info']=$Info;
        $Rdata['user_money']=$user_money['money'];
        $Rdata['deposit']=$Info->goods_deposit;//押金
        $Rdata['freight']='0.01';//运费
        $Rdata['moneys']=getFloatValue($Info->price*$day,2);//订单金额
        $Rdata['time1']=date("Y.m.d");//
        $Rdata['time2']=date("Y.m.d",strtotime($day." day"));//
        $this->success('请求成功',$Rdata);
    }

    /**
     * 已创建的订单信息
     */
    public function order_info()
    {
        $id =$this->request->post('id');
        LeaseOrder::endTime();//过期订单变更
        $info = LeaseOrder::getInfo1($id);
        if($info['user_id'] != $this->auth->id){
            $this->error('参数错误');
        }
        $status1 = LeaseOrder::$status1;
        $return_data['status']=$info['status'];
        $return_data['status1']=$status1[$info['status']];
        $return_data['id']=$info['lease_order_id'];
        //商品信息
        $return_data['goods_name']=$info['goods_name'];
        $api_url = config('site.www_url');
        if(!filter_var($info['goods_img'], FILTER_VALIDATE_URL)){
            $info['goods_img']=$api_url . $info['goods_img'];
        }
        $return_data['goods_img']=$info['goods_img'];
        $return_data['price']=$info['price'];//单价
        $return_data['store_name']=$info['store_name'];//店铺名称
        $return_data['store_id']=$info['store_id'];//店铺id
        //商品信息end
        //地址信息
        $return_data['address_name']=$info['name'];
        $return_data['address_tel']=$info['tel'];
        $city_list=City::column('city_name','city_id');

        $return_data['address_city']=$city_list[$info['city_id']];
        $return_data['address_other']=$info['other'];
        //地址信息end
        $return_data['lease_id']=$info['lease_id'];
        $return_data['lease_days']=$info['lease_days'];//租期
        $return_data['lease_deposit']=$info['lease_deposit'];//租金
        $return_data['lease_amounts']=$info['lease_amounts'];//租金合计
        $return_data['freight']=$info['freight'];//运费
        $return_data['time_start']=$info['time_start'] == 0 ? '待确认' : date('Y.m.d', $info['time_start']);
        $return_data['time_end']=$info['time_end'] == 0 ? '待确认' : date('Y.m.d', $info['time_end']);
        $return_data['express_num']=$info['express_num'];
        $return_data['countdown_time']=$info['create_time']-(time()-1800);
        switch ($return_data['status']){
            case 3:
                $return_data['tips_msg'] = '可联系商家咨询';
                break;
            case 4:
                $end_num = floor(($info['time_end']-time())/86400);
                $return_data['tips_msg'] = "距离体验期结束还有{$end_num}天";
                break;
            case 5:
            case 7:
            case 10:
                $return_data['tips_msg'] = '感谢您的使用';
                break;
            case 6:
                $end_num = ceil((time()-$info['time_end'])/86400);
                $return_data['tips_msg'] = "距归还日已超过{$end_num}天，请及时归还商品，逾期归还将产生相关费用。";
                break;
            case 20:
                $return_data['tips_msg'] = '订单已取消，可重新下单';
                break;
        }
        $this->success('请求成功',$return_data);
    }

    /**
     * 余额支付
     */
    public function balance_pay()
    {
        $address_id = $this->request->request('address_id');//地址ID
        $lease_deposit = $this->request->request('lease_deposit')?:0;//支付押金
        $lease_id = $this->request->request('lease_id')?:0;//租赁商品ID
        $lease_day = $this->request->request('lease_day')?:3;//租赁天数
        $freight = $this->request->request('freight')?:0;//运费 未做验证
        $lease_amount = $this->request->request('lease_amount')?:0;//租赁合计金额
        $money = $this->request->request('money')?:0;//支付总金额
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
        $user_money = UserMoney::get($this->auth->id);
        if($money>$user_money->money){
            $this->error('余额不足');
        }
        // 启动事务
        Db::startTrans();
        try{
            UserMoney::up_money($user_money,-$money,0,7,"线上租赁商品支出合计：{$money}元，押金：{$lease_deposit}元",$LeaseGoodsInfo['store_id'],0,0,-$money);
            //添加租赁订单
            LeaseOrder::addOrder1($lease_id,$this->auth->id,$lease_deposit,$lease_amount,$lease_day,$freight,$address_id,$LeaseGoodsInfo);
            // 提交事务
            Db::commit();
        } catch (\Exception $e) {
            // 回滚事务
            Db::rollback();
            $this->error('服务器繁忙');
        }
        $this->success('支付成功,等待商家确认');
    }

    /**
     * 未支付订单 取消
     *
     * Date: 2021/1/14
     * Time: 16:43
     */
    public function cancel_order(){
        $id =$this->request->post('id');
        $info = LeaseOrder::get($id);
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
     * 提交归还
     *
     * Date: 2021/1/14
     * Time: 16:43
     */
    public function still_order(){
        $id =$this->request->post('id');
        $info = LeaseOrder::get($id);
        if($info['user_id'] != $this->auth->id){
            $this->error('参数错误');
        }
        if(!in_array($info['status'],[4,6])){
            $this->error('当前状态不可归还');
        }
        $time = time();
        $end_num = ceil(($time-$info['time_end'])/86400);
        $price = getFloatValue($info->lease_amounts/$info->lease_days,2);//租金每天
        $info->status = 5;//提交归还
        $info->time3 = $time;//提交归还时间
        $info->overdue_amount = getFloatValue($price*$end_num,2);//逾期金额
        $info->save();
        $this->success('取消成功');
    }

    /**
     * 订单列表
     */
    public function get_list()
    {
        LeaseOrder::endTime();//过期订单变更
        $status = $this->request->post('status');
        if($status==''){
            $status= '0,1,2,3,4,5,6,7,10,20';
        }
        $list = LeaseOrder::getXcxList($this->auth->id,$status);
        $status1 = LeaseOrder::$status1;
        $list1 = [];
        foreach ($list as $key=>$value){
            $list1[] = [
                'id'            => $value['lease_order_id'],//订单ID
                'goods_name'    => $value['goods_name'],//商品名称
                'lease_id'      => $value['lease_id'],//商品ID
                'lease_deposit' => $value['lease_deposit'],//订单押金
                'lease_amounts' => $value['lease_amounts'],//订单金额
                'time_start'    => $value['time_start'] == 0 ? '待确认' : date('Y.m.d', $value['time_start']),//租赁开始时间
                'time_end'      => $value['time_end'] == 0 ? '待确认' : date('Y.m.d', $value['time_end']),//租赁结束时间
                'order_num'     => $value['order_num'],//订单号
                'status'        => $value['status'],//状态
                'status1'       => $status1[$value['status']],//
                'express_num'   => $value['express_num'],//物流编号
                'create_time'   => date('Y-m-d H:i:s',$value['create_time']),//下单时间
            ];
        }
        $return_data['list'] = $list1;
        $return_data['total'] = $list->total();
        $return_data['current_page'] = $list->currentPage();
        $return_data['last_page'] = $list->lastPage();
        $this->success('请求成功',$return_data);
    }

}
