<?php

namespace app\common\model;

use think\Model;
use traits\model\SoftDelete;

/**
 * 消息模型
 */
class UserMsg Extends Model
{
    use SoftDelete;
    protected $deleteTime = 'delete_time';
    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;

    /**
     * 修改为已读
     *
     * @param $id int 消息ID
     * @return mixed
     * Date: 2019/6/6
     * Time: 9:51
     * Author: 谢志安
     */
    public static function updateStatus($id){
        return self::where('id',$id)->save(['status'=>1]);
    }

    /**
     * 新增消息
     *
     * @param $uid int 用户ID
     * @param $title string 消息标题
     * @param $content string 消息内容
     * @return mixed
     * Date: 2019/6/6
     * Time: 9:55
     * Author: 谢志安
     */
    public static function addLog($uid,$title,$content){
        $create=self::create([
            'uid'     => $uid,
            'title'   => $title,
            'content' => $content
        ]);
        return $create->id;
    }

    /**
     * 账户中心获取的消息
     *
     * @param $uid  int 用户id
     * @param int $size 条数
     * @return mixed
     * Date: 2019/6/6
     * Time: 9:59
     * Author: 谢志安
     */
    public static function getList($uid,$size=5){
        return self::limit($size)->where('uid',$uid)->order('id desc')->select();
    }
}
