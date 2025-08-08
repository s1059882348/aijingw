<?php

namespace app\index\controller;

use app\common\controller\Frontend;
use app\common\model\SeoInfo;
use app\common\model\SeoKind;
//关于
class Gy extends Frontend
{

    protected $noNeedLogin = '*';
    protected $noNeedRight = '*';
    protected $layout = '';

    public function show()
    {
        $type= $this->request->param('type');
        if(isMobile()){
            header('Location:'.url('m/gy/show',['type'=>$type]));
        }
        $SeoKind=SeoKind::where('pid',1)->column('id,name','name_jc');
        $SeoKind1=[];
        foreach ($SeoKind as $key1=>$value1){
            if($key1==$type){
                $SeoKind1=$value1;
                break;
            }
        }
        if(!$SeoKind1)$this->error('参数错误');
        $tkd = [];
        $www_name = config('site.name');
        $kftel = config('site.kftel');
        switch ($SeoKind1['name_jc']){
            case 'gywm':
                $tkd['title'] = "关于我们_公司简介_{$www_name}成人体验馆加盟";
                $tkd['description'] = "深圳市{$www_name}智享科技有限公司是一家长期专注于成人用品集研发、生产、销售于一体的综合全门类资质公司，公司在成人用品软硬件研发方面有着多年的积累，是及研发、生产、销售和服务于一体的综合性企业。";
                $tkd['keywords'] = "公司简介";
                break;
            case 'lxwm':
                $tkd['title'] = "联系我们_{$www_name}成人体验馆地址电话_{$www_name}公司地点";
                $tkd['description'] = "{$www_name}公司地址位于深圳市龙华区民治街道民欢路物联网示范园209-210，联系电话：{$kftel}。";
                $tkd['keywords'] = "联系我们";
                break;
            case 'qywh':
                $tkd['title'] = "企业文化-{$www_name}成人用品体验店加盟";
                $tkd['description'] = "{$www_name}公司始终秉承一切业务创新都是为了解决社会发展中的一些矛盾所产生的社会需求，本着实际出发一切以解决问题而创新。在解决基本生理需要的同时，也能起到心灵陪护的作用，达到生理与心理的双重共振高潮，从而实现人们对伴侣的要求，公司终极目标是研发打造可移动高度人工智能伴侣。";
                $tkd['keywords'] = "企业文化";
                break;
            case 'youshi':
                $tkd['title'] = "{$www_name}优势_公司优势_{$www_name}成人用品体验店加盟";
                $tkd['description'] = "“{$www_name}成人体验店项目”不仅是现在产品丰富多样化，运营模式新颖是其他同行所不具备的，以及该公司对智能伴侣的前景规划和对产品研发能力也是行业其他家无法比拟的。{$www_name}公司不仅提供了“线下成人体验店”的合规经营方案，更提供了线上线下想结合的双轨盈利模式，公司有专业的互联网营销团队赋能加盟商线上创收能力。公司每年在持续产品创新研发方面的投入也是远超其他同行的，我司产品始终是引领行业方向的模板。公司还提供定制化需求生产，满足不同用户的多样化需求。";
                $tkd['keywords'] = "公司优势";
                break;
            default:
                $tkd['title'] = "关于我们";
                $tkd['description'] = "深圳市{$www_name}智享科技有限公司是一家长期专注于成人用品集研发、生产、销售于一体的综合全门类资质公司，公司在成人用品软硬件研发方面有着多年的积累，是及研发、生产、销售和服务于一体的综合性企业。";
                $tkd['keywords'] = "公司简介";
                break;
        }
        $SeoInfo=new SeoInfo;
        $info = $SeoInfo::guide($SeoKind1['id']);
        $this->view->assign('info',$info);
        $this->view->assign('tkd',$tkd);
        $this->view->assign('SeoKind',$SeoKind);
        $this->view->assign('SeoKind1',$SeoKind1);
        $this->view->assign('current',2);
        return $this->view->fetch();
    }

}
