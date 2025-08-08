<?php

namespace app\common\model;

use think\Model;
use traits\model\SoftDelete;
/**
 * 线下充值记录
 */
class RechargeXx Extends Model
{

    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;
    use SoftDelete;
    protected $deleteTime = 'delete_time';
    protected $insert = ['ip'];
    public $status1 = [1=>'成功',0=>'待审',2=>'失败'];
    public $types1 = [1=>'支付宝',0=>'微信支付',2=>'线下充值'];
    protected function setIpAttr()
    {
        return request()->ip();
    }
    public function getStatusAttr($value)
    {
        return $this->status1[$value];
    }
    public function getTypesAttr($value)
    {
        return $this->types1[$value];
    }
    public function guser()
    {
        return $this->hasOne('User','id','uid')->field('id,mobile');
    }
    //用户充值记录
    public static function getUList($map,$limit=10)
    {
        return self::where($map)
            ->order('id','desc')
            ->field('id,uid,recharge_img,money,status,types,create_time')
            ->paginate($limit);
    }
    /**
     * 新增记录
     *
     * @param $uid int 用户ID
     * @param $money float 金额
     * @param $types int 充值类型
     * @param $log_id int 订单ID
     * @param $md_id int 门店ID
     * @return mixed
     * Date: 2019/6/6
     * Time: 9:55
     * Author: 谢志安
     */
    public static function addLog($uid,$money,$log_id,$types,$md_id=0){
        $create=self::create([
            'uid'     => $uid,
            'money'   => $money,
            'status'   => 1,
            'types'   => $types,
            'md_id'   => $md_id,
            'log_id'   => $log_id
        ]);
        return $create->id;
    }
}
