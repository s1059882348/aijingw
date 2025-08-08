<?php

namespace app\admin\controller\store;

use app\common\controller\Backend;
use app\common\model\SmsGroupRecord;
use app\common\model\Store;
use think\Db;
use fast\Random;
use fast\Tree;
use think\Validate;
use app\common\model\StoreMoney;
use app\common\model\StoreRm;

/**
 * 商家管理
 *
 * @icon fa fa-circle-o
 */
class Index extends Backend
{


    protected $model = null;
    protected $relationSearch = true;//是否关联查询
    protected $noNeedLogin = [''];
    protected $noNeedRight = [''];

    public function _initialize()
    {
        parent::_initialize();
        $this->model = new Store;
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
                ->where($where)
                ->order($sort, $order)
                ->count();

            $list = $this->model
                ->where($where)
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
     * 添加
     */
    public function add()
    {
        if ($this->request->isPost()) {
            $this->token();
            $params = $this->request->post("row/a");
            if ($params) {
                if (!Validate::is($params['password'], '\S{6,16}')) {
                    $this->error(__("Please input correct password"));
                }
                Db::startTrans();
                try{
                    $params['salt'] = Random::alnum();
                    $params['password'] = md5(md5($params['password']) . $params['salt']);
                    $result = $this->model->validate('Store.add')->save($params);
                    if ($result === false) {
                        $this->error($this->model->getError());
                    }
                    StoreMoney::create(['md_id'=>$this->model->id], true);
                    StoreRm::setAdd($this->model->id);
                    // 提交事务
                    Db::commit();
                } catch (\Exception $e) {
                    $this->error('操作失败');
                    // 回滚事务
                    Db::rollback();
                }
                $this->success();
            }
            $this->error();
        }
        return $this->view->fetch();
    }

    /**
     * 编辑
     */
    public function edit($ids = null)
    {
        $row = $this->model->get(['id' => $ids]);
        if (!$row) {
            $this->error(__('No Results were found'));
        }

        if ($this->request->isPost()) {
            $this->token();
            $params = $this->request->post("row/a");
            if ($params) {
                if ($params['password']) {
                    if (!Validate::is($params['password'], '\S{6,16}')) {
                        $this->error(__("Please input correct password"));
                    }
                    $params['salt'] = Random::alnum();
                    $params['password'] = md5(md5($params['password']) . $params['salt']);
                } else {
                    unset($params['password'], $params['salt']);
                }
                //这里需要针对username和email做唯一验证
                $adminValidate = \think\Loader::validate('Store');
                $adminValidate->rule([
                    'username' => 'require|regex:\w{3,12}|unique:store,username,' . $row->id,
                    'password' => 'regex:\S{32}',
                ]);
                $result = $row->validate('Store.edit')->save($params);
                if ($result === false) {
                    $this->error($row->getError());
                }
                $this->success();
            }
            $this->error();
        }
        $this->view->assign("row", $row);
        return $this->view->fetch();
    }


}
