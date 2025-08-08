define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        index: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'ly/index',
                    table: 'ly',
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
                        {field: 'id', title: __('id'), sortable: true},
                        {field: 'name', title: __('name')},
                        {field: 'tel', title: __('tel')},
                        {field: 'ip', title: __('ip'), operate: 'LIKE'},
                        {field: 'content', title: __('content'),operate: false, width:'350px'},
                        {field: 'create_time', title: __('create_time'), formatter: Table.api.formatter.datetime, operate: 'RANGE', addclass: 'datetimerange', sortable: true},
                        {field: 'status', title: __('status'),searchList: $.getJSON("ly/get_field")},
                        {field: 'to_content', title: __('to_content'),operate: false, width:'350px'},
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
        to_content: function () {
            Controller.api.bindevent();
        },
        api: {
            bindevent: function () {
                Form.api.bindevent($("form[role=form]"));
            },
            formatter:{
                operate: function (value, row, index) {
                    this.buttons = [];
                    if(row.status == '未处理'){
                        this.buttons.push({
                            name: 'detail',
                            text: '未处理',
                            icon: '',
                            classname: 'btn btn-info btn-xs btn-detail btn-ajax',
                            url: 'ly/cl',
                            success: function(data, ret){
                                $(".btn-refresh").trigger("click");
                            }
                        });
                    }else{
                        this.buttons.push({
                            name: 'detail',
                            text: '已处理',
                            icon: '',
                            classname: 'btn',
                            success: function(data, ret){
                                $(".btn-refresh").trigger("click");
                            }
                        });
                    }
                    this.buttons.push({
                        name: 'detail',
                        text: '编辑回访内容',
                        icon: '',
                        classname: 'btn btn-xs btn-primary btn-dialog',
                        url: 'ly/to_content',
                        success: function(data, ret){
                            $(".btn-refresh").trigger("click");
                        }
                    });
                    return Table.api.formatter.operate.call(this, value, row, index);
                }

            }
        }
    };
    return Controller;
});