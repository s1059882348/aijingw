<?php

namespace app\admin\controller\money;

use app\common\controller\Backend;
use app\common\model\Withdrawal as Withdrawal1;
use app\common\model\UserMoney;
use app\common\model\UserMsg;
use think\Db;


/**
 * 提现管理
 *
 * @icon fa fa-circle-o
 */
class Withdrawal extends Backend
{


    protected $model = null;
    protected $relationSearch = true;//是否关联查询
    protected $noNeedLogin = ['*'];
    protected $noNeedRight = ['*'];

    public function _initialize()
    {
        parent::_initialize();
        $this->model = new Withdrawal1;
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
            list($where, $sort, $order, $offset, $limit) = $this->buildparams();
            $total = $this->model
                ->with('guser')
                ->where($where)
                ->order($sort, $order)
                ->count();

            $list = $this->model
                ->with('guser,gbank')
                ->where($where)
                ->order('status asc')
                ->order('id desc')
                ->order($sort, $order)
                ->limit($offset, $limit)
                ->select();

            $list = collection($list)->toArray();
            $result = array("total" => $total, "rows" => $list,'where'=>$where);

            return json($result);
        }
        return $this->view->fetch();
    }
    /**
     * 审核通过
     */
    public function by($ids)
    {
        Db::startTrans();
        $row = $this->model->get($ids);
        try {
            $UserMoney           = UserMoney::get($row->uid);
            UserMoney::up_money($UserMoney,0,-$row['money'],3,'提现成功');
            $row->status = 1;
            $row->save();
            UserMsg::addLog($row->uid,'您的提现审核通过','您的提现审核通过');
            Db::commit();
        } catch (Exception $e) {
            Db::rollback();
            $this->error('审核失败');
        }
        $this->success('审核成功');
    }
    /**
     * 审核不通过
     */
    public function fail($ids)
    {
        if($this->request->isPost())
        {
            Db::startTrans();
            $row = $this->model->get($ids);
            try {
                $UserMoney           = UserMoney::get($row->uid);
                UserMoney::up_money($UserMoney,$row['money'],-$row['money'],4,'提现失败,余额退回:'.$row->money.'元,可提现额度返回',0,$row['money']);
                $row->status = 2;
                $row->save();
                UserMsg::addLog($ids,'您的提现审核不通过','您的提现审核不通过');
                Db::commit();
            } catch (Exception $e) {
                Db::rollback();
                $this->error('审核失败');
            }
            $this->success('审核成功');
        }
    }
}
