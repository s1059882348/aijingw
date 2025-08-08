<?php

namespace app\api\controller;

use app\common\controller\Api;
use think\Loader;
use app\common\model\Liuyan as Liuyan1;

/**
 * 留言
 */
class Liuyan extends Api
{
    protected $noNeedLogin = '*';
    protected $noNeedRight = '*';

    public function _initialize()
    {
        parent::_initialize();
    }

    /**
     * 留言提交
     */
    public function add()
    {
        $Liuyan1=new Liuyan1;
        $LiuyanCount=$Liuyan1->where('ip',$this->request->ip())->count('id');
        if($LiuyanCount>10)$this->error('请稍后再试');
        $data = $this->request->only(['name','tel','content'],'post');
        $LiuyanCount1=$Liuyan1->where('tel',$data['tel'])->count('id');
        if($LiuyanCount1>=1)$this->error('已提交成功,招商人员稍后联系您');
        $validata = Loader::validate('Liuyan');
        if(!$validata->check($data)){
            $this->error(__($validata->getError()));
        }
        $Liuyan1->data($data);
        if($Liuyan1->save()){
            $this->success('提交成功,招商人员稍后联系您');
        }else{
            $this->error('服务器繁忙,稍后再试');
        }
    }

}
