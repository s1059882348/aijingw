<?php

namespace app\index\controller;

use app\common\controller\Frontend;
use app\common\model\Product as Product1;
use app\common\model\ProductType;
class Product extends Frontend
{

    protected $noNeedLogin = '*';
    protected $noNeedRight = '*';
    protected $layout = '';

    /**
     * 店面展示
     * */
    public function index()
    {
        if(isMobile()){
            header('Location:'.url('m/Product/index'));
        }
        $type_id = $this->request->param('type_id');
        $map = [];
        $ProductTypeList = ProductType::column('type_name,id','type_jc');
        if($type_id && isset($ProductTypeList[$type_id])){
            $map['type_id']=$ProductTypeList[$type_id]['id'];
        }
        $list = Product1::getList($map);
        $this->view->assign('ProductTypeList',$ProductTypeList);
        $this->view->assign('list',$list);
        $this->view->assign('current',7);
        return $this->view->fetch();
    }

    /**
     * 店面详情
     * */
    public function product_show($id)
    {
        if(empty($id)){
            $this->error('参数错误');
        }
        if(isMobile()){
            header('Location:'.url('m/Product/product_show',['id'=>$id]));
        }
        $row = Product1::getInfo(['id'=>$id]);
        if(empty($row))$this->error('参数错误');
        $ProductType=ProductType::where('id',$row['type_id'])->find();
        $this->view->assign('row',$row);
        $this->view->assign('ProductType',$ProductType);
        $list = Product1::getList([],5);
        $this->view->assign('list',$list);
        $this->view->assign('current',7);
        return $this->view->fetch();
    }


}
