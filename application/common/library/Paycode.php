<?php

namespace app\common\library;
/**
 * 付款码
 */
use think\Cache;
class Paycode
{
    /**
     * 设置并获取付款码
     */
    public static function set_code($uid,$md_id,$time=60){
        $u_code=Cache::store('redis')->get("user{$uid}_pay_code");
        //如果当前有未清除的付款码缓存,先清除
        if(!empty($u_code)){
            Cache::store('redis')->rm("user{$uid}_pay_code");
            Cache::store('redis')->rm("md_{$md_id}_code_".$u_code);
        }
        $code = mt_rand(1000,9999);
        $res=Cache::store('redis')->get("md_{$md_id}_code_".$code);
        if(!empty($res)){
            self::set_code($uid,$time);
        }
        Cache::store('redis')->set("user{$uid}_pay_code",$code,$time);
        Cache::store('redis')->set("md_{$md_id}_code_".$code,['uid'=>$uid],$time);
        return $code;
    }
    //验证付款码，并返回用户UID
    public static function check_code($code,$md_id){
        $str = "md_{$md_id}_code_".$code;
        $res=Cache::store('redis')->get($str);
        if(empty($res)){
            return ['code'=>0,'msg'=>'付款码错误或用户不属于该门店'];
        }
        return ['code'=>1,'uid'=>$res['uid'],'msg'=>'ok'];
    }
    //清除付款码
    public static function rm_code($code,$md_id){
        $str = "md_{$md_id}_code_".$code;
        Cache::store('redis')->rm($str);
    }
}
