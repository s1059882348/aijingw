<?php
namespace app\common\library;
use think\Request;
use think\Cache;
/**
 * Class TnCode
 * tncode 1.2 author:weiyingbin email:277612909@qq.com
 */

class Tncode1
{
    public $im = null;
    public $im_fullbg = null;
    public $im_bg = null;
    public $im_slide = null;
    public $bg_width = 240;
    public $bg_height = 150;
    public $mark_width = 50;
    public $mark_height = 50;
    public $bg_num = 6;
    public $_x = 0;
    public $_y = 0;
    public $expire = 600;//验证码时间
    //容错象素 越大体验越好，越小破解难道越高
    public $_fault = 4;
    public $img_url;
    public $captcha_key;
    public $redis;

    public function __construct()
    {
        $this->img_url = ROOT_PATH.'/public/ui/img/captcha/';//图片地址
        $this->captcha_key = Request::instance()->request('captcha_key');//key
        if(empty($this->captcha_key))exit();//为空下面不执行
        $this->captcha_key = 'captcha_key_'.md5($this->captcha_key);
        $this->redis  = Cache::store('redis');

    }

    public function make(){
        $this->_init();
        $this->_createSlide();
        $this->_createBg();
        $this->_merge();
        $this->_imgout();
        $this->_destroy();
    }

    function check($code='',$d=false){
        // 验证码不能为空
        $secode = $this->redis->get($this->captcha_key);
        if (empty($code) || empty($secode)) {
            return false;
        }
        // session 过期
        if (time() - $secode['verify_time'] > $this->expire) {
            $this->redis->rm($this->captcha_key);
            return false;
        }

        if (abs($secode['verify_code']-$code)<=$this->_fault) {
            //成功后是否删除
            if($d)$this->redis->rm($this->captcha_key);
            return true;
        }else{
            $secode['tn_code_err']+=1;
            $this->redis->set($this->captcha_key,$secode,$this->expire);
            if($secode['tn_code_err']>3){
                $this->redis->rm($this->captcha_key);
            }
        }

        return false;
    }

    private function _init(){
        $bg = mt_rand(1,$this->bg_num);
        $file_bg = $this->img_url.$bg.'.png';
        $this->im_fullbg = imagecreatefrompng($file_bg);
        $this->im_bg = imagecreatetruecolor($this->bg_width, $this->bg_height);
        imagecopy($this->im_bg,$this->im_fullbg,0,0,0,0,$this->bg_width, $this->bg_height);
        $this->im_slide = imagecreatetruecolor($this->mark_width, $this->bg_height);
        $secode                = [];
        $secode['verify_code'] = $this->_x = mt_rand(50,$this->bg_width-$this->mark_width-1); // 把校验码保存到session
        $secode['verify_time'] = time(); // 验证码创建时间
        $secode['tn_code_err'] = 0; // 错误次数
        $this->redis->set($this->captcha_key,$secode,$this->expire);
        ob_start();
        $this->_y = mt_rand(0,$this->bg_height-$this->mark_height-1);
//        $this->_y = 88;
    }

    private function _destroy(){
        imagedestroy($this->im);
        imagedestroy($this->im_fullbg);
        imagedestroy($this->im_bg);
        imagedestroy($this->im_slide);
    }
    private function _imgout(){
        if(!Request::instance()->get('nowebp') && function_exists('imagewebp')){//优先webp格式，超高压缩率
            $type = 'webp';
            $quality = 40;//图片质量 0-100
        }else{
            $type = 'png';
            $quality = 7;//图片质量 0-9
        }
        header('Content-Type: image/'.$type);
        $func = "image".$type;
        $func($this->im,null,$quality);
    }
    private function _merge(){
        $this->im = imagecreatetruecolor($this->bg_width, $this->bg_height*3);
        imagecopy($this->im, $this->im_bg,0, 0 , 0, 0, $this->bg_width, $this->bg_height);
        imagecopy($this->im, $this->im_slide,0, $this->bg_height , 0, 0, $this->mark_width, $this->bg_height);
        imagecopy($this->im, $this->im_fullbg,0, $this->bg_height*2 , 0, 0, $this->bg_width, $this->bg_height);
        imagecolortransparent($this->im,0);//16777215
    }

    private function _createBg(){
        $file_mark = $this->img_url.'mark.png';
        $im = imagecreatefrompng($file_mark);
        header('Content-Type: image/png');
        imagecolortransparent($im,0);
        imagecopy($this->im_bg, $im, $this->_x, $this->_y  , 0  , 0 , $this->mark_width, $this->mark_height);
        imagedestroy($im);
    }

    private function _createSlide(){
        $file_mark = $this->img_url.'mark2.png';
        $img_mark = imagecreatefrompng($file_mark);
        imagecopy($this->im_slide, $this->im_fullbg,0, $this->_y , $this->_x, $this->_y, $this->mark_width, $this->mark_height);
        imagecopy($this->im_slide, $img_mark,0, $this->_y , 0, 0, $this->mark_width, $this->mark_height);
        imagecolortransparent($this->im_slide,0);
        imagedestroy($img_mark);
    }
}
