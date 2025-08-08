<?php

namespace app\api\controller;

use app\common\controller\Api;
use app\common\model\StoreInfo;
use app\common\model\Banner;
use app\common\model\SeoInfo;
use app\common\model\Video;
use app\common\model\NewsAd;
/**
 * 首页-新闻接口
 */
class News extends Api
{
    protected $noNeedLogin = ['index','show','news_ad','get_video','get_v_list'];
    protected $noNeedRight = ['*'];
    protected $video_title = [1=>'产品',0=>'热门'];
    protected $type_id = [1=>11,0=>9];
    protected $banner_id = [1=>6,0=>2];
    protected $is_gs = 0;//是否过审 1表示过审,0表示已审核

    /**
     * 首页
     *
     */
    public function index()
    {
        $return_data['video_title'] = $this->video_title[$this->is_gs];
        $SeoInfoMap['type_id'] = $this->type_id[$this->is_gs];

        $SeoInfo=new SeoInfo;
        $List = $SeoInfo->index_list1($SeoInfoMap,10);
        $md_list = [];
        $api_url = config('site.www_url');
        foreach ($List as $key=>$value){
            $md_list[] = [
                'id'           => $value['id'],
                'comment_count'   => 0,//评论数
                'create_time'   => human_date($value['create_time']),//时间
                'photo_url'   => filter_var($value['seo_img'], FILTER_VALIDATE_URL)?$value['seo_img']:$api_url.$value['seo_img'],//图片
                'read'   => $value['seo_click'],//阅读
                'source'   => $value['seo_writer'],//作者
                'title'   => $value['title'],//标题
            ];
        }
        $return_data['list'] = $md_list;
        $return_data['total'] = $List->total();
        $return_data['current_page'] = $List->currentPage();
        $return_data['last_page'] = $List->lastPage();
        $page = $this->request->post('page');
        if(empty($page) || $page==1){
            $Banner=Banner::getList($this->banner_id[$this->is_gs]);
            $return_data['banner']=$this->banner($Banner,$api_url);
            if($this->is_gs){
                $vmap['id']=['in',[1,5,6]];
            }else{
                $vmap['id']=['not in',[1,5,6]];
            }
            $videoList = Video::getList1($vmap,2);
            $return_data['video'] = $videoList;
        }
        $this->success('请求成功',$return_data);
    }
    public function show(){
        $id = $this->request->param('id');
        if(!$id)$id=1;
        $SeoInfo=new SeoInfo;
        $field='id,title,seo_keyword,seo_content,seo_writer,type_id,seo_img,sort_order,seo_click,create_time';
        $map=['id'=>$id];
        $info=$SeoInfo->getRow($field,$map);
        if(empty($info))$this->error('参数错误');
        $api_url = config('site.www_url');
        $row['title']       = $info['title'];
        $row['source']      = $info['seo_writer'];
        $row['create_time'] = human_date($info['create_time']);
        $row['read']        = $info['seo_click'];
        //文章详情图片处理
        $row['content']     = preg_replace('/(<img.+?src=")(.*?)/','$1'.$api_url.'$2', $info['seo_content']);
        $row['img']     = filter_var($info['seo_img'], FILTER_VALIDATE_URL)?$info['seo_img']:$api_url.$info['seo_img'];
        $this->success('请求成功',$row);
    }

    public function news_ad(){
        $news_ad1 = config('site.news_ad1');//文章顶部广告
        $news_ad2 = config('site.news_ad2');//文章底部广告
        $data = [];
        $data['ad1'] = [];
        $data['ad2'] = [];
        if($news_ad1==1){
            $NewsAd1Info = NewsAd::getTypeInfo(1);
            $data['ad1'] = $this->ad_data($NewsAd1Info);

        }
        if($news_ad2==1){
            $NewsAd2Info = NewsAd::getTypeInfo(2);
            $data['ad2'] = $this->ad_data($NewsAd2Info);
        }
        $this->success('ok',$data);
    }
    private function ad_data($NewsAdInfo){
        $api_url = config('site.www_url');
        return [
            'ad_title'   => $NewsAdInfo['ad_title'],
            'ad_img'     => filter_var($NewsAdInfo['ad_img'], FILTER_VALIDATE_URL)?$NewsAdInfo['ad_img']:$api_url.$NewsAdInfo['ad_img'],
            'ad_type'    => $NewsAdInfo->getData('ad_type'),
            'ad_type_id' => $NewsAdInfo->ad_type_id,
        ];
    }

    //处理banner数据
    private function banner($Banner,$api_url)
    {
        $data = [];
        foreach ($Banner as $key=>$value){
            $data[$key]['picture']     = $api_url.$value['banner_img'];//图片地址
            $data[$key]['title']       = '';//标题
            $data[$key]['description'] = '';//描述
            $data[$key]['desc_wrap']   = false;//是否显示标题
            unset($Banner[$key]);
        }
        return $data;
    }

    //目前只有增加点击的作用
    public function get_video(){
        $id = $this->request->param('id');
        if(!$id)$id=1;
        $Video=new Video;
        $Video->getRow($id);
    }
    public function get_v_list(){
        $map = [];
        if($this->is_gs){
            $map['id']=['in',[1,5,6]];
        }else{
            $map['id']=['not in',[1,5,6]];
        }
        $List = Video::getList1($map,10);
        $v_list=[];
        foreach ($List as $key=>$value){
            $v_list[] = [
                'id' => $value['id'],
                'video_url' => $value['video_url'],
                'title' => $value['title'],
                'create_time' => $value['create_time'],
                'click' => $value['click'],
            ];
        }
        $return_data['list'] = $v_list;
        $return_data['total'] = $List->total();
        $return_data['current_page'] = $List->currentPage();
        $return_data['last_page'] = $List->lastPage();

        $return_data['video_title'] = $this->video_title[$this->is_gs];
        $this->success('请求成功',$return_data);
    }
}
