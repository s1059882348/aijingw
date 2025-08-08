<?php

namespace app\admin\controller;

use app\common\controller\Backend;
use app\common\model\Banner as BannerM;

/**
 * banner
 *
 * @icon fa fa-circle-o
 */
class Banner extends Backend
{

    /**
     * 模型对象
     */
    protected $relationSearch = false;//是否是关联查询

    public function _initialize()
    {
        parent::_initialize();
        $this->model          = new BannerM;
    }

    public function get_field()
    {
        $type=$this->request->get('type');
        return $this->model->$type;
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


    /**
     * 添加
     */
    public function add()
    {
        if ($this->request->isPost())
        {
            $params = $this->request->post("row/a", [], 'strip_tags');
            if ($params)
            {
                $result = $this->model->save($params);
                if ($result === FALSE)
                {
                    $this->error($this->model->getError());
                }
                $this->success('添加成功');
            }
            $this->error();
        }
        $this->view->assign('banner_status',$this->model->banner_status);
        $this->view->assign('banner_type',$this->model->banner_type);
        return $this->view->fetch();
    }


    /**
     * 编辑
     */
    public function edit($ids = NULL)
    {
        $row = $this->model->find($ids);
        if (!$row)
            $this->error(__('No Results were found'));
        $adminIds = $this->getDataLimitAdminIds();
        if (is_array($adminIds)) {
            if (!in_array($row[$this->dataLimitField], $adminIds)) {
                $this->error(__('You have no permission'));
            }
        }
        if ($this->request->isPost()) {
            $params = $this->request->post("row/a");
            if ($params) {
                try {
                    $result = $row->save($params);
                    if ($result !== false) {
                        $this->success();
                    } else {
                        $this->error($row->getError());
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
        $this->view->assign('banner_status',$this->model->banner_status);
        $this->view->assign('banner_type',$this->model->banner_type);
        return $this->view->fetch();
    }

}
