<?php

namespace app\store\controller;

use app\common\controller\Store;
use app\common\model\StoreRm;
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


    public function rem_index()
    {
        $rmRes  = StoreRm::getInfo($this->auth->id);
        if($this->request->isPost()){
            $data  = $this->request->only(['discount_rm','recharge_rm','recommend_rm','rebate_rm'],'post');
            $validata = Loader::validate('RmEdit');
            if(!$validata->check($data)){
                $this->error(__($validata->getError()));
            }
            $data['md_id'] =$rmRes->md_id;
            $rmRes->delete();
            $StoreRm = new StoreRm;
            $StoreRm->save($data);
            $this->success('操作成功');
        }
        $this->assign('rmRes',$rmRes);
        $this->assign('curr',3);
        return $this->view->fetch();
    }


}
