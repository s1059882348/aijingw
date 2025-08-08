<?php

namespace app\m\controller;

use app\common\controller\Frontend;
use app\common\model\Banner;
use app\common\model\SeoInfo;
use app\common\model\Linklist;
use app\common\model\DmzsInfo;
class Index extends Frontend
{

    protected $noNeedLogin = '*';
    protected $noNeedRight = '*';
    protected $layout = '';

    public function index()
    {

        $BannerList=Banner::getList(2);
        $this->view->assign('BannerList',$BannerList);

        $SeoInfo=new SeoInfo;
        $new2=$SeoInfo->index_list(['type_id'=>7],10);//新闻资讯
        $this->view->assign('new2',$new2);
        $Linklist=Linklist::getList();
        $this->view->assign('current',1);
        $this->view->assign('Linklist',$Linklist);
        return $this->view->fetch();
    }

    /**
     *
     * */
    public function test()
    {
        return $this->view->fetch();
    }

    /**
     * 店面展示
     * */
    public function dmzs()
    {
        if(!isMobile()){
            header('Location:'.url('index/index/dmzs'));
        }
        $DmzsInfo = new DmzsInfo;
        $DmzsInfo4 = $DmzsInfo->getIndex();
        $this->view->assign('DmzsInfo4',$DmzsInfo4);
        return $this->view->fetch();
    }

    /**
     * 店面详情
     * */
    public function dmzs_show($id)
    {
        header('Location:'.url('m/index/zsjm'));
        if(empty($id)){
            $this->error('参数错误');
        }
        if(!isMobile()){
            header('Location:'.url('index/index/dmzs_show',['id'=>$id]));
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
     * 招商加盟1
     * */
    public function zsjm1()
    {
        if(!isMobile()){
            header('Location:'.url('index/index/zsjm'));
        }
        $tkd['title'] = "成人体验店加盟_实体硅胶娃娃体验馆加盟费_成人情趣用品体验店加盟";
        $tkd['keywords'] = "成人体验店加盟";
        $tkd['description'] = "爱境成人体验店面向全国用户加盟，提供成人情趣用品实体店加盟，成人体验馆加盟、情趣用品代理、性用品加盟、性用品代理等创业加盟服务。";
        $this->view->assign('tkd',$tkd);
        $this->view->assign('current',2);
        return $this->view->fetch('index/zsjm');
    }
    /**
     * 招商加盟
     * */
    public function zsjm()
    {
        if(!isMobile()){
            header('Location:'.url('index/index/index'));
        }
        $tkd['title'] = "成人体验馆加盟_实体硅胶娃娃体验馆加盟_成人体验店加盟-爱境";
        $tkd['keywords'] = "成人体验馆加盟";
        $tkd['description'] = "爱境成人体验馆是由深圳市爱境智享科技有限公司倾力打造，主要提供成人用品实体店加盟，成人体验馆加盟、情趣用品代理、性用品加盟、性用品代理等创业加盟服务。公司长期专注于成人保健用品这一领域。是及研发、生产、销售和服务于一体的综合性企业。";
        $this->view->assign('tkd',$tkd);
        $this->view->assign('current',2);
        return $this->view->fetch();
    }

}
