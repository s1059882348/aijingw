<?php

namespace app\store\controller;
use app\common\model\LeaseGoods;
use app\common\model\LeaseHistory;
use app\common\model\LeaseOther;
use app\common\model\Store as Store1;
use app\common\controller\Store;
use app\common\model\Product;
use think\Db;
use think\Loader;
class Goods extends Store
{

    protected $noNeedLogin = '';
    protected $noNeedRight = '*';
    protected $layout = '';

    public function _initialize()
    {
        parent::_initialize();
        $this->assign('curr',12);
    }

    public function goods_list(){
        return $this->view->fetch();
    }

    public function get_list(){
        $LeaseGoods = new LeaseGoods;
        $map['store_id'] = $this->auth->id;
        $limit = $this->request->request('limit');
        $list=$LeaseGoods->getList($map,$limit);
        $this->success('ok','',$list);
    }

    //还未增加操作记录
    public function xiajia(){
        $id = $this->request->post('id');
        if(empty($id)){
            $this->error('参数错误');
        }
        $LeaseGoods = new LeaseGoods;
        $LeaseGoodsRes = $LeaseGoods->get($id);
        if(empty($LeaseGoodsRes)){
            $this->error('参数错误1');
        }
        if($LeaseGoodsRes->store_id != $this->auth->id){
            $this->error('只能操作自己的商品');
        }
        $LeaseGoodsRes->goods_status = $LeaseGoodsRes->getData('goods_status')==1?2:1;
        $LeaseGoodsRes->save();
        $this->success('操作成功');
    }

    public function add(){
        $Store1 = new Store1;
        $Store1Res=$Store1->find($this->auth->id);
        if($this->request->isPost()){
            $data  = $this->request->only(['goods_img','goods_tel','goods_deposit','goods_name','price','price_all','price_load','spec_config'],'post');
            $data['content'] = $_POST['content'];
            $spec_config = '';
            $spec_config_arr = [];
            if($data['spec_config']){
                foreach($data['spec_config']['key'] as $key_index=>$key_value){
                    $spec_config_arr[$key_value] = $data['spec_config']['value'][$key_index];
                }
                $spec_config = json_encode($spec_config_arr,JSON_UNESCAPED_UNICODE);
            }
            $validata = Loader::validate('Goodsadd');
            if(!$validata->check($data)){
                $this->error(__($validata->getError()));
            }
            $LeaseGoods = new LeaseGoods;
            $LeaseGoods->store_id = $this->auth->id;//商家ID
            $LeaseGoods->goods_name = $data['goods_name'];//商品名称
            $LeaseGoods->goods_img = $data['goods_img'];//商品缩略图
            $LeaseGoods->price = $data['price'];//现价(优惠价)/天
            $LeaseGoods->price_load = $data['price_load'];//原价
            $LeaseGoods->price_all = $data['price_all'];//官方售价
            $LeaseGoods->goods_tel = $data['goods_tel']?:$Store1Res->tel;//联系电话
            $LeaseGoods->goods_deposit = $data['goods_deposit'];//保证金
            $LeaseGoods->spec_config = $spec_config;//规格
            $LeaseGoods->save();
            $LeaseOther = new LeaseOther;
            $LeaseOther->lease_id = $LeaseGoods->id;
            $LeaseOther->content = $data['content'];
            $LeaseOther->save();
            $this->success('操作成功');
        }
        $this->view->assign('Store1Res',$Store1Res);
        return $this->view->fetch();
    }

