<?php

namespace app\common\model;

use think\Model;
use think\Cache;
use traits\model\SoftDelete;
class DmzsInfo extends Model
{
    // 自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    use SoftDelete;
    protected $deleteTime = 'delete_time';
    // 追加属性
    protected $append = [

    ];

    //取最新
    public function getIndex($size=20){
        return $this
            ->field('dmzs_name,img,click,id')
            ->order('sort_order','desc')
            ->order('id','desc')
            ->limit($size)
            ->select();
    }

    //取最新
    public function getList($size=10){
        return $this
            ->field('dmzs_name,keyword,description,content,img,sort_order,click,create_time,id')
            ->order('id','desc')
            ->order('sort_order','desc')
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

    //取单条数据
    public function getRow($id,$field)
    {
        $find=$this->field($field)->field('id,click')->where('id',$id)->find();
        if(!empty($find)){
            $Article_get=Cache::store('redis')->get('dmzs_click'.$id);
            if(empty($Article_get)){
                Cache::store('redis')->set('dmzs_click'.$id,$find['click']+1);
            }else{
                if($Article_get%6=='0'){
                    $find->click=$Article_get+1;
                    $find->save();
                }
                Cache::store('redis')->inc('dmzs_click'.$id);
            }
        }
        return $find;
    }
}
