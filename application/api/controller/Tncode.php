<?php
namespace app\api\controller;
use app\common\controller\Api;
use app\common\library\Tncode1;
/**
 * 获取验证码
 * */

class Tncode  extends Api
{
    protected $noNeedLogin = ['*'];
    protected $noNeedRight = '*';
    public function _initialize()
    {
        parent::_initialize();
    }

    /**
     * 滑动验证码
     */
    public function get_code()
    {
        $tn  = new Tncode1();
        $tn->make();
    }

    /**
     * 校验验证码1
     */
    private function check_code1($code)
    {
        $tn  = new Tncode1();
        if($tn->check($code,true)){
            return true;
        }else{
            return false;
        }
    }
    /**
     * 校验验证码
     */
    public function check_code()
    {
        $tn  = new Tncode1();
        if($tn->check($this->request->get('tn_r'))){
            return json(['status'=>1]);
        }else{
            return json(['status'=>0]);
        }
    }
}
