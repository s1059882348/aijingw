define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        index: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'store/index/index',
                    add_url: 'store/index/add',
                    edit_url: 'store/index/edit',
                }
            });

            var table = $("#table");


            // 初始化表格
            table.bootstrapTable({
                url: $.fn.bootstrapTable.defaults.extend.index_url,
                columns: [
                    [
                        {field: 'id', title: 'ID'},
                        {field: 'username', title: __('username')},
                        {field: 'tel', title: __('tel')},
                        {field: 'store_name', title: __('store_name')},
                        {field: 'status', title: __("Status"), formatter: Controller.api.formatter.status},
                        {field: 'logintime', title: __('logintime'), formatter: Table.api.formatter.datetime, operate: 'RANGE', addclass: 'datetimerange', sortable: true},
                        {field: 'operate', title: __('Operate'), table: table, events: Table.api.events.operate, formatter: Controller.api.formatter.operate}
                    ]
                ]
            });

            // 为表格绑定事件
            Table.api.bindevent(table);
        },
        add: function () {
            Form.api.bindevent($("form[role=form]"));
        },
        edit: function () {
            Form.api.bindevent($("form[role=form]"));
        },
        api: {
            bindevent: function () {
                Form.api.bindevent($("form[role=form]"));
            },
            formatter:{
                status: function (value, row, index) {
                    if(value=='0'){
                        return "冻结";
                    }else{
                        return "正常";
                    }
                },
                operate: function (value, row, index)
                {
                    this.buttons = [];
                    this.buttons.push({
                        name: 'detail',
                        text: '群发短信记录',
                        icon: '',
                        classname: 'btn',
                        url: 'store/record/index?store_id='+row.id,
                        success: function(data, ret){
                            //$(".btn-refresh").trigger("click");
                        }
                    });
                    return Table.api.formatter.operate.call(this, value, row, index);
                }

            }
        }
    };
    return Controller;
});