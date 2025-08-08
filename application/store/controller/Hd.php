<?php

namespace app\store\controller;
use app\common\model\StoreHd1;
use app\common\model\StoreHd1History;
use app\common\model\StoreHd2;
use app\common\model\StoreHd2History;
use app\common\model\StoreHd3;
use app\common\model\StoreHd3History;
use app\common\controller\Store;
use think\Loader;
use think\Db;
class Hd extends Store
{

    protected $noNeedLogin = '';
    protected $noNeedRight = '*';
    protected $layout = '';

    public function _initialize()
    {
        parent::_initialize();
    }

    public function index(){
        $StoreHd1Res = StoreHd1::getInfo($this->auth->id);
        $StoreHd2Res = StoreHd2::getInfo($this->auth->id);
        $StoreHd3Res = StoreHd3::getInfo($this->auth->id);
        $this->assign('StoreHd1Res',$StoreHd1Res);
        $this->assign('StoreHd2Res',$StoreHd2Res);
        $this->assign('StoreHd3Res',$StoreHd3Res);
        $this->assign('curr',5);
        return $this->view->fetch();
    }

    public function set_hd1(){
        if($this->request->isPost()){
            $data  = $this->request->only(['hd1_mj_amonut','hd1_mj_max','hd1_status','hd1_time1','hd1_time2'],'post');
            if(!isset($data['hd1_status'])){
                $data['hd1_status'] = 1;
            }
            $validata = Loader::validate('Hd1');
            if(!$validata->check($data)){
                $this->error(__($validata->getError()));
            }
            $StoreHd1Res = StoreHd1::getInfo($this->auth->id);
            $StoreHd1History = new StoreHd1History;
            if(empty($StoreHd1Res)){
                $StoreHd1Res =new StoreHd1;
                $StoreHd1Res->md_id = $this->auth->id;
            }else{
                $StoreHd1History->hd1_id = $StoreHd1Res->id;
                $StoreHd1History->hd1_serialize = serialize($StoreHd1Res->toArray());
            }
            $StoreHd1Res->mj_max    = $data['hd1_mj_max'];
            $StoreHd1Res->mj_amonut = $data['hd1_mj_amonut'];
            $StoreHd1Res->time1     = strtotime($data['hd1_time1']);
            $StoreHd1Res->time2     = strtotime($data['hd1_time2']);
            if($StoreHd1Res->time1 > $StoreHd1Res->time2){
                $time1 = $StoreHd1Res->time1;
                $StoreHd1Res->time1 = $StoreHd1Res->time2;
                $StoreHd1Res->time2 = $time1;
            }
            $StoreHd1Res->status    = $data['hd1_status'];
            Db::startTrans();
            try {
                if(isset($StoreHd1History->hd1_id))$StoreHd1History->save();
                $StoreHd1Res->save();
                Db::commit();
            } catch (Exception $e) {
                Db::rollback();
                $this->error('服务器繁忙,稍后再试');
            }
            $this->success('操作成功');
        }
    }
    public function set_hd2(){
        if($this->request->isPost()){
            $data  = $this->request->only(['hd2_amount_less','hd2_is_add','hd2_amount_satisfy','hd2_info','hd2_num','hd2_status','hd2_time1','hd2_time2','hd2_title'],'post');
            if(!isset($data['hd2_status'])){
                $data['hd2_status'] = 1;
            }
            $validata = Loader::validate('Hd2');
            if(!$validata->check($data)){
                $this->error(__($validata->getError()));
            }
            $StoreHd2Res = StoreHd2::getInfo($this->auth->id);
            $StoreHd2History = new StoreHd2History;
            if(isset($StoreHd2Res->num1) && $StoreHd2Res->num1>$data['hd2_num']){
                $this->error('总数量不能小于已领取数量');
            }
            if(empty($StoreHd2Res)){
                $StoreHd2Res =new StoreHd2;
                $StoreHd2Res->md_id = $this->auth->id;
            }else{
                if(!isset($data['hd2_is_add'])){
                    $StoreHd2Res->status  = 1;
                    $StoreHd2Res->save();
                    $StoreHd2Res =new StoreHd2;
                    $StoreHd2Res->md_id = $this->auth->id;
                }else{
                    $StoreHd2History->hd2_id = $StoreHd2Res->id;
                    $StoreHd2History->hd2_serialize = serialize($StoreHd2Res->toArray());
                }
            }
            $StoreHd2Res->amount_satisfy = $data['hd2_amount_satisfy'];
            $StoreHd2Res->amount_less    = $data['hd2_amount_less'];
            $StoreHd2Res->title          = $data['hd2_title'];
            $StoreHd2Res->info           = $data['hd2_info'];
            $StoreHd2Res->num            = $data['hd2_num'];
            $StoreHd2Res->time1          = strtotime($data['hd2_time1']);
            $StoreHd2Res->time2          = strtotime($data['hd2_time2']);
            if($StoreHd2Res->time1 > $StoreHd2Res->time2){
                $time1 = $StoreHd2Res->time1;
                $StoreHd2Res->time1 = $StoreHd2Res->time2;
                $StoreHd2Res->time2 = $time1;
            }
            $StoreHd2Res->status    = $data['hd2_status'];
            Db::startTrans();
            try {
                if(isset($StoreHd2History->hd2_id))$StoreHd2History->save();
                $StoreHd2Res->save();
                Db::commit();
            } catch (Exception $e) {
                Db::rollback();
                $this->error('服务器繁忙,稍后再试');
            }
            $this->success('操作成功');
        }
    }
    public function set_hd3(){
        if($this->request->isPost()){
            $data  = $this->request->only(['hd3_title','hd3_is_add','hd3_time1','hd3_time2','hd3_num','hd3_status','hd3_gift','hd3_amount_satisfy','hd3_info'],'post');
            if(!isset($data['hd3_status'])){
                $data['hd3_status'] = 1;
            }
            $validata = Loader::validate('Hd3');
            if(!$validata->check($data)){
                $this->error(__($validata->getError()));
            }
            $StoreHd3Res = StoreHd3::getInfo($this->auth->id);
            $StoreHd3History = new StoreHd3History;
            if(isset($StoreHd3Res->num1) && $StoreHd3Res->num1>$data['hd3_num']){
                $this->error('总数量不能小于已领取数量');
            }
            if(empty($StoreHd3Res)){
                $StoreHd3Res =new StoreHd3;
                $StoreHd3Res->md_id = $this->auth->id;
            }else{
                if(!isset($data['hd3_is_add'])){
                    $StoreHd3Res->status  = 1;
                    $StoreHd3Res->save();
                    $StoreHd3Res =new StoreHd3;
                    $StoreHd3Res->md_id = $this->auth->id;
                }else{
                    $StoreHd3History->hd3_id = $StoreHd3Res->id;
                    $StoreHd3History->hd3_serialize = serialize($StoreHd3Res->toArray());
                }
            }
            $StoreHd3Res->amount_satisfy = $data['hd3_amount_satisfy'];
            $StoreHd3Res->title          = $data['hd3_title'];
            $StoreHd3Res->gift           = $data['hd3_gift'];
            $StoreHd3Res->info           = $data['hd3_info'];
            $StoreHd3Res->num            = $data['hd3_num'];
            $StoreHd3Res->time1          = strtotime($data['hd3_time1']);
            $StoreHd3Res->time2          = strtotime($data['hd3_time2']);
            if($StoreHd3Res->time1 > $StoreHd3Res->time2){
                $time1 = $StoreHd3Res->time1;
                $StoreHd3Res->time1 = $StoreHd3Res->time2;
                $StoreHd3Res->time2 = $time1;
            }
            $StoreHd3Res->status    = $data['hd3_status'];
            Db::startTrans();
            try {
                if(isset($StoreHd3History->hd3_id))$StoreHd3History->save();
                $StoreHd3Res->save();
                Db::commit();
            } catch (Exception $e) {
                Db::rollback();
                $this->error('服务器繁忙,稍后再试');
            }
            $this->success('操作成功');
        }
    }

}
