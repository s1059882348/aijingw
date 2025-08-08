<?php

namespace app\admin\controller\seo;

use app\common\controller\Backend;
use app\admin\validate\info\Kinds;
use app\common\model\SeoLabel;
use app\common\model\SeoKind;
use fast\Tree;
use think\Cache;

/**
 * seo分类管理
 *
 * @icon fa fa-circle-o
 */
class Index extends Backend
{

    /**
     * seo模型对象
     * @var \app\admin\model\info\Kinds
     */
    protected $model = null;
    protected $rulelist = [];
    protected $testdata = null;
    protected $modelValidate = true;
    protected $noNeedLogin = ['*'];
    protected $noNeedRight = ['*'];

    public function _initialize()
    {
        parent::_initialize();
        $this->model = new SeoKind;

        $ruleList = collection($this->model->order('weigh', 'desc')->select())->toArray();
        foreach ($ruleList as $k => &$v)
        {
            $v['name'] = __($v['name']);
        }
        unset($v);
        Tree::instance()->init($ruleList);
        $this->testdata = Tree::instance()->getTreeList(Tree::instance()->getTreeArray(0), 'name');
        $this->rulelist = Tree::instance()->getTreeList(Tree::instance()->getTreeArray(0), 'name');
        $ruledata = [0 => __('None')];
        foreach ($this->rulelist as $k => &$v)
        {
            if (!$v['pid']==0)
                continue;
            $ruledata[$v['id']] = $v['name'];
        }
        $this->view->assign('ruledata', $ruledata);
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
        if ($this->request->isAjax())
        {
            $list = $this->rulelist;
            $total = count($this->rulelist);
            $result = array("total" => $total, "rows" => $list,'test' => $this->testdata);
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

                    $result = $row->allowField(true)->save($params);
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
        return $this->view->fetch();
    }

    public function addlabel($ids = NULL)
    {
        if($this->request->isPost()){
            $params = $this->request->post('seo_label');
            $SeoLabel=new SeoLabel;
            $list=$SeoLabel->where(['name'=>['in',$params]])->column('name');
            $arr=[];
            foreach (array_diff(explode(',',$params),$list) as $key=>$value){
                $arr[]['name']=$value;
            }
            if(empty($arr))$this->error('没有新的标签');
            $saveAll=$SeoLabel->saveAll($arr);
            if (empty($saveAll))
            {
                $this->error($this->model->getError());
            }
            $this->success('添加成功');
        }
        $SeoLabellist = SeoLabel::getList();
        $this->view->assign('SeoLabellist',$SeoLabellist);
        return $this->view->fetch();
    }

}
