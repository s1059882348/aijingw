<?php

namespace app\admin\controller;

use app\common\controller\Backend;
use app\common\model\Liuyan;

/**
 * banner
 *
 * @icon fa fa-circle-o
 */
class Ly extends Backend
{

    /**
     * 模型对象
     */
    protected $relationSearch = false;//是否是关联查询

    public function _initialize()
    {
        parent::_initialize();
        $this->model          = new Liuyan;
    }



    /**
     * 查看
     */
    public function index()
    {
        $this->request->filter(['strip_tags']);
        if ($this->request->isAjax())
        {
            //如果发送的来源是Selectpage，则转发到Selectpage
            if ($this->request->request('keyField'))
            {
                return $this->selectpage();
            }
            list($where, $sort, $order, $offset, $limit) = $this->buildparams();
            $total = $this->model
                ->where($where)
                ->order($sort, $order)
                ->count();
            $list = $this->model
                ->where($where)
                ->order($sort, $order)
                ->limit($offset, $limit)
                ->select();
            $result = array("total" => $total, "rows" => $list);
            return json($result);
        }
        return $this->view->fetch();
    }


    public function get_field()
    {
        return $this->model->status1;
    }

    public function cl($ids = NULL)
    {
        if($this->request->isPost())
        {
            $row = $this->model->get($ids);
            $row->status=1;
            if($row->save()){
                $this->success('操作成功');
            }else{
                $this->error('失败');
            }
        }
    }

    public function to_content($ids = NULL)
    {
        $row = $this->model->get($ids);
        if (!$row)
            $this->error(__('No Results were found'));
        if ($this->request->isPost()) {
            $to_content = $this->request->post("to_content");
            if ($to_content) {
                try {
                    $row->to_content = $to_content;
                    $row->status = 1;
                    if($row->save()){
                        $this->success('操作成功');
                    }else{
                        $this->error('失败');
                    }
                } catch (\think\exception\PDOException $e) {
                    $this->error($e->getMessage());
                } catch (\think\Exception $e) {
                    $this->error($e->getMessage());
                }
            }
            $this->error(__('Parameter %s can not be empty', ''));
        }
        $this->view->assign("row", $row);
        return $this->view->fetch();
    }


}
