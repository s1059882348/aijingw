<?php

namespace app\store\controller;
//旧的,未使用
use app\common\controller\Store;
use app\common\model\StoreRe;
use app\common\model\User;
use think\Loader;
class Rem extends Store
{

    protected $noNeedLogin = '';
    protected $noNeedRight = '*';
    protected $layout = '';

    public function _initialize()
    {
        parent::_initialize();
    }


    public function rem_list()
    {
        $this->assign('curr',3);
        return $this->view->fetch();
    }
    public function add()
    {
        if($this->request->isPost()){
            $data = $this->request->only(['mobile','proportion','status'],'post');
            $validata = Loader::validate('Remadd');
            if(!$validata->check($data)){
                $this->error(__($validata->getError()));
            }
            $user = User::where('mobile',$data['mobile'])->find();
            if(empty($user)){
                $this->error('用户未注册');
            }
            $StoreRe = new StoreRe;
            $StoreU=$StoreRe->where('md_id',$this->auth->id)->where('user_id',$user->id)->find();
            if(!empty($StoreU)){
                $this->error('已授权用户无需再次添加');
            }
            $StoreRe->md_id      = $this->auth->id;
            $StoreRe->user_id    = $user->id;
            $StoreRe->status     = $data['status'];
            $StoreRe->proportion = getFloatValue($data['proportion']/100,4);
            if($StoreRe->save()){
                $this->success('添加授权成功');
            }else{
                $this->error('服务繁忙.稍后再试');
            }
        }
        return $this->view->fetch();
    }
    public function edit()
    {
        $StoreRe = new StoreRe;
        $id=$this->request->request('id');
        if(empty($id))$this->error('参数错误');
        $StoreU=$StoreRe::with('guser')->find($id);
        if($StoreU->md_id!=$this->auth->id)$this->error('操作错误');
        if($this->request->isPost()){
            $data = $this->request->only(['proportion','status'],'post');
            $validata = Loader::validate('Remedit');
            if(!$validata->check($data)){
                $this->error(__($validata->getError()));
            }
            $StoreU->status     = $data['status'];
            $StoreU->proportion = getFloatValue($data['proportion']/100,4);
            if($StoreU->save()){
                $this->success('编辑授权成功');
            }else{
                $this->error('服务繁忙.稍后再试');
            }
        }
        $this->assign('StoreU',$StoreU);
        return $this->view->fetch();
    }

    public function get_list(){
        $StoreRe = new StoreRe;
        $limit = $this->request->request('limit');
        $list=$StoreRe->getStoreList($this->auth->id,$limit);
        $this->success('ok','',$list);
    }

}
