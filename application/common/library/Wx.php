<?php

namespace app\common\library;

use think\Hook;

/**
 * 微信服务类
 */
class Wx
{

    /**
     * 小程序 appId
     * @var string
     */
    protected static $appid = 'wx95446202ec7c60a8';

    /**
     *  小程序密钥AppSecret
     * @var string
     */
    protected static $secret = '507960131bc93953f565c563422297d2';



    /**
     * 微信登录code验证,获取到微信ID
     */
    public static function jscode2session($code)
    {
        $url = 'https://api.weixin.qq.com/sns/jscode2session?appid='.self::$appid.'&secret='.self::$secret.'&js_code='.$code.'&grant_type=authorization_code';
        $data = curl_request($url);
        if(empty($data)){
            return ['msg'=>'服务器繁忙','code'=>0];
        }
        $data = json_decode($data,true);
        //错误码不存在，则成功
        if(empty($data['errcode'])){
            $dd  = [
                'openid'  =>  $data['openid'],//用户唯一标识-当前小程序
                'session_key'  =>  $data['session_key'],//会话密钥
                'unionid'  =>  empty($data['unionid'])?'':$data['unionid']//用户在开放平台的唯一标识符
            ];
            return ['msg'=>'请求成功','code'=>1,'data'=>$dd];
        }
        switch ($data['errcode']){
            case '-1':
                $d = ['msg'=>'系统繁忙，请稍候再试','code'=>0];
                break;
            case '40029':
                $d = ['msg'=>'无效参数','code'=>0];
                break;
            case '45011':
                $d = ['msg'=>'频率超限','code'=>0];
                break;
            default:
                $d = ['msg'=>'系统繁忙','code'=>0];
                break;
        }
        return $d;
    }


    /**
     * 检验数据的真实性，并且获取解密后的明文.
     * @param $encryptedData string 加密的用户数据
     * @param $iv string 与用户数据一同返回的初始向量
     * @param $sessionKey string
     *
     * @return array
     */
    public function decryptData( $encryptedData, $iv,$sessionKey )
    {
        if (strlen($sessionKey) != 24) {
            return ['code'=>0];
        }
        $aesKey=base64_decode($sessionKey);


        if (strlen($iv) != 24) {
            return ['code'=>0];
        }
        $aesIV=base64_decode($iv);

        $aesCipher=base64_decode($encryptedData);

        $result=openssl_decrypt( $aesCipher, "AES-128-CBC", $aesKey, 1, $aesIV);

        $dataObj=json_decode( $result );
        if( $dataObj  == NULL )
        {
            return ['code'=>2];
        }
        if( $dataObj->watermark->appid != self::$appid )
        {
            return ['code'=>3];
        }
        return ['code'=>1,'phone'=>$dataObj->purePhoneNumber];
    }
}
