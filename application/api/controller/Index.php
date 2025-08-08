<?php

namespace app\api\controller;

use app\common\controller\Api;
use app\common\model\LeaseGoods;
use app\common\model\StoreInfo;
use app\common\model\Banner;
use app\common\model\Store;
use app\common\model\StoreHd1;
use app\common\model\StoreHd2;
use app\common\model\StoreHd3;
use app\common\model\UserHd2;
use app\common\model\UserHd3;
use app\common\model\User;
use app\common\model\UserMoneyLog;
use app\common\model\StoreRm;
use app\common\model\City;
use app\common\model\ConsumptionNum;
use think\Db;
/**
 * 首页接口
 */
class Index extends Api
{
    protected $noNeedLogin = ['index','md_info','index1'];
    protected $noNeedRight = ['*'];

    /**
     * 首页
     *
     */
    public function index()
    {
        if($this->request->isGet()){
            $this->success('请求成功');
        }
        $store_locx = $this->request->post('longitude','',FILTER_VALIDATE_FLOAT);//经度
        $store_locy = $this->request->post('latitude','',FILTER_VALIDATE_FLOAT);//纬度
        $store_name = $this->request->post('store_name','','isChineseCharacter');//输入框
        $StoreInfo = new StoreInfo;
        if(!empty($store_locx) && !empty($store_locy) ){
            $StoreInfoList = StoreInfo::getDistanceList($store_locx,$store_locy,$store_name);
        }else{
            $map = [];
            if($store_name){
                $map['s.store_name'] = ['like',"%{$store_name}%"];
            }
            $StoreInfoList = StoreInfo::getList1($map);
        }

        $md_list = [];
        $api_url = config('site.api_url');
        foreach ($StoreInfoList as $StoreInfoKey=>$StoreInfoValue){
            $store_name = isset($StoreInfoValue->gstore->store_name)?$StoreInfoValue->gstore->store_name:$StoreInfoValue['store_name'];
            $is_huodong = false;
            $huodong_text = '';
            if(!empty($StoreInfoValue['mj_max']) || !empty($StoreInfoValue['h2_title']) || !empty($StoreInfoValue['h3_title'])){
                $is_huodong = true;
            }
            if(!empty($StoreInfoValue['mj_max'])){
                $huodong_text.="到店消费满{$StoreInfoValue['mj_max']}元减{$StoreInfoValue['mj_amonut']}元;";
            }
            if(!empty($StoreInfoValue['h2_title'])){
                $huodong_text.=" {$StoreInfoValue['h2_title']};";
            }
            if(!empty($StoreInfoValue['h3_title'])){
                $huodong_text.=" {$StoreInfoValue['h3_title']};";
            }
            $md_list[] = [
                'id'           => $StoreInfoValue['id'],
                'store_name'   => "{$store_name}",//店名
                'score'        => isset($StoreInfoValue->gstore->score)?$StoreInfoValue->gstore->score:$StoreInfoValue['score'],//评分
                'sales_num'    => isset($StoreInfoValue->gstore->sales_num)?$StoreInfoValue->gstore->sales_num:$StoreInfoValue['sales_num'],//销量
                'address'      => $StoreInfoValue['address'],//地址
                'tel'          => $StoreInfoValue['tel'],//联系电话
                'md_status'    => $StoreInfoValue['md_status'],//状态
                'md_status1'   => $StoreInfo->md_status1[$StoreInfoValue['md_status']],
                'md_img'       => $api_url . $StoreInfoValue['md_img'],
                'distance'     => isset($StoreInfoValue['distance'])?$StoreInfoValue['distance']:'*',//距离
                'locx'     => $StoreInfoValue['store_locx'],//经度
                'locy'     => $StoreInfoValue['store_locy'],//纬度
                'is_huodong'   => $is_huodong,//是否有活动
                'huodong_text' => $huodong_text,//活动内容
            ];
        }
        $return_data['md_list']=$md_list;
        $this->success('请求成功',$return_data);
    }

