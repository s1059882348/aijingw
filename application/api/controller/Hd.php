<?php

namespace app\api\controller;

use app\common\controller\Api;
use app\common\model\UserHd2;
use app\common\model\UserHd3;
/**
 * 活动
 */
class Hd extends Api
{

    //如果$noNeedLogin为空表示所有接口都需要登录才能请求
    //如果$noNeedRight为空表示所有接口都需要验证权限才能请求
    //如果接口已经设置无需登录,那也就无需鉴权了
    //
    // 无需登录的接口,*表示全部
    protected $noNeedLogin = [''];
    // 无需鉴权的接口,*表示全部
    protected $noNeedRight = '*';

    public function get_hd2_list(){
        $UserHd2 = new UserHd2;
        $list = $UserHd2::getUList($this->auth->id);
        $r_data =[];
        $api_url = config('site.www_url');
        foreach ($list as $key=>$value){
            $r_data[] = [
              'title'=>$value['title'],
              'satisfy'=>$value['amount_satisfy'],
              'less'=>$value['amount_less'],
              'store_name'=>$value['store_name'],
              'status'=>$value['status'],
              'status_img'=>$api_url."/xcx/hd/status{$value['status']}.png",
              'expired_time'=>date('Y.m.d',$value['expired_time']),
              'create_time'=>date('Y.m.d',$value['create_time']),
            ];
        }
        $return_data['list'] = $r_data;
        $return_data['total'] = $list->total();
        $return_data['current_page'] = $list->currentPage();
        $return_data['last_page'] = $list->lastPage();
        $this->success('ok', $return_data);
    }

}
