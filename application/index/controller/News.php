<?php

namespace app\index\controller;

use app\common\controller\Frontend;
use app\common\model\SeoInfo;
use app\common\model\SeoKind;
//新闻
class News extends Frontend
{

    protected $noNeedLogin = '*';
    protected $noNeedRight = '*';
    protected $layout = '';

    public function news_list()
    {
        if(isMobile()){
            header('Location:'.url('m/news/news_list'));
        }
        $type = $this->request->param('type');
        if(!$type)$type='news';
        $SeoKind=SeoKind::where('pid',8)->column('id,name','name_jc');
        $SeoKind1=[];
        $TypeArr=[];
        foreach ($SeoKind as $key1=>$value1){
            $TypeArr[]=$value1['id'];
            if($key1==$type){
                $SeoKind1=$value1;
            }
        }
        if(!$SeoKind1)$this->error('参数错误');
        $tkd = [];
        $www_name = config('site.name');
        $tkd['title'] = "成人用品体验店新闻_成人体验馆最新资讯_{$www_name}成人体验馆招商加盟";
        $tkd['description'] = "想了解成人用品体验店最新新闻，成人体验馆最新资讯，尽在{$www_name}官网。";
        $tkd['keywords'] = "成人体验馆新闻";
        $this->view->assign('tkd',$tkd);
        $SeoInfo=new SeoInfo;
        $list=$SeoInfo->article_lists(['type_id'=>$SeoKind1['id']]);
        $this->view->assign('list',$list);
        if($this->request->isPost()){
            return $this->view->fetch('news/n_list');
        }
        $clickList=$SeoInfo->clickList($TypeArr);
        $newList=$SeoInfo->newList($TypeArr,5);
        $this->view->assign('clickList',$clickList);
        $this->view->assign('newList',$newList);

        $this->view->assign('SeoKind1',$SeoKind1);
        $this->view->assign('current',4);
        return $this->view->fetch();
    }
    public function show()
    {
        $id = $this->request->param('id');
        if(!$id)$id=1;
        if(isMobile()){
            header('Location:'.url('m/news/show',['id'=>$id]));
        }
        $SeoInfo=new SeoInfo;
        $field='id,title,seo_keyword,seo_content,seo_writer,type_id,seo_img,sort_order,seo_click,create_time';
        $map=['id'=>$id];
        $info=$SeoInfo->getRow($field,$map);
        if(empty($info))$this->error('参数错误');
        $SeoKind=SeoKind::where('pid',8)->column('id,name','name_jc');
        $SeoKind1=[];
        $TypeArr=[];
        foreach ($SeoKind as $key1=>$value1){
            $TypeArr[]=$value1['id'];
            if($value1['id']==$info['type_id']){
                $SeoKind1=$value1;
            }
        }
        if($SeoKind1['id']==10){
            $this->error('参数错误');
        }
        $this->view->assign('SeoKind1',$SeoKind1);
        $this->view->assign('info',$info);
        $this->view->assign('current',4);
        $clickList=$SeoInfo->clickList($TypeArr);
        $newList=$SeoInfo->newList($TypeArr,5);
        $this->view->assign('clickList',$clickList);
        $this->view->assign('newList',$newList);
        $lastInfo=$SeoInfo->lastInfo($id,$info->type_id);
        $nextInfo=$SeoInfo->nextInfo($id,$info->type_id);
        $this->view->assign('lastInfo',$lastInfo);//上一篇
        $this->view->assign('nextInfo',$nextInfo);//下一篇
        return $this->view->fetch();
    }
    public function show1()
    {
        $id = $this->request->param('id');
        if(!$id)$id=1;
        if(isMobile()){
            header('Location:'.url('m/news/show',['id'=>$id]));
        }
        $SeoInfo=new SeoInfo;
        $field='id,title,seo_keyword,seo_content,seo_writer,type_id,seo_img,sort_order,seo_click,create_time';
        $map=['id'=>$id];
        $info=$SeoInfo->getRow($field,$map);
        if(empty($info))$this->error('参数错误');
        $SeoKind=SeoKind::where('pid',8)->column('id,name','name_jc');
        $SeoKind1=[];
        $TypeArr=[];
        foreach ($SeoKind as $key1=>$value1){
            $TypeArr[]=$value1['id'];
            if($value1['id']==$info['type_id']){
                $SeoKind1=$value1;
            }
        }

        $this->view->assign('SeoKind1',$SeoKind1);
        $this->view->assign('info',$info);
        $this->view->assign('current',4);
        $clickList=$SeoInfo->clickList($TypeArr);
        $newList=$SeoInfo->newList($TypeArr,5);
        $this->view->assign('clickList',$clickList);
        $this->view->assign('newList',$newList);
        $lastInfo=$SeoInfo->lastInfo($id,$info->type_id);
        $nextInfo=$SeoInfo->nextInfo($id,$info->type_id);
        $this->view->assign('lastInfo',$lastInfo);//上一篇
        $this->view->assign('nextInfo',$nextInfo);//下一篇
        return $this->view->fetch('news/show');
    }

}
