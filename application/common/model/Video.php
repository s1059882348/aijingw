<?php
namespace app\common\model;
use think\Model;
use think\Db;
use traits\model\SoftDelete;
use think\Cache;
/**
 * 小程序视频
 */
class Video Extends Model
{
    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;
    use SoftDelete;
    protected $deleteTime = 'delete_time';

    protected function getVideoUrlAttr($value)
    {
        if(filter_var($value,FILTER_VALIDATE_URL))return $value;
        return 'https://www.aijingw.com'.$value;
    }
    protected function getCreateTimeAttr($value)
    {
        return date('m-d',$value);
    }
    public static function getList($map=[],$limit=10){
        return self::where($map)->order('sort_order','desc')->order('id','desc')->paginate($limit);
    }

    public static function getList1($map=[],$limit=10){
        return self::where($map)->field('video_url,id,title,create_time,click')->order('sort_order','desc')->order('id','desc')->paginate($limit);
    }
    public static function getData1($map=[]){
        return self::where($map)->order('sort_order','desc')->order('id','desc')->find();
    }

    //取单条数据
    public function getRow($id,$field='')
    {
        $find=$this->field($field)->field('id,click')->find($id);
        if(!empty($find)){
            $cache_key = 'video_click'.$id;
            $Article_get=Cache::store('redis')->get($cache_key);
            if(empty($Article_get)){
                Cache::store('redis')->set($cache_key,$find['click']+1);
            }else{
                if($Article_get%6=='0'){
                    $find->click=$Article_get+1;
                    $find->save();
                }
                Cache::store('redis')->inc($cache_key);
            }
        }
        return $find;
    }

}
