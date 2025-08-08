define(['jquery', 'bootstrap', 'backend', 'table', 'form', 'template'], function ($, undefined, Backend, Table, Form, Template) {

    var Controller = {
        index: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'goods/order/index',
                    edit_url: 'goods/order/edit',
                }
            });

            var table = $("#table");

            Template.helper("Moment", Moment);
            // 初始化表格
            table.bootstrapTable({
                url: $.fn.bootstrapTable.defaults.extend.index_url,
                templateView: true,
                pk: 'goods_order_id',
                sortName: 'goods_order_id',
                columns: [
                    [
                        {field: 'goods_order_id', title: 'ID', operate: false},
                        {field: 'goods_title', title: __('goods_title'), operate: false},
                        {field: 'goods_num', title: __('goods_num'), operate: 'BETWEEN'},
                        {field: 'goods_amount', title: __('goods_amount'), operate: 'BETWEEN'},
                        {field: 'freight', title: __('freight'), operate: false},
                        {field: 'gother.price', title: __('price'), operate: 'BETWEEN'},
                        {field: 'guser.mobile', title: __('mobile')},
                        {field: 'order_num', title: __('order_num')},
                        {field: 'status', title: __('status'), searchList: $.getJSON("goods/order/get_field?type=status1")},
                        {field: 'gother.goods_img', title: __('goods_img'), operate: false},
                        {field: 'gother.specs_name', title: __('goods_img'), operate: false},
                        //启用时间段搜索
                        {field: 'create_time', title: __('create_time'), formatter: Table.api.formatter.datetime, operate: 'RANGE', addclass: 'datetimerange', sortable: true},
                        {field: 'operate', title: __('Operate'), table: table, events: Table.api.events.operate, formatter: Table.api.formatter.operate}
                    ],
                ],
            });

            // 为表格绑定事件
            Table.api.bindevent(table);
            $(document).on("click", ".detail[data-id]", function() {
                Backend.api.open("goods/order/detail/ids/" + $(this).data("id"), __("查看详情"), {
                    area: ["1200px", "780px"]
                })
            })
        },
        add: function () {
            Controller.api.bindevent();
        },
        edit: function () {
            Controller.api.bindevent();
        },
        detail: function() {
            $(document).on("click", ".express_edit[data-id]", function() {
                Backend.api.ajax("goods/order/express_edit/ids/" + $(this).data("id")+"/express_num/"+$("#express_num").val(), function(data, ret){
                    $("#express_num_t").text($("#express_num").val())
                });
            })
        },
        api: {
            bindevent: function () {
                Form.api.bindevent($("form[role=form]"));
            },
            formatter: {

            },
            events: {

            }
        }
    };
    return Controller;
});