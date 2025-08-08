define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        index: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'product/products/index',
                    add_url: 'product/products/add',
                    edit_url: 'product/products/edit',
                    del_url: 'product/products/del',
                }
            });

            var table = $("#table");


            // 初始化表格
            table.bootstrapTable({
                url: $.fn.bootstrapTable.defaults.extend.index_url,
                columns: [
                    [
                        {field: 'id', title: 'ID'},
                        {field: 'type_id', title: __('type_id'),formatter: Controller.api.formatter.type_id,searchList: JSON.parse(JSON.stringify(Config.kindgroup))},
                        {field: 'product_name', title: __('product_name')},
                        {field: 'sort_order', title: __('sort_order'),sortable: true},
                        {field: 'product_img', title: __('product_img'), formatter: Table.api.formatter.image},
                        {field: 'create_time', title: __('create_time'), formatter: Table.api.formatter.datetime, operate: 'RANGE', addclass: 'datetimerange', sortable: true},
                        {field: 'operate', title: __('Operate'), table: table, events: Table.api.events.operate, formatter: Table.api.formatter.operate}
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
                type_id: function (value, row, index) {
                    return Config.kindgroup[value];
                }
            }

        }
    };
    return Controller;
});