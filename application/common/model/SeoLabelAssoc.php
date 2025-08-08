<?php
namespace app\common\model;
use think\Model;
class SeoLabelAssoc extends Model
{
    public function SeoLabel(){
        return $this->hasOne('SeoLabel','id','label_id')->setEagerlyType(0);;
    }
    public function seoInfo(){
        return $this->hasOne('seoInfo','id','seo_info_id')->setEagerlyType(0);
    }
    public function getPopular($id_in){
        return $this->with('SeoLabel')->where('seo_info_id','in',$id_in)->group('label_id')->select();
    }

    public function getLabelArticleList($id,$size=10){
        return $this->alias('alc')
            ->field('a.id,a.title,a.seo_keyword,a.seo_content,a.seo_img,a.create_time')
            ->join('prefix_seo_info a','a.id=alc.seo_info_id','left')
            ->where('alc.label_id',$id)
            ->where('a.id','neq','')
            ->group('alc.seo_info_id')
            ->paginate($size);
    }
}