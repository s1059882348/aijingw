<?php

namespace app\admin\controller\product;

use app\common\controller\Backend;
use app\common\model\Product as Product1;
use app\common\model\ProductType;
use app\common\model\SeoKind;
use think\Db;


/**
 * 产品基本信息
 *
 * @icon fa fa-circle-o
 */
class Products extends Backend
{


    protected $model = null;
    protected $relationSearch = false;//是否关联查询
    protected $noNeedLogin = ['*'];
    protected $noNeedRight = ['*'];

    public function _initialize()
    {
        parent::_initialize();
        $this->model = new Product1;
        $kindGroup= ProductType::column('type_name','id');
        $this->assign('kindgroup', $kindGroup);
        $this->assignconfig('kindgroup', $kindGroup);
    }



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
                ->order('sort_order desc')
                ->order($sort, $order)
                ->limit($offset, $limit)
                ->select();

            $list = collection($list)->toArray();
            $result = array("total" => $total, "rows" => $list,'where'=>$where);

            return json($result);
        }
        return $this->view->fetch();
    }

}