    /**
     * 最近门店
     */
    public function lately_store(){
        $store_locx = $this->request->post('longitude','',FILTER_VALIDATE_FLOAT);//经度
        $store_locy = $this->request->post('latitude','',FILTER_VALIDATE_FLOAT);//纬度
        $StoreInfo = new StoreInfo;
        $StoreInfoList = StoreInfo::lately_store($store_locx,$store_locy);
        $md_list = [];
        $api_url = config('site.api_url');
        foreach ($StoreInfoList as $StoreInfoKey=>$StoreInfoValue){
            $store_name = isset($StoreInfoValue->gstore->store_name)?$StoreInfoValue->gstore->store_name:$StoreInfoValue['store_name'];
            $md_list = [
                'id'           => $StoreInfoValue['id'],
                'store_name'   => "{$store_name}",//店名
                'score'        => isset($StoreInfoValue->gstore->score)?$StoreInfoValue->gstore->score:$StoreInfoValue['score'],//评分
                'sales_num'    => isset($StoreInfoValue->gstore->sales_num)?$StoreInfoValue->gstore->sales_num:$StoreInfoValue['sales_num'],//销量
                'address'      => $StoreInfoValue['address'],//地址
                'tel'          => $StoreInfoValue['tel'],//联系电话
                'md_status'    => $StoreInfoValue['md_status'],//状态
                'md_status1'   => $StoreInfo->md_status1[$StoreInfoValue['md_status']],
                'md_img'       => $api_url . $StoreInfoValue['md_img'],
                'distance'     => isset($StoreInfoValue['distance'])?$StoreInfoValue['distance']:'*',//距离
                'locx'     => $StoreInfoValue['store_locx'],//经度
                'locy'     => $StoreInfoValue['store_locy'],//纬度
            ];
        }
        $return_data['md_list']=$md_list;
        $this->success('请求成功',$return_data);
    }

    /**
     * 首页 新版本城市使用 2020-11-19
     *
     */
    public function index1()
    {
        if($this->request->isGet()){
            $this->success('请求成功');
        }
        $store_locx = $this->request->post('longitude','',FILTER_VALIDATE_FLOAT);//经度
        $store_locy = $this->request->post('latitude','',FILTER_VALIDATE_FLOAT);//纬度
        $store_name = $this->request->post('store_name','','isChineseCharacter');//输入框
        $city_name = $this->request->post('city','','isChineseCharacter')?:'深圳市';//城市
        $CityId = City::getCityId($city_name)?:1;
        $city_name = $CityId!=1?$city_name:'深圳市';
        $StoreInfo = new StoreInfo;
        if(!empty($store_locx) && !empty($store_locy) ){
            $return_data['city']=$city_name;
            $StoreInfoList = StoreInfo::getDistanceList($store_locx,$store_locy,$store_name,$CityId);
        }else{
            $map = [];
            if($store_name){
                $map['s.store_name'] = ['like',"%{$store_name}%"];
            }
            $map['si.city_id'] = $CityId;
            $StoreInfoList = StoreInfo::getList1($map);
            $return_data['city']=$city_name;
        }
        $return_data['hotCitys']=City::column('city_name');
        $md_list = [];
        $api_url = config('site.api_url');
        foreach ($StoreInfoList as $StoreInfoKey=>$StoreInfoValue){
            $store_name = isset($StoreInfoValue->gstore->store_name)?$StoreInfoValue->gstore->store_name:$StoreInfoValue['store_name'];
            $is_huodong = false;
            $huodong_text = '';
            if(!empty($StoreInfoValue['mj_max']) || !empty($StoreInfoValue['h2_title']) || !empty($StoreInfoValue['h3_title'])){
                $is_huodong = true;
            }
            if(!empty($StoreInfoValue['mj_max'])){
                $huodong_text.="到店消费满{$StoreInfoValue['mj_max']}元减{$StoreInfoValue['mj_amonut']}元;";
            }
            if(!empty($StoreInfoValue['h2_title'])){
                $huodong_text.=" {$StoreInfoValue['h2_title']};";
            }
            if(!empty($StoreInfoValue['h3_title'])){
                $huodong_text.=" {$StoreInfoValue['h3_title']};";
            }
            $md_list[] = [
                'id'           => $StoreInfoValue['id'],
                'store_name'   => "{$store_name}",//店名
                'score'        => isset($StoreInfoValue->gstore->score)?$StoreInfoValue->gstore->score:$StoreInfoValue['score'],//评分
                'sales_num'    => isset($StoreInfoValue->gstore->sales_num)?$StoreInfoValue->gstore->sales_num:$StoreInfoValue['sales_num'],//销量
                'address'      => $StoreInfoValue['address'],//地址
                'tel'          => $StoreInfoValue['tel'],//联系电话
                'md_status'    => $StoreInfoValue['md_status'],//状态
                'md_status1'   => $StoreInfo->md_status1[$StoreInfoValue['md_status']],
                'md_img'       => $api_url . $StoreInfoValue['md_img'],
                'distance'     => isset($StoreInfoValue['distance'])?$StoreInfoValue['distance']:'*',//距离
                'locx'     => $StoreInfoValue['store_locx'],//经度
                'locy'     => $StoreInfoValue['store_locy'],//纬度
                'is_huodong'   => $is_huodong,//是否有活动
                'huodong_text' => $huodong_text,//活动内容
            ];
        }
        $return_data['md_list']=$md_list;
        $this->success('请求成功',$return_data);
    }



