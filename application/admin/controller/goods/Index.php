<?php

namespace app\admin\controller\goods;

use app\common\controller\Backend;
use fast\Random;
use think\Db;
use think\Validate;
use app\common\model\Goods;
use app\common\model\GoodsOther;
use app\common\model\GoodsType;
use app\common\model\GoodsSpecs;
use app\common\model\GoodsHistory;

/**
 * 商品管理
 *
 * @icon fa fa-circle-o
 */
class Index extends Backend
{


    protected $model = null;
    protected $relationSearch = true;//是否关联查询
    protected $kindGroup = [];//
    protected $noNeedLogin = [''];
    protected $noNeedRight = [''];

    public function _initialize()
    {
        parent::_initialize();
        $this->model = new Goods;
        $kindGroup = $this->kindGroup= GoodsType::getKindValue();
        $this->view->assign('kindgroup',$kindGroup);
        $this->assignconfig('kindgroup', $kindGroup);
    }


    public function type_id()
    {
        return $this->kindGroup;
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
            $data = $this->request->post("row/a");
            if ($data) {
                if($data['price']>$data['price_load']){
                    $this->error('挂牌价不能低于现价');
                }

                Db::startTrans();
                try{
                    $specsImgArr = explode(",",$data['specs_img']);//规格转为数组
                    $specsArr = json_decode($data['specs']);//规格转为数组
                    $specs_stock = 0 ;
                    foreach ($specsArr as $specsKey=>$specsValue){
                        $specs_stock+=$specsValue->specs_stock;
                    }
                    $zhutuArr=explode(",",$data['goods_img']);
                    $Goods = $this->model->create([
                        'goods_title'  => $data['goods_title'],//商品名称
                        'goods_img'    => $zhutuArr[0],//商品缩略图
                        'price'        => $data['price'],//现价
                        'price_load'   => $data['price_load'],//挂牌价
                        'sort_order'   => $data['sort_order'],//排序
                        'goods_status' => $data['goods_status'],//1上架2下架
                        'type_id'      => $data['type_id'],//商品类型ID
                        'stock'      => $specs_stock,//商品库存
                    ]);

                    $GoodsSpecs = new GoodsSpecs;
                    $GoodsSpecslist = [];
                    foreach ($specsArr as $specsKey=>$specsValue){
                        $GoodsSpecslist[]= [
                            'goods_id'         => $Goods->id,//商品ID
                            'specs_name'       => $specsValue->specs_name,//规格名称
                            'specs_stock'       => $specsValue->specs_stock,//规格库存
                            'specs_img'        => $specsImgArr[$specsKey],//规格缩略图
                            'specs_price'      => $specsValue->specs_price,//现价
                            'specs_price_load' => getFloatValue($specsValue->specs_price * 1.2, 2),//挂牌价
                        ];
                    }
                    $GoodsSpecs->saveAll($GoodsSpecslist);
                    //这段不受事务控制
                    $GoodsOther = new GoodsOther;
                    $GoodsOther->goods_id = $Goods->id;
                    $GoodsOther->goods_banner = $data['goods_img'];
                    $GoodsOther->content = $data['content'];
                    $GoodsOther->save();
                    //这段不受事务控制end
                    // 提交事务
                    Db::commit();
                } catch (\Exception $e) {
                    $this->error('添加失败');
                    // 回滚事务
                    Db::rollback();
                }
                //储存快照
                $row = $this->model->with('gspecs,gother')->find($Goods->id);
                $goods_serialize = serialize($row->toArray());
                $GoodsHistory = new GoodsHistory;
                $GoodsHistory->goods_id = $Goods->id;
                $GoodsHistory->goods_serialize = $goods_serialize;
                $GoodsHistory->save();
                //储存快照end

                $this->success('添加成功');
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
        $row = $this->model->with('gspecs,gother')->find($ids);
        if (!$row) {
            $this->error(__('No Results were found'));
        }
        if ($this->request->isPost()) {
            $this->token();
            $data = $this->request->post("row/a");
            if ($data) {
                if($data['price']>$data['price_load']){
                    $this->error('挂牌价不能低于现价');
                }
                $GoodsSpecs = new GoodsSpecs;
                $GoodsOther = new GoodsOther;

                Db::startTrans();
                try{
                    $zhutuArr=explode(",",$data['goods_img']);
                    $specsImgArr = explode(",",$data['specs_img']);//规格转为数组
                    $specsArr = json_decode($data['specs']);//规格转为数组
                    $specs_stock = 0 ;
                    foreach ($specsArr as $specsKey=>$specsValue){
                        $specs_stock+=$specsValue->specs_stock;
                    }

                    $row->goods_title   = $data['goods_title'];//商品名称
                    $row->goods_img     = $zhutuArr[0];//商品缩略图
                    $row->price         = $data['price'];//现价
                    $row->price_load    = $data['price_load'];//挂牌价
                    $row->sort_order    = $data['sort_order'];//排序
                    $row->goods_status  = $data['goods_status'];//1上架2下架
                    $row->type_id       = $data['type_id'];//商品类型ID
                    $row->stock       = $specs_stock;//商品库存
                    $row->save();//

                    $GoodsSpecslist = [];//新增
                    $GoodsSpecslist1 = [];//更新
                    $GoodsSpecsDe = [];//需要删除
                    foreach ($specsArr as $specsKey=>$specsValue){
                        //表示有新增的规格
                        $GoodsSpecsArr= [
                            'goods_id'         => $ids,//商品ID
                            'specs_name'       => $specsValue->specs_name,//规格名称
                            'specs_img'        => $specsImgArr[$specsKey],//规格缩略图
                            'specs_price'      => $specsValue->specs_price,//现价
                            'specs_stock'      => $specsValue->specs_stock,//库存
                            'specs_price_load' => getFloatValue($specsValue->specs_price * 1.2, 2),//挂牌价
                        ];
                        if($specsValue->id==''){
                            $GoodsSpecslist[]= $GoodsSpecsArr;
                        }else{
                            $GoodsSpecsArr['id']    =   $specsValue->id;//规格ID
                            $GoodsSpecsDe[]    =   $specsValue->id;//规格ID
                            $GoodsSpecslist1[] = $GoodsSpecsArr;
                        }
                    }
                    $GoodsSpecs->destroy(['id' => ['not in',$GoodsSpecsDe],'goods_id'=>$ids]);
                    $GoodsSpecs->saveAll($GoodsSpecslist);
                    $GoodsSpecs->saveAll($GoodsSpecslist1);
                    //这段不受事务控制
                    $GoodsOther->save(['goods_banner'=> $data['goods_img'],'content'=>$data['content']],['goods_id'=>$ids]);
                    //这段不受事务控制end

                    // 提交事务
                    Db::commit();
                } catch (\Exception $e) {
                    $this->error('编辑失败');
                    // 回滚事务
                    Db::rollback();
                }
                //储存当前快照信息
                $row = $this->model->with('gspecs,gother')->find($ids);
                $goods_serialize = serialize($row->toArray());
                $GoodsHistory = new GoodsHistory;
                $GoodsHistory->goods_id = $ids;
                $GoodsHistory->goods_serialize = $goods_serialize;
                $GoodsHistory->save();
                //储存当前快照信息end
                $this->success('编辑成功');
            }
            $this->error();
        }

        $specsImgArr = [];//
        $specsArr = [];//
        foreach ($row->gspecs as $gspecsK=>$gspecsV){
            $specsImgArr[]=$gspecsV['specs_img'];
            $specsArr[]=[
                'specs_name'=>$gspecsV['specs_name'],
                'specs_price'=>$gspecsV['specs_price'],
                'specs_stock'=>$gspecsV['specs_stock'],
                'id'=>$gspecsV['id'],
            ];
        }
        $this->view->assign("row", $row);
        $this->view->assign("specs_img", implode(',',$specsImgArr));
        $this->view->assign("specs", json_encode($specsArr));
        return $this->view->fetch();
    }


}
