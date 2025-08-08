define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        index: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'money/recharge/index',
                    table: 'recharge',
                }
            });

            var table = $("#table");

            // 初始化表格
            table.bootstrapTable({
                url: $.fn.bootstrapTable.defaults.extend.index_url,
                pk: 'id',
                sortName: 'id',
                columns: [
                    [
                        {checkbox: true},
                        {field: 'id', title: __('id'), sortable: true},//id
                        {field: 'guser.mobile', title: __('mobile')},//手机号
                        {field: 'recharge_img', title: __('recharge_img'), events: Table.api.events.image, formatter: Table.api.formatter.image, operate: false},//
                        {field: 'money', title: __('money'), operate: 'BETWEEN'},//
                        {field: 'types', title: __('types'), operate: false, searchList: {0: '微信支付', 1: '支付宝',2:'线下充值'}},//
                        {field: 'status', title: __('status'), operate: false, searchList: {0: '待审', 1: '通过',2:'拒绝'}},//
                        {field: 'ip', title: __('ip'), operate: 'LIKE'},//
                        {field: 'create_time', title: __('create_time'), formatter: Table.api.formatter.datetime, operate: 'RANGE', addclass: 'datetimerange', sortable: true},//
                        {field: 'operate', title: __('Operate'), table: table, events: Table.api.events.operate, formatter: Controller.api.formatter.operate}
                    ]
                ]
            });

            // 为表格绑定事件
            Table.api.bindevent(table);
        },
        add: function () {
            Controller.api.bindevent();
        },
        edit: function () {
            Controller.api.bindevent();
        },
        api: {
            bindevent: function () {
                Form.api.bindevent($("form[role=form]"));
            },
            formatter:{
                operate: function (value, row, index)
                {
                    this.buttons = [];
                    if(row.status == '待审'){
                        this.buttons.push({
                            name: 'detail',
                            text: '审核通过',
                            icon: '',
                            classname: 'btn btn-info btn-xs btn-detail btn-ajax',
                            url: 'money/recharge/by',
                            success: function(data, ret){
                                $(".btn-refresh").trigger("click");
                            }
                        });
                        this.buttons.push({
                            name: 'detail',
                            text: '审核不通过',
                            icon: '',
                            classname: 'btn btn-info btn-xs btn-detail btn-dialog ',
                            url: 'money/recharge/fail',
                            success: function(data, ret){
                                $(".btn-refresh").trigger("click");
                            }
                        });
                    }else{
                        this.buttons.push({
                            name: 'detail',
                            text: '已审核',
                            icon: '',
                            classname: 'btn',
                            success: function(data, ret){
                                $(".btn-refresh").trigger("click");
                            }
                        });
                    }
                    return Table.api.formatter.operate.call(this, value, row, index);
                }
            }
        }
    };
    return Controller;
});