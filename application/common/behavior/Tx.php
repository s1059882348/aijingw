<?php
namespace app\common\behavior;

use think\Config;

class Tx
{
    /**
     * 发送短信
     * @param $params object 发送短信的对象
     * @return bool
     */
    public function smsSend(&$params){
        //return true;
        $username = 'szxwkj';
        $password = 'szxwkj@2019';
        $timestamp = time();
        $sms_register=Config::get('site.sms_'.$params->event);//取注册的
        $content=str_replace( array("#CODE#"), array($params->code ),$sms_register );
        $post_data = [
            'username'=>iconv("utf-8","gb2312//IGNORE",$username),
            'password'=>MD5($password.date('Y-m-d H:i:s',$timestamp)),
            'mobiles' => $params->mobile,
            'content' => iconv("utf-8","gb2312//IGNORE",$content),
            'timestamp' => date('Y-m-d H:i:s',$timestamp),
        ];
        $post_url = 'http://api.sms1086.com/Api/verifycode.aspx';
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $post_url);
        curl_setopt($curl, CURLOPT_HEADER, 0);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($post_data));
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);//绕过ssl验证
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        $data = curl_exec($curl);
        curl_close($curl);
        //$data = 'result=0&balance=20048&linkid=D9141BC28036462B8F295A93D6970F79&description=%b7%a2%cb%cd%b6%cc%d0%c5%b3%c9%b9%a6';
        parse_str($data, $paramete);
        if($paramete['result'] == '0')
        {
            return true;
        } else
        {
            return false;
        }
    }

    /**
     * 发送通知
     *
     * @param $mobile
     * @param $content
     * @return bool
     * Date: 2019/6/12
     * Time: 16:13
     * Author: 谢志安
     */
    public static function notice($mobile,$content){
        $username = 'szxwkj';
        $password = 'szxwkj@2019';
        $timestamp = time();
        $post_data = [
            'username'=>iconv("utf-8","gb2312//IGNORE",$username),
            'password'=>MD5($password.date('Y-m-d H:i:s',$timestamp)),
            'mobiles' => $mobile,
            'content' => iconv("utf-8","gb2312//IGNORE",$content),
            'timestamp' => date('Y-m-d H:i:s',$timestamp),
        ];
        $post_url = 'http://api.sms1086.com/Api/Send.aspx';
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $post_url);
        curl_setopt($curl, CURLOPT_HEADER, 0);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($post_data));
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);//绕过ssl验证
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        $data = curl_exec($curl);
        curl_close($curl);
        //$data = 'result=0&balance=20048&linkid=D9141BC28036462B8F295A93D6970F79&description=%b7%a2%cb%cd%b6%cc%d0%c5%b3%c9%b9%a6';
        //dump($data);
        parse_str($data, $paramete);
//        if($paramete['result'] == '0')
//        {
//            return true;
//        } else
//        {
//            return false;
//        }
        return $paramete;
    }
}
