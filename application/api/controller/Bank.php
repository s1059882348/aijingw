<?php

namespace app\api\controller;

use app\common\controller\Api;
use app\common\model\UserBank;
use think\Loader;
use think\Db;


/**
 * Class Agreement
 * @package app\index\controller
 */
class Bank extends Api
{

    protected $noNeedLogin = '';
    protected $noNeedRight = '*';
    protected $layout = '';

    public function _initialize()
    {
        parent::_initialize();
    }
    public function get_bank()
    {
        $map['user_id'] = $this->auth->id;
        $UserBank=new UserBank;
        $list=$UserBank::getList($map);
        $data1 = [];
        foreach ($list as $key=>$value){
            $data1[$key]['id'] = $value['id'];
            $data1[$key]['bank_name'] = $value['bank_name'];
            $data1[$key]['bank_num'] = $value['bank_num'];
            $data1[$key]['bank_other'] = $value['bank_other'];
            $data1[$key]['bank_code'] = $UserBank->bank_type_arr1[$value->getData('bank_type')]['jc'];
            $data1[$key]['bank_mc'] = $UserBank->bank_type_arr1[$value->getData('bank_type')]['name'];
        }
        $data['list'] = $data1;
        $data['total'] = $list->total();
        $data['current_page'] = $list->currentPage();
        $data['last_page'] = $list->lastPage();
        $data['tel'] = config('site.kftel');
        $this->success('ok',$data);
    }
    public function add_bank()
    {
        $data = $this->request->only(['bank_name','bank_num','bank_type','bank_other'],'post');
        $find = UserBank::where('user_id',$this->auth->id)->find();
        if(!empty($find)){
            $this->error('已添加银行卡');
        }
        $validata = Loader::validate('AddBank');
        if(!$validata->check($data)){
            $this->error($validata->getError());
        }
        $data['user_id'] = $this->auth->id;
        $UserBank=new UserBank;
        $UserBank->data($data);
        if($UserBank->save()){
            $this->success('添加成功');
        }else{
            $this->error('服务器繁忙,稍后再试');
        }
    }
    //银行卡列表
    public function bank_type(){
        $UserBank=new UserBank;
        $bank_type_arr = [];
        foreach ($UserBank->bank_type_arr as $key=>$value){
            $bank_type_arr[] = [
                'name'  =>  $value,
                'val'  =>  $key,
            ];
        }
        $this->success('ok',$bank_type_arr);
    }
    public function bank_info(){
        $id = $this->request->post('id');
        $UserBank=UserBank::get($id);
        if(empty($UserBank))$this->error('参数错误');
        if($UserBank->user_id != $this->auth->id)$this->error('参数错误1');
        $data['list'] = $UserBank->getData();
        unset($data['list']['create_time']);
        unset($data['list']['delete_time']);
        unset($data['list']['user_id']);
        $bank_type_arr = [];
        foreach ($UserBank->bank_type_arr as $key=>$value){
            $bank_type_arr[] = [
                'name'  =>  $value,
                'val'  =>  $key,
            ];
        }
        $data['bank_type'] = $bank_type_arr;
        $this->success('ok',$data);
    }


    public function edit_bank()
    {
        $data = $this->request->only(['bank_name','id','bank_num','bank_type','bank_other'],'post');
        $validata = Loader::validate('EditBank');
        if(!$validata->check($data)){
            $this->error($validata->getError());
        }
        $UserBank =new UserBank;
        $UserBank1=UserBank::get($data['id']);
        if(empty($UserBank1))$this->error('参数错误');
        if($UserBank1->user_id != $this->auth->id)$this->error('参数错误1');
        $UserBank->bank_name  = $data['bank_name'];
        $UserBank->bank_num   = $data['bank_num'];
        $UserBank->bank_type  = $data['bank_type'];
        $UserBank->bank_other = $data['bank_other'];
        $UserBank->user_id    = $this->auth->id;
        Db::startTrans();
        try {
            $UserBank1->delete();
            $UserBank->save();
            Db::commit();
        } catch (Exception $e) {
            Db::rollback();
            $this->error('变更失败或信息未变更');
        }
        $this->success('更新成功');
    }

}
