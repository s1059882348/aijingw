define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        index: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'store/money/index',
                }
            });

            var table = $("#table");

            // 初始化表格
            table.bootstrapTable({
                url: $.fn.bootstrapTable.defaults.extend.index_url,
                exportOptions: {
                    ignoreColumn: ['operate'] //默认不导出第一列(checkbox)与操作(operate)列
                },
                columns: [
                    [
                        {field: 'days', title: __('days'),operate:false},
                        {field: 'id_num', title: __('id_num'),operate:false},
                        {field: 'money_sum1', title: __('money_sum1'),operate:false},
                        {field: 'money_sum', title: __('money_sum'),operate:false},
                        {field: 'num5', title: __('num5'),operate:false},
                        {field: 'num2', title: __('num2'),operate:false},
                        {field: 'num3', title: __('num3'),operate:false},
                        {field: 'num4', title: __('num4'),operate:false},
                        {field: 'md_id', title: __('md_id'),searchList: JSON.parse(JSON.stringify(Config.md_list)),visible: false},
                        {field: 'create_time', title: __('create_time'), formatter: Table.api.formatter.datetime, operate: 'RANGE', addclass: 'datetimerange',visible: false},
                    ]
                ]
            });

            // 为表格绑定事件
            Table.api.bindevent(table);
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