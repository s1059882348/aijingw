<?php

namespace app\common\model;

use think\Model;
use traits\model\SoftDelete;
/**
 * 用户优惠券
 */
class UserHd2 Extends Model
{

    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;
    use SoftDelete;
    protected $deleteTime = 'delete_time';
    public $status1 = ['未使用','已使用','已过期'];

    //小程序 门店详情 领取
    public static function getInfo($hd_id,$user_id){
        return self::where('hd2_id',$hd_id)
            ->where('user_id',$user_id)
            ->find();
    }

    //支付优惠券(后期做转门店,还要对源优惠券门店是否正确验证)
    public static function getUInfo($user_id){
        return self::where('user_id',$user_id)
            ->where('status',0)
            ->find();
    }
    //优惠券列表-小程序
    public static function getUList($user_id,$size=10){
        return self::alias('ud2')
            ->field('ud2.hd2_id,ud2.title,ud2.amount_satisfy,ud2.amount_less,ud2.status,ud2.create_time,ud2.expired_time,s.store_name')
            ->join('store_hd2 shd2','shd2.id=ud2.hd2_id','left')
            ->join('store s','shd2.md_id=s.id','left')
            ->where('ud2.user_id',$user_id)
            ->paginate($size);
    }
    //优惠券过期
    public static function upExpired(){
        return self::where('expired_time','lt',time())
            ->where('status',0)
            ->update(['status'=>2]);
    }

    /**
     * 新增
     *
     * @param $uid int 用户ID
     * @param $title string 优惠券名称
     * @param $hd2_id int 优惠券ID
     * @param $amount_satisfy int 满多少钱
     * @param $amount_less int 减多少钱
     * @param $expired_time int 到期时间
     * @return mixed
     * Date: 2019/6/6
     * Time: 9:55
     * Author: 谢志安
     */
    public static function addHd($uid,$hd2_id,$title,$amount_satisfy,$amount_less,$expired_time){
        $create=self::create([
            'user_id'            => $uid,
            'title'          => $title,
            'hd2_id'         => $hd2_id,
            'expired_time' => $expired_time,
            'amount_satisfy' => $amount_satisfy,
            'amount_less'    => $amount_less
        ]);
        return $create->id;
    }

}
