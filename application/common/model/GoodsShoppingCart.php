<?php
namespace app\common\model;
use think\Model;
use traits\model\SoftDelete;
/**
 * 商品购物车信息
 */
class GoodsShoppingCart Extends Model
{

    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = false;
    use SoftDelete;
    protected $deleteTime = 'delete_time';

    protected function getShoppingCartAttr($value)
    {
        if(empty($value))return $value;
        return unserialize($value);
    }

    //用户ID 规格ID 数量 未使用
    public static function add($uid,$specs_id,$num){
        $info = self::find($uid);
        if(empty($info)){
            $shopping_cart[$specs_id]['num'] =  $num;
            return self::create([
                'user_id'  =>  $uid,
                'shopping_cart'  =>  serialize($shopping_cart),
            ]);
        }else{
            if(isset($info->shopping_cart[$specs_id])){
                $info->shopping_cart[$specs_id]['num'] += $num;
            }else{
                $info->shopping_cart[$specs_id]['num'] = $num;
            }
            $info->shopping_cart = serialize($info->shopping_cart);
            return $info->save();
        }
    }

    //用户ID 购物车数组
    public static function addArr($uid,$arr){
        $info = self::find($uid);
        if(empty($info)){
            self::create([
                'user_id'  =>  $uid,
                'shopping_cart'  =>  serialize($arr),
            ]);
        }else{
            $shopping_cart = $info->shopping_cart;
            foreach ($arr as $key=>$value){
                if(isset($value['is_remove']) && $value['is_remove']==true){
                    unset($shopping_cart[$key]);
                    continue;
                }
                if(isset($shopping_cart[$key])){
                    $shopping_cart[$key]['num'] += $value['num'];
                }else{
                    $shopping_cart[$key]['num'] = $value['num'];
                }
                if($shopping_cart[$key]['num']>99){
                    $shopping_cart[$key]['num'] = 99;
                }
                if($shopping_cart[$key]['num']<1){
                    $shopping_cart[$key]['num'] = 1;
                }
            }
            $info->shopping_cart = serialize($shopping_cart);
            $info->save();
        }
        $info = self::find($uid);
        return $info->shopping_cart;
    }

}
