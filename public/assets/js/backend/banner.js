define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        index: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'banner/index',
                    add_url: 'banner/add',
                    edit_url: 'banner/edit',
                    del_url: 'banner/del',
                    table: 'banner',
                }
            });

            var table = $("#table");

            // 初始化表格
            table.bootstrapTable({
                url: $.fn.bootstrapTable.defaults.extend.index_url,
                pk: 'banner_id',
                sortName: 'banner_id',
                columns: [
                    [
                        {checkbox: true},
                        {field: 'banner_id', title: __('banner_id'), sortable: true},
                        {field: 'banner_img', title: __('banner_img'), events: Table.api.events.image, formatter: Table.api.formatter.image, operate: false},
                        {field: 'banner_url', title: __('banner_url'), operate: false},
                        {field: 'sort', title: __('sort'), sortable: true},
                        {field: 'banner_type', title: __('banner_type'),searchList: $.getJSON("banner/get_field?type=banner_type")},
                        {field: 'banner_status', title: __('banner_status'),searchList: $.getJSON("banner/get_field?type=banner_status")},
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