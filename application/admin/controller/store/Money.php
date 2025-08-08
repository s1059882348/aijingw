<?php

namespace app\admin\controller\store;

use app\common\controller\Backend;
use think\Db;
use app\common\model\StoreMoneyLog;
use app\common\model\Store;

/**
 * 商家资金统计
 *
 * @icon fa fa-circle-o
 */
class Money extends Backend
{


    protected $model = null;
    protected $relationSearch = true;//是否关联查询
    protected $noNeedLogin = ['*'];
    protected $noNeedRight = ['*'];

    public function _initialize()
    {
        parent::_initialize();
        $this->model = new StoreMoneyLog;
        $md_list= Store::column('store_name','id');
        $this->assignconfig('md_list', $md_list);
    }

    /**
     * 默认生成的控制器所继承的父类中有index/add/edit/del/multi五个基础方法、destroy/restore/recyclebin三个回收站方法
     * 因此在当前控制器中可不用编写增删改查的代码,除非需要自己控制这部分逻辑
     * 需要将application/admin/library/traits/Backend.php中对应的方法复制到当前控制器,然后进行修改
     */



    /**
     * 查看
     */
    public function index()
    {

        if ($this->request->isAjax()) {
            //如果发送的来源是Selectpage，则转发到Selectpage
            if ($this->request->request('keyField')) {
                return $this->selectpage();
            }
            list($map, $sort, $order, $offset, $limit) = $this->buildparams();

            $total=$this->model
                ->field("FROM_UNIXTIME(`create_time`,'%Y-%m-%d') days,COUNT(id) id_num,SUM(affect_money) money_sum")
                ->where($map)
                ->where('type',4)
                ->group('days')
                ->order('days','desc')
                ->count();
            $list1 = $this->model
                ->field("FROM_UNIXTIME(`create_time`,'%Y-%m-%d') days,COUNT(id) id_num,SUM(affect_money) money_sum,SUM(original_price) money_sum1")
                ->where($map)
                ->where('type',4)
                ->group('days')
                ->order('days','desc')
                ->limit($offset, $limit)
                ->select();

            //优惠券
            $list2 = $this->model
                ->field("FROM_UNIXTIME(`create_time`,'%Y-%m-%d') days,COUNT(id) num")
                ->where($map)
                ->where('type',4)
                ->where('is_yh1',1)
                ->group('days')
                ->order('days','desc')
                ->limit($offset, $limit)
                ->select();
            //满减
            $list3 = $this->model
                ->field("FROM_UNIXTIME(`create_time`,'%Y-%m-%d') days,COUNT(id) num")
                ->where($map)
                ->where('type',4)
                ->where('is_yh1',2)
                ->group('days')
                ->order('days','desc')
                ->limit($offset, $limit)
                ->select();

            //礼品券
            $list4 = $this->model
                ->field("FROM_UNIXTIME(`create_time`,'%Y-%m-%d') days,COUNT(id) num")
                ->where($map)
                ->where('type',4)
                ->where('is_yh1',3)
                ->group('days')
                ->order('days','desc')
                ->limit($offset, $limit)
                ->select();
            //折扣
            $list5 = $this->model
                ->field("FROM_UNIXTIME(`create_time`,'%Y-%m-%d') days,COUNT(id) num")
                ->where($map)
                ->where('type',4)
                ->where('is_yh',1)
                ->group('days')
                ->order('days','desc')
                ->limit($offset, $limit)
                ->select();
            $arr2 = [];
            foreach ($list2 as $k1=>$v1){
                $arr2[$v1['days']] = $v1['num'];
            }
            $arr3 = [];
            foreach ($list3 as $k2=>$v2){
                $arr3[$v2['days']] = $v2['num'];
            }
            $arr4 = [];
            foreach ($list4 as $k3=>$v3){
                $arr4[$v3['days']] = $v3['num'];
            }
            $arr5 = [];
            foreach ($list5 as $k5=>$v5){
                $arr5[$v5['days']] = $v5['num'];
            }
            $list = [];
            foreach ($list1 as $k=>$v){
                $list[] = [
                    'days' =>   $v['days'],
                    'id_num' =>   $v['id_num'],
                    'money_sum' =>   $v['money_sum'],
                    'money_sum1' =>   $v['money_sum1'],
                    'num2' =>   isset($arr2[$v['days']])?$arr2[$v['days']]:0,//优惠券
                    'num3' =>   isset($arr3[$v['days']])?$arr3[$v['days']]:0,//满减
                    'num4' =>   isset($arr4[$v['days']])?$arr4[$v['days']]:0,//礼品券
                    'num5' =>   isset($arr5[$v['days']])?$arr5[$v['days']]:0,//折扣
                ];
            }

            $result = array("total" => $total, "rows" => $list,'where'=>$map);

            return json($result);
        }
        return $this->view->fetch();
    }

}
