<?php

namespace app\api\controller;

use app\common\controller\Api;
use app\common\model\UserAddress;
use app\common\model\City;
use think\Loader;
use think\Db;
/**
 * 地址接口
 */
class Address extends Api
{
    protected $noNeedLogin = [];
    protected $noNeedRight = ['*'];

    /**
     * 获取城市
     *
     */
    public function getCity()
    {
        $list1=City::column('city_name','city_id');
        $list= [];
        foreach ($list1 as $key=>$value){
            $list[]=[
              'id'=>  $key,
              'name'=>  $value,
            ];
        }
        $this->success('请求成功',$list);
    }

    public function get_list(){
        $map['user_id']=$this->auth->id;
        $city_list=City::column('city_name','city_id');
        $list1 = UserAddress::getList($map);
        $list = [];
        foreach ($list1 as $key1=>$value1){
            $list[]=[
                'id'     => $value1['id'],
                'name'     => $value1['name'],
                'tel'      => $value1['tel'],
                'city_id'  => $value1['city_id'],
                'other'    => $value1['other'],
                'defaults' => $value1['defaults'],
            ];
        }
        $this->success('请求成功',['list'=>$list,'city_list'=>$city_list]);
    }

    /**
     * 新增地址
     *
     */
    public function add()
    {
        $data  = $this->request->only(['name','tel','city_id','other','defaults'],'post');
        $validata = Loader::validate('Addressadd');
        if(!$validata->check($data)){
            $this->error(__($validata->getError()));
        }
        $UserAddress = new UserAddress;
        $UserAddress->user_id  = $this->auth->id;
        $UserAddress->name     = $data['name'];
        $UserAddress->tel      = $data['tel'];
        $UserAddress->city_id  = $data['city_id'];
        $UserAddress->other    = $data['other'];
        $UserAddress->defaults = $data['defaults'];
        Db::startTrans();
        try {
            if($data['defaults']==0){
                UserAddress::where('user_id',$this->auth->id)->update(['defaults'=>1]);
            }
            $UserAddress->save();
            Db::commit();
        } catch (Exception $e) {
            Db::rollback();
            $this->error('服务器繁忙,稍后再试');
        }
        $this->success('添加成功');
    }

    /**
     * 切换默认
     *
     * Date: 2021/1/11
     * Time: 17:37
     */
    public function switch_default(){
        $id  = $this->request->post('id');
        if(empty($id)){
            $this->error('参数错误');
        }
        $res=UserAddress::find($id);
        if(empty($res)){
            $this->error('参数错误1');
        }
        if($res->user_id != $this->auth->id){
            $this->error('只能操作自己的数据');
        }
        Db::startTrans();
        try {
            UserAddress::where('user_id',$this->auth->id)->update(['defaults'=>1]);
            $res->defaults = 0;
            $res->save();
            Db::commit();
        } catch (Exception $e) {
            Db::rollback();
            $this->error('服务器繁忙,稍后再试');
        }
        $this->success('操作成功');
    }
}