    public function md_info(){
        $md_id = $this->request->post('md_id');
        if(empty($md_id))$this->error('参数错误');
        $res = StoreInfo::with('gstore')->where('id',$md_id)->find();
        if(empty($res))$this->error('门店信息为空');
        $data['store_name'] = $res->gstore->store_name;
        $data['score'] = $res->gstore->score;
        $data['sales_num'] = $res->gstore->sales_num;
        $data['address'] = $res->address;

        $data['locx'] = $res->store_locx;//商家精度
        $data['locy'] = $res->store_locy;

        $data['distance'] = '0.00';

        $time = time();
        $StoreHd1Res = StoreHd1::getInfo1($md_id,$time);//满减
        $StoreHd2Res = StoreHd2::getInfo1($md_id,$time);//优惠券
        $StoreHd3Res = StoreHd3::getInfo1($md_id,$time);//礼品
        if(!empty($StoreHd1Res)){
            $data['is_huodong'] = true;
            $data['huodong_text'] = "到店消费满{$StoreHd1Res['mj_max']}元减{$StoreHd1Res['mj_amonut']}元";
        }
        if(!empty($StoreHd2Res)){
            $data['is_huodong2'] = true;
            $data['huodong_text2'] = $StoreHd2Res['title'];
            $data['huodong_2_time2'] = date('Y-m-d',$StoreHd2Res['time2']);
            $data['huodong_2_amount_satisfy'] = $StoreHd2Res['amount_satisfy'];
            $data['huodong_2_amount_less'] = $StoreHd2Res['amount_less'];
            $data['huodong_2_info'] = $StoreHd2Res['info'];
        }
        if(!empty($StoreHd3Res)){
            $data['is_huodong3'] = true;
            $data['huodong_text3'] = $StoreHd3Res['title'];

            $data['huodong_3_time2'] = date('Y-m-d',$StoreHd3Res['time2']);
            $data['huodong_3_amount_satisfy'] = $StoreHd3Res['amount_satisfy'];
            $data['huodong_3_gift'] = $StoreHd3Res['gift'];
            $data['huodong_3_info'] = $StoreHd3Res['info'];
        }
        $data['tel'] = $res->tel;
        $data['wx_num'] = $res->wx_num;
        $data['business_hours'] = '0:00-24:00';

        $data['md_imgs'] = empty($res->md_imgs)?[$res->md_img]:$res->md_imgs;
        $data['md_imgs'] = self::toImg($data['md_imgs']);
        $data['md_imgs_num'] = count($data['md_imgs']);

        $data['zk'] =   false;
        if($this->auth->id){
            $level = User::where('id',$this->auth->md_id)->value('level');
            if($this->auth->md_id==$md_id){
                $rmRes  = StoreRm::getInfo($this->auth->md_id);
                $zk = $rmRes->discount_rm[$level];
                $data['zk'] =   $zk;
            }
        }
        $ConsumptionNumRes  = ConsumptionNum::getInfo($md_id);
        //$img_url1 = 'https://api.aijingw.com/uploads/20201121/183fe1077e67a059b10ae96bf2cad25b.jpg';
        $img_url1 = 'https://api.aijingw.com/uploads/20201120/3ea3a4007cfea4d246172c100e4909c0.png';
        $data['md_consumption'] = [
            [
                //'img_url'=>'https://api.aijingw.com/uploads/20201120/3ea3a4007cfea4d246172c100e4909c0.png',
                'img_url'=>$img_url1,
                'name'=>$ConsumptionNumRes->name1,
                'money'=>$ConsumptionNumRes->money1,
            ],
            [
                'img_url'=>$img_url1,
                'name'=>$ConsumptionNumRes->name2,
                'money'=>$ConsumptionNumRes->money2,
            ],
            [
                'img_url'=>$img_url1,
                'name'=>$ConsumptionNumRes->name3,
                'money'=>$ConsumptionNumRes->money3,
            ]
        ];
        //门店租赁
        $LeaseGoods = new LeaseGoods;
        $map['store_id'] = $md_id;
        $lease_goods_list=$LeaseGoods->getList1($map);
        $api_url = config('site.www_url');
        foreach ($lease_goods_list as $lg_key=>$lg_value){
            $lease_goods_list1[] = [
                'id'           => $lg_value['id'],
                'goods_name'   => $lg_value['goods_name'],
                'goods_img'    => filter_var($lg_value['goods_img'], FILTER_VALIDATE_URL) ? $lg_value['goods_img'] : $api_url . $lg_value['goods_img'],
                'price'        => $lg_value['price'],//
                'price_load'   => $lg_value['price_load'],//
                'sales_volume' => $lg_value['sales_volume'],//
                'price_all'    => $lg_value['price_all'],//
            ];
        }
        $data['lease_goods_list'] = $lease_goods_list1;
        $this->success('ok',$data);
    }

