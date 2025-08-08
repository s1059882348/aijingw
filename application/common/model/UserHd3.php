<?php

namespace app\common\model;

use think\Model;
use traits\model\SoftDelete;
/**
 * 用户礼品
 */
class UserHd3 Extends Model
{

    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;
    use SoftDelete;
    protected $deleteTime = 'delete_time';

    //小程序 门店详情 领取
    public static function getInfo($hd_id,$user_id){
        return self::where('hd3_id',$hd_id)
            ->where('user_id',$user_id)
            ->find();
    }

    /**
     * 新增
     *
     * @param $uid int 用户ID
     * @param $gift string 礼品名称
     * @param $hd_id int 活动ID
     * @param $expired_time int 到期时间
     * @return mixed
     * Date: 2019/6/6
     * Time: 9:55
     * Author: 谢志安
     */
    public static function addHd($uid,$hd_id,$gift,$expired_time){
        $create=self::create([
            'user_id'            => $uid,
            'gift'          => $gift,
            'hd3_id'         => $hd_id,
            'expired_time' => $expired_time,
        ]);
        return $create->id;
    }

}
