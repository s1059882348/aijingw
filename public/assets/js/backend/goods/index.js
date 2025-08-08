define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        index: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'goods/index/index',
                    add_url: 'goods/index/add',
                    edit_url: 'goods/index/edit',
                }
            });

            var table = $("#table");


            // 初始化表格
            table.bootstrapTable({
                url: $.fn.bootstrapTable.defaults.extend.index_url,
                columns: [
                    [
                        {field: 'id', title: 'id'},
                        {field: 'goods_title', title: __('goods_title')},
                        {field: 'type_id', title: __('type_id'),formatter: Controller.api.formatter.kinds,searchList: $.getJSON("goods/index/type_id")},
                        {field: 'goods_img', title: __('goods_img'), formatter: Table.api.formatter.image,operate:false},
                        {field: 'price', title: __('price')},
                        {field: 'price_load', title: __('price_load')},
                        {field: 'sales_volume', title: __('sales_volume')},
                        {field: 'goods_status', title: __('goods_status')},
                        {field: 'sort_order', title: __('sort_order'),sortable: true},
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
                kinds: function (value, row, index) {
                    console.log(Config.kindgroup)
                    console.log(value)
                    return Config.kindgroup[value];
                },
            }
        }
    };
    return Controller;
});