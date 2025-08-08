<?php

namespace app\index\controller;

use app\common\controller\Frontend;
use app\common\model\Banner;
use app\common\model\SeoInfo;
use app\common\model\Linklist;
use app\common\model\DmzsInfo;
use think\Cache;
class Index extends Frontend
{

    protected $noNeedLogin = '*';
    protected $noNeedRight = '*';
    protected $layout = '';

    public function index()
    {
        if(isMobile()){
            header('Location:https://m.aijingw.com');
        }
        $BannerList=Banner::getList();
        $BannerList3=Banner::getList(3);
//        $BannerList4=Banner::getList(4);
        $BannerList5=Banner::getList(5);
        $this->view->assign('BannerList',$BannerList);
        $this->view->assign('BannerList3',$BannerList3);
//        $this->view->assign('BannerList4',$BannerList4);
        $this->view->assign('BannerList5',$BannerList5);

        $DmzsInfo = new DmzsInfo;
        $DmzsInfo4 = $DmzsInfo->getIndex();
        $this->view->assign('DmzsInfo4',$DmzsInfo4);

        $SeoInfo=new SeoInfo;
        $new1=$SeoInfo->index_list(['type_id'=>6],10);//公告
        $new2=$SeoInfo->index_list(['type_id'=>7],10);//财经资讯
        $this->view->assign('new1',$new1);
        $this->view->assign('new2',$new2);

        $Linklist=Linklist::getList();
        $this->view->assign('Linklist',$Linklist);
        $this->view->assign('current',1);

        $dates = date('Y-m-d');
        $lb_list = Cache::get($dates);
        $city=config('city');
        if(empty($lb_list)){
            $lb_list=[];
            $s='0123456789';
            for($i=1;$i<=20;$i++){
                $lb_list[] = '<span>'.$city[mt_rand(0,169)].'</span> 1'.mt_rand(30,99).'****'.substr(str_shuffle($s),-4).' 成功加盟爱境';
            }
            Cache::set($dates,$lb_list,date('Y-m-d H:i:s',strtotime($dates)+86399));
        }
        $this->view->assign('lb_list',$lb_list);
        return $this->view->fetch();
    }

    /**
     * 店面展示
     * */
    public function test()
    {
//        $StoreInfo = new \app\common\model\StoreInfo;
//        $StoreInfoList = $StoreInfo::with('gstore')->select();
//        dump(collection($StoreInfoList)->toArray());
    }
    /**
     * 店面展示
     * */
    public function dmzs()
    {
        if(isMobile()){
            header('Location:'.url('m/index/dmzs'));
        }
        $DmzsInfo = new DmzsInfo;
        $DmzsInfo4 = $DmzsInfo->getIndex();
        $this->view->assign('DmzsInfo4',$DmzsInfo4);
        $this->view->assign('current',3);
        return $this->view->fetch();
    }

    /**
     * 店面详情
     * */
    public function dmzs_show($id)
    {
        header('Location:'.url('index/index/index'));
        if(empty($id)){
            $this->error('参数错误');
        }
        if(isMobile()){
            header('Location:'.url('m/index/dmzs_show',['id'=>$id]));
        }
        $DmzsInfo = new DmzsInfo;
        $row = $DmzsInfo->getRow($id,'dmzs_name,keyword,description,content,img');
        $DmzsInfo4 = $DmzsInfo->getIndex();
        $this->view->assign('DmzsInfo4',$DmzsInfo4);
        $this->view->assign('row',$row);
        $this->view->assign('current',3);
        return $this->view->fetch();
    }
    /**
     * 招商加盟
     * */
    public function zsjm()
    {
        if(isMobile()){
            header('Location:'.url('m/index/zsjm'));
        }
        $this->view->assign('current',5);
        return $this->view->fetch();
    }


}
