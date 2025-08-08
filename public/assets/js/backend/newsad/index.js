define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        index: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'newsad/index',
                    add_url: 'newsad/index/add',
                    edit_url: 'newsad/index/edit',
                    del_url: 'newsad/index/del',
                    table: 'newsad',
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
                        {field: 'ad_title', title: __('ad_title'), operate: false},
                        {field: 'ad_img', title: __('ad_img'), events: Table.api.events.image, formatter: Table.api.formatter.image, operate: false},
                        {field: 'ad_type_id', title: __('ad_type_id'), operate: false},
                        {field: 'ad_type', title: __('ad_type'),searchList: $.getJSON("newsad/index/get_field?type=ad_type")},
                        {field: 'ad_type1', title: __('ad_type1'),searchList: $.getJSON("newsad/index/get_field?type=ad_type1")},
                        {field: 'create_time', title: __('create_time'), formatter: Table.api.formatter.datetime, operate: 'RANGE', addclass: 'datetimerange', sortable: true},
                        {field: 'operate', title: __('Operate'), table: table, events: Table.api.events.operate, formatter: Table.api.formatter.operate}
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
            }
        }
    };
    return Controller;
});