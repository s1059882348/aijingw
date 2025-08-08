<?php

namespace app\common\model;

use think\Model;
use think\Cache;
use traits\model\SoftDelete;
class SeoInfo extends Model
{
    // 自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    use SoftDelete;
    protected $deleteTime = 'delete_time';
    // 追加属性
    protected $append = [

    ];
    //首页文章查询数据,先关阅读
    public function index_list($map,$size=8){
        $field = "id,seo_keyword,seo_content,title,seo_img,create_time";
        return $this->field($field)->limit($size)->where($map)->where('is_not',0)->order('id desc')->select();
    }
    //首页文章查询数据,先关阅读
    public function index_list1($map,$size=8){
        $field = "id,seo_keyword,seo_click,seo_writer,title,seo_img,create_time";
        return $this->field($field)->limit($size)->where($map)->where('is_not',0)->order('id desc')->paginate($size);
    }

    //取单页数据
    public static function guide($type_id){
        return self::where('type_id',$type_id)->where('is_not',0)->find();
    }
    //软删除
    public static function auditRmpass($id)
    {
        if(self::destroy($id)){
            SeoLabelAssoc::where('seo_info_id',$id)->delete();
            return ['status'=>1,'msg'=>"操作成功"];
        }else{
            return ['status'=>2,'msg'=>"操作失败"];
        }
    }
    //取推荐
    public function sortList($SeoKindNav,$size=10){
        return $this
            ->field('type_id,title,seo_keyword,seo_content,seo_writer,seo_img,seo_click,create_time,id')
            ->where('type_id','in',$SeoKindNav)
            ->where('is_not',0)
            ->order('sort_order desc,id desc')
            ->limit($size)
            ->select();
    }
    //取最新
    public function newList($SeoKindNav,$size=10){
        return $this
            ->field('title,seo_keyword,seo_img,seo_click,create_time,id')
            ->where('type_id','in',$SeoKindNav)
            ->where('is_not',0)
            ->order('create_time desc,id desc')
            ->limit($size)
            ->select();
    }

    //上一条
    public function lastInfo($id,$type_id){
        return $this
            ->field('title,seo_click,id')
            ->where('id','lt',$id)
            ->where('type_id',$type_id)
            ->where('is_not',0)
            ->order('id desc')
            ->find();
    }
    //下一条
    public function nextInfo($id,$type_id){
        return $this
            ->field('title,seo_click,id')
            ->where('id','gt',$id)
            ->where('type_id',$type_id)
            ->where('is_not',0)
            ->order('id','asc')
            ->find();
    }
    //取点击量,30天内
    public function clickList($SeoKindNav,$day=365){
        $end_time=strtotime("-$day day");
        return $this
            ->field('type_id,title,seo_keyword,seo_content,seo_writer,seo_img,seo_click,create_time,id')
            ->where('type_id','in',$SeoKindNav)
            ->where('create_time','gt',$end_time)
            ->where('is_not',0)
            ->order('seo_click desc,id desc')
            ->limit(5)
            ->select();
    }
    //新闻分页
    public function article_lists($data,$size=10)
    {
        return $this->field('id,title,type_id,seo_keyword,seo_content,seo_img,create_time')->where($data)->where('is_not',0)->order('id desc')->paginate($size,false,
            [
                'var_page' => 'page',
            ]);
    }
    //新的分页
    public function news_article_lists($where,$start=10,$limit=10)
    {
        return $this->field('id,title,seo_img,create_time')->where($where)->where('is_not',0)->limit($start,$limit)->order('create_time desc')->select();
    }
    //阅读
    public function readList($map,$order){
        return $this->field('id,title,create_time')->where($map)->where('is_not',0)->order($order.' desc')->paginate(10);
    }
    //取单条数据
    public function getRow($field,$where)
    {
        $find=$this->field($field)->field('id,seo_click')->where($where)->where('is_not',0)->find();
        if(!empty($find)){
            $Article_get=Cache::store('redis')->get('seo_click'.$where['id']);
            if(empty($Article_get)){
                Cache::store('redis')->set('seo_click'.$where['id'],$find['seo_click']+1);
            }else{
                if($Article_get%6=='0'){
                    $find->seo_click=$Article_get+1;
                    $find->save();
                }
                Cache::store('redis')->inc('seo_click'.$where['id']);
            }
        }
        return $find;
    }
}
