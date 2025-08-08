<?php
namespace app\common\model;
use think\Model;
use think\Db;

/**
 * 店面基本信息
 */
class StoreInfo Extends Model
{
    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';
    protected $insert = ['ip'];
    protected $update = ['ip'];
    public $md_status1 = [1=>'即将营业',0=>'营业中'];

    protected function setIpAttr()
    {
        return request()->ip();
    }
    protected function getMdImgsAttr($value)
    {
        if(empty($value))return $value;
        return explode(',',$value);
    }
    public function gstore()
    {
        return $this->hasOne('Store','id','id')->field('id,store_name,score,sales_num');
    }

    //
    public static function getList($map=[]){
        return self::with('gstore')->where('status',1)->where($map)->select();
    }

    //小程序 列表使用
    public static function getList1($map=[]){
        $time = time();
        return self::alias('si')
            ->field('si.id,s.store_name,s.score,s.sales_num,si.address,si.tel,si.md_status,si.md_img,si.store_locy,si.store_locx,hd1.mj_max,hd1.`mj_amonut`,hd2.`title` h2_title,hd3.`title` h3_title')
            ->join('store s','s.id=si.id')
            ->join('store_hd1 hd1',"hd1.md_id=si.`id` and hd1.time1<={$time} and hd1.time2>={$time} and hd1.status=0",'left')
            ->join('store_hd2 hd2',"hd2.md_id=si.`id` and hd2.time1<={$time} and hd2.time2>={$time} and hd2.status=0",'left')
            ->join('store_hd3 hd3',"hd3.md_id=si.`id` and hd3.time1<={$time} and hd3.time2>={$time} and hd3.status=0",'left')
            ->where('s.status',1)
            ->where($map)
            ->select();
    }
    //$store_locx经度 $store_locy纬度
    public static function getDistanceList($store_locx,$store_locy,$store_name=null,$city_id=null,$pages=0,$limit=10){
        $time = time();
        $limit1=$limit*$pages;
        $store_name_str = '';
        if($store_name){
            $store_name_str = 'and s.store_name like'.'"%'.$store_name.'%"';
        }
        if($city_id){
            $store_name_str = 'and si.city_id='.$city_id;
        }
        $sql = "SELECT 
                si.id,s.store_name,s.score,s.sales_num,si.address,si.tel,si.md_status,si.md_img,si.store_locy,si.store_locx,hd1.mj_max,hd1.`mj_amonut`,hd2.`title` h2_title,hd3.`title` h3_title,
                ROUND(6378.138*2*ASIN(SQRT(POW(SIN(({$store_locy}*PI()/180-si.store_locy*PI()/180)/2),2)+COS({$store_locy}*PI()/180)*COS(si.store_locy*PI()/180)*POW(SIN(({$store_locx}*PI()/180-si.store_locx*PI()/180)/2),2))),2)
                AS
                 distance
                FROM wawa_store_info si
                LEFT JOIN wawa_store s ON s.id=si.`id` 
                LEFT JOIN wawa_store_hd1 hd1 ON hd1.md_id=si.`id` and hd1.time1<={$time} and hd1.time2>={$time} and hd1.status=0
                LEFT JOIN wawa_store_hd2 hd2 ON hd2.md_id=si.`id` and hd2.time1<={$time} and hd2.time2>={$time} and hd2.status=0
                LEFT JOIN wawa_store_hd3 hd3 ON hd3.md_id=si.`id` and hd3.time1<={$time} and hd3.time2>={$time} and hd3.status=0
                WHERE s.status = 1 {$store_name_str}
                ORDER BY distance ASC
                LIMIT {$limit1},{$limit}";

        return Db::query($sql);
    }

    //最近门店
    public static function lately_store($store_locx,$store_locy){
        $sql = "SELECT 
                si.id,s.store_name,s.score,s.sales_num,si.address,si.tel,si.md_status,si.md_img,si.store_locy,si.store_locx,
                ROUND(6378.138*2*ASIN(SQRT(POW(SIN(({$store_locy}*PI()/180-si.store_locy*PI()/180)/2),2)+COS({$store_locy}*PI()/180)*COS(si.store_locy*PI()/180)*POW(SIN(({$store_locx}*PI()/180-si.store_locx*PI()/180)/2),2))),2)
                AS
                 distance
                FROM wawa_store_info si
                LEFT JOIN wawa_store s ON s.id=si.`id` 
                WHERE status = 1
                ORDER BY distance ASC
                LIMIT 1";
        return Db::query($sql);
    }


}
