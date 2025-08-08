<?php

namespace app\admin\controller\seo;

use app\common\controller\Backend;
use app\common\model\SeoKind;
use app\common\model\SeoLabel;
use app\common\model\SeoLabelAssoc;
use app\common\model\SeoInfo;
use app\admin\model\User;

/**
 *
 *
 * @icon fa fa-circle-o
 */
class Seolist extends Backend
{

    /**
     * Article模型对象
     * @var \app\admin\model\info\Article
     */
    protected $model = null;
    protected $noNeedLogin = ['*'];
    protected $noNeedRight = ['*'];
    protected $kindGroup;

    public function _initialize()
    {
        parent::_initialize();
        $this->model = new SeoInfo;
        $kindGroup = $this->kindGroup= SeoKind::getKindValue();
        $this->view->assign('kindgroup',$kindGroup);
        $this->assignconfig('kindgroup', $kindGroup);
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
        //设置过滤方法
        $this->request->filter(['strip_tags']);
        $pid = $this->request->request("pid");
        $pidArr = '';
        if($pid != null && $pid != "all"){
            $pidArr = SeoKind::getPidArr($pid);
        }

        if ($this->request->isAjax()) {
            //如果发送的来源是Selectpage，则转发到Selectpage
            if ($this->request->request('keyField')) {
                return $this->selectpage();
            }
            list($where, $sort, $order, $offset, $limit) = $this->buildparams();
            $total = $this->model
                ->where($where)
                ->where($pidArr)
                ->order($sort, $order)
                ->count();

            $list = $this->model
                ->where($where)
                ->where($pidArr)
                ->order('sort_order desc')
                ->order($sort, $order)
                ->limit($offset, $limit)
                ->select();

            $list = collection($list)->toArray();
            $result = array("total" => $total, "rows" => $list,'where'=>$where,'pid'=>$pid,'pidArr'=>$pidArr);

            return json($result);
        }
        return $this->view->fetch();
    }

    public function type_id()
    {
        return $this->kindGroup;
    }

    /**
     * 添加
     */
    public function add()
    {
        if ($this->request->isPost()) {
            $params = $this->request->post("row/a");
//            $label_id_data = $this->request->post("label_id_data");
            if ($params) {
                if ($this->dataLimit && $this->dataLimitFieldAutoFill) {
                    $params[$this->dataLimitField] = $this->auth->id;
                }
                try {
                    //新增20190321
                    $params['seo_keyword']=str_replace(' ',',',trim($params['seo_keyword']));
                    $label_id_data_arr=explode(',',$params['seo_keyword']);
                    //新增20190321end
                    //新增添加的时候
                    $params['release_time']=strtotime($params['release_time']);
                    if($params['release_time']>time())$params['is_not']=1;
                    $result = $this->model->allowField(true)->save($params);
                    if ($result !== false) {
                        //新增20190321
                        if(!empty($label_id_data_arr)){
                            $SeoLabel=new SeoLabel;
                            $list=$SeoLabel->where(['name'=>['in',$label_id_data_arr]])->column('name');
                            $arr=[];
                            $label_id_data_diff=array_diff($label_id_data_arr,$list);//去除重复的标签
                            foreach ($label_id_data_diff as $key=>$value){
                                $arr[]['name']=$value;
                            }
                            $SeoLabel->saveAll($arr);//插入新的标签
                            $label_id_list=$SeoLabel->where(['name'=>['in',$label_id_data_arr]])->column('id');//取出文章所有对应的文章ID
                            foreach ($label_id_list as $value){
                                $ArticleLabelAssocData[]=[
                                    'seo_info_id'=>$this->model->id,
                                    'label_id'=>$value,
                                ];
                            }
                            $SeoLabelAssoc=new SeoLabelAssoc;
                            if(!empty($ArticleLabelAssocData))$SeoLabelAssoc->saveAll($ArticleLabelAssocData);
                        }
                        //新增20190321end
                        $this->success();
                    } else {
                        $this->error($this->model->getError());
                    }
                } catch (\think\exception\PDOException $e) {
                    $this->error($e->getMessage());
                } catch (\think\Exception $e) {
                    $this->error($e->getMessage());
                }
            }
            $this->error(__('Parameter %s can not be empty', ''));
        }
        $SeoLabellist = SeoLabel::getList();
        $this->view->assign('SeoLabellist',$SeoLabellist);
        return $this->view->fetch();
    }

    /**
     * 编辑
     */
    public function edit($ids = NULL)
    {
        $row = $this->model->get($ids);
        if (!$row)
            $this->error(__('No Results were found'));
        $SeoLabelAssoc=new SeoLabelAssoc;
        if ($this->request->isPost()) {
            $params = $this->request->post("row/a");
            $label_id_data = $this->request->post("label_id_data");
            if ($params) {
                try {
                    $result = $row->allowField(true)->save($params);
                    if(!empty($label_id_data)){
                        $SeoLabelAssoc->where('seo_info_id',$ids)->delete();
                        $label_id_data_arr=explode(',',$label_id_data);
                        foreach ($label_id_data_arr as $value){
                            $ArticleLabelAssocData[]=[
                                'seo_info_id'=>$row->id,
                                'label_id'=>$value,
                            ];
                        }
                        if(!empty($ArticleLabelAssocData))$SeoLabelAssoc->saveAll($ArticleLabelAssocData);
                    }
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
        $SeoLabelAssoc_label_id=$SeoLabelAssoc->where('seo_info_id',$ids)->column('label_id');
        $SeoLabellist = SeoLabel::getList();
        $this->view->assign('SeoLabellist',$SeoLabellist);
        $this->view->assign('SeoLabelAssoc_label_id',implode(',',$SeoLabelAssoc_label_id));
        $this->view->assign('type_id',$row['type_id']);
        $this->view->assign("row", $row);
        return $this->view->fetch();
    }
    /**
     * 软删除
     */
    public function setRmPass($ids = NULL)
    {
        if($this->request->isPost())
        {
            $auditPass=SeoInfo::auditRmpass($ids);
            if($auditPass['status']=='1'){
                $this->success($auditPass['msg']);
            }else{
                $this->error($auditPass['msg']);
            }
        }
    }

    /**
     * 推送给百度(天级推送)
     */
    public function baidu_curl($ids=null){
        if($this->request->isPost())
        {
            //$this->success("推送成功");
            $urls[]="https://www.aijingw.com/news-{$ids}.html";
            $urls1[]="https://m.aijingw.com/news-{$ids}.html";
            $curl_data=\app\common\library\Baidu::curl_data($urls,$urls1);
            if($curl_data){
                $row=$this->model->get($ids);
                $row->baidu_curl=1;
                if($row->save()){
                    $this->success("推送成功,剩余可推送{$curl_data['remain']}条");
                }else{
                    $this->error("推送成功,操作失败");
                }
            }else{
                $this->error("推送失败");
            }
        }
    }

}