    //领取优惠券
    public function get_hd2(){
        $StoreHd2Res = StoreHd2::getInfo1($this->auth->md_id,time());//优惠券
        if(empty($StoreHd2Res)){
            $this->error('参数错误');
        }
        if($StoreHd2Res->num1>=$StoreHd2Res->num){
            $this->error('优惠券已领完');
        }
        $UserHd2Res = UserHd2::getInfo($StoreHd2Res->id,$this->auth->id);
        if(!empty($UserHd2Res)){
            $this->error('已领取，活动时间内不能重复领取');
        }
        //活动时间内推荐人总数
        $count_id = User::where('recommend_id',$this->auth->id)
            ->where('createtime','between',[$StoreHd2Res->time1,$StoreHd2Res->time2])
            ->count('id');
        if($count_id<1){
            $this->error('活动时间内未邀请过新用户,不可领取');
        }
        Db::startTrans();
        try{
            $StoreHd2Res->num1++;
            //领完了，活动终止
            if($StoreHd2Res->num==$StoreHd2Res->num1){
                $StoreHd2Res->status = 1;
            }
            UserHd2::addHd($this->auth->id,$StoreHd2Res->id,$StoreHd2Res->title,$StoreHd2Res->amount_satisfy,$StoreHd2Res->amount_less,$StoreHd2Res->time2);
            $StoreHd2Res->save();
            Db::commit();
        } catch (\Exception $e) {
            // 回滚事务
            Db::rollback();
            $this->error('服务器繁忙');
        }
        $this->success('领取成功');
    }
    //领取礼品
    public function get_hd3(){
        $StoreHdRes = StoreHd3::getInfo1($this->auth->md_id,time());//优惠券
        if(empty($StoreHdRes)){
            $this->error('参数错误');
        }
        if($StoreHdRes->num1>=$StoreHdRes->num){
            $this->error('礼品已领完');
        }
        $UserHd2Res = UserHd3::getInfo($StoreHdRes->id,$this->auth->id);
        if(!empty($UserHd2Res)){
            $this->error('已领取，活动时间内不能重复领取');
        }
        $timeMoney = UserMoneyLog::getTimeMoney($this->auth->id,$this->auth->md_id,$StoreHdRes->time1,$StoreHdRes->time2);
        $timeMoney = $timeMoney?abs($timeMoney):0;
        if($timeMoney<$StoreHdRes->amount_satisfy){
            $this->error('活动时间内消费金额不足');
        }
        Db::startTrans();
        try{
            $StoreHdRes->num1++;
            //领完了，活动终止
            if($StoreHdRes->num==$StoreHdRes->num1){
                $StoreHdRes->status = 1;
            }
            UserHd3::addHd($this->auth->id,$StoreHdRes->id,$StoreHdRes->gift,$StoreHdRes->time2);
            $StoreHdRes->save();
            Db::commit();
        } catch (\Exception $e) {
            // 回滚事务
            Db::rollback();
            $this->error('服务器繁忙');
        }
        $this->success('领取成功');
    }

    public static function toImg($img){
        $api_url = config('site.api_url');
        if(is_array($img)){
            foreach ($img as $key=>$value){
                $img[$key]     = $api_url.$value;//图片地址
            }
        }else{
            $img = $api_url.$img;
        }
        return $img;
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

    public function upload()
    {
        $upload = new Common;
        $data = $upload->upload1();
        if($data['data']['url'])$data['data']['url']=config('site.www_url').$data['data']['url'];
        return json($data);
    }
}
