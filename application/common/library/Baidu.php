<?php

namespace app\common\library;
/**
 * 百度相关类20190312
 */
class Baidu
{
    /**
     * @return bool|mixed
     * @param $urls array 推送的链接集合
     * 推送熊掌推送文章
     */
    public static function curl_data($urls,$urls1){
        $m_day_url='http://data.zz.baidu.com/urls?site=https://m.aijingw.com&token=A1eqjs8epMiR8juZ';//天推送地址
        $pc_day_url='http://data.zz.baidu.com/urls?site=https://www.aijingw.com&token=A1eqjs8epMiR8juZ';//天推送地址
        self::cc($pc_day_url,$urls);
        $result=self::cc($m_day_url,$urls1);
        if(!empty($result)){
            $re_data=json_decode($result,true);
            return $re_data;
        }else{
            return false;
        }
    }
    public static function cc($api,$urls){
        $ch = curl_init();
        $options =  array(
            CURLOPT_URL => $api,
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POSTFIELDS => implode("\n", $urls),
            CURLOPT_HTTPHEADER => array('Content-Type: text/plain'),
        );
        curl_setopt_array($ch, $options);
        $result = curl_exec($ch);
        curl_close($ch);
        return $result;
    }
}
