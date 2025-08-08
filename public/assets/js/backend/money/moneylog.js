define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        index: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'money/moneylog/index',
                    table: 'moneylog',
                }
            });

            var table = $("#table");

            // 初始化表格
            table.bootstrapTable({
                url: $.fn.bootstrapTable.defaults.extend.index_url,
                pk: 'id',
                columns: [
                    [
                        {checkbox: true},
                        {field: 'id', title: __('id'), sortable: true, operate: false},//id
                        {field: 'guser1.mobile', title: __('mobile')},//手机号
                        {field: 'type', title: __('type'), searchList: $.getJSON("money/moneylog/get_field?type=type1")},//
                        {field: 'affect_money', title: __('affect_money'), operate: 'BETWEEN'},//
                        {field: 'affect_freeze_money', title: __('affect_freeze_money'), operate: 'BETWEEN'},//
                        {field: 'before', title: __('before'), operate: 'BETWEEN'},//
                        {field: 'after', title: __('after'), operate: 'BETWEEN'},//
                        {field: 'freeze_money', title: __('freeze_money'), operate: 'BETWEEN'},//
                        {field: 'after_freeze_money', title: __('after_freeze_money'), operate: 'BETWEEN'},//
                        {field: 'memo', title: __('memo'), operate: false},//
                        {field: 'ip', title: __('ip'), operate: 'LIKE'},//
                        {field: 'create_time', title: __('create_time'), formatter: Table.api.formatter.datetime, operate: 'RANGE', addclass: 'datetimerange', sortable: true},//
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
            },
            formatter:{

            }
        }
    };
    return Controller;
});