    public function edit(){
        $id = $this->request->get('id');
        if(empty($id)){
            $this->error('参数错误');
        }
        $LeaseGoods = new LeaseGoods;
        $LeaseGoodsRes = $LeaseGoods->get($id);
        if(empty($LeaseGoodsRes)){
            $this->error('参数错误1');
        }
        if($LeaseGoodsRes->store_id != $this->auth->id){
            $this->error('只能操作自己的商品');
        }
        $LeaseOther = new LeaseOther;
        $LeaseOtherRes = $LeaseOther->get($LeaseGoodsRes->id);
        if($this->request->isPost()){
            $data  = $this->request->only(['goods_img','goods_tel','goods_deposit','goods_name','price','price_all','price_load','spec_config'],'post');
            $data['content'] = $_POST['content'];
            $spec_config = '';
            $spec_config_arr = [];
            if($data['spec_config']){
                foreach($data['spec_config']['key'] as $key_index=>$key_value){
                    $spec_config_arr[$key_value] = $data['spec_config']['value'][$key_index];
                }
                $spec_config = json_encode($spec_config_arr,JSON_UNESCAPED_UNICODE);
            }
            $validata = Loader::validate('Goodsadd');
            if(!$validata->check($data)){
                $this->error(__($validata->getError()));
            }
            $LeaseHistory = new LeaseHistory;
            $LeaseHistory->lease_id = $LeaseGoodsRes->id;
            $LeaseHistory->lease_serialize = serialize($LeaseGoodsRes->toArray());
            $LeaseGoodsRes->goods_name = $data['goods_name'];//商品名称
            $LeaseGoodsRes->goods_img = $data['goods_img'];//商品缩略图
            $LeaseGoodsRes->price = $data['price'];//现价(优惠价)/天
            $LeaseGoodsRes->price_load = $data['price_load'];//原价
            $LeaseGoodsRes->price_all = $data['price_all'];//官方售价
            $LeaseGoodsRes->goods_tel = $data['goods_tel'];//联系电话
            $LeaseGoodsRes->goods_deposit = $data['goods_deposit'];//保证金
            $LeaseGoodsRes->spec_config = $spec_config;//规格
            Db::startTrans();
            try {
                $LeaseGoodsRes->save();
                $LeaseHistory->save();
                Db::commit();
            } catch (Exception $e) {
                Db::rollback();
                $this->error('服务器繁忙,稍后再试');
            }
            $LeaseOtherRes->content = $data['content'];
            $LeaseOtherRes->save();
            $this->success('操作成功');
        }
        $LeaseGoodsRes['spec_config'] = json_decode($LeaseGoodsRes['spec_config'],true);
        $this->assign('LeaseGoodsRes',$LeaseGoodsRes);
        $this->assign('LeaseOtherRes',$LeaseOtherRes);
        return $this->view->fetch();
    }

    //素材库列表
    public function material(){
        return $this->view->fetch();
    }

    public function material_list(){
        $Product = new Product();
//        $page = $this->request->request('page');
        $limit = $this->request->request('limit');
        $list = $Product
            ->order('sort_order desc')
            ->order('id','desc')
//            ->limit(($page-1)*$limit, $limit)
            ->paginate($limit);
        $this->success('ok','',$list);
    }

    //选择素材
    public function select_material(){
        $id = $this->request->post('id');
        if(empty($id)){
            $this->error('参数错误');
        }
        $Product = new Product;
        $Product = $Product->get($id);
        if(empty($Product)){
            $this->error('参数错误');
        }
        $Product = $Product->toArray();
        $data = [
            'goods_name'=>$Product['product_name'],
            'goods_img'=>$Product['product_img'],
            'price'=>$Product['price'],
            'price_load'=>$Product['price_load'],
            'price_all'=>$Product['price_all'],
            'content'=>$Product['content'],
        ];
//        $validata = Loader::validate('Goodsadd');
//        if(!$validata->check($data)){
//            $this->error(__($validata->getError()));
//        }
        $LeaseGoods = new LeaseGoods;
        $LeaseGoods->store_id = $this->auth->id;//商家ID
        $LeaseGoods->goods_name = $data['goods_name'];//商品名称
        $LeaseGoods->goods_img = $data['goods_img'];//商品缩略图
        $LeaseGoods->price = $data['price'];//现价(优惠价)/天
        $LeaseGoods->price_load = $data['price_load'];//原价
        $LeaseGoods->price_all = $data['price_all'];//官方售价
        $LeaseGoods->save();
        $LeaseOther = new LeaseOther;
        $LeaseOther->lease_id = $LeaseGoods->id;
        $LeaseOther->content = $data['content'];
        $LeaseOther->save();
        $this->success('操作成功');
    }

}
