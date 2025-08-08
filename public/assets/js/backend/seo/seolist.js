define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        index: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'seo/seolist/index',
                    add_url: 'seo/seolist/add',
                    edit_url: 'seo/seolist/edit',
                    del_url: 'seo/seolist/setRmPass',
                    multi_url: 'seo/seolist/multi',
                    table: 'info_article',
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
                        {field: 'id', title: __('Id')},
                        {field: 'title', title: __('Title')},
                        {field: 'seo_keyword', title: __('Seo_keyword')},
                        {field: 'type_id', title: __('Type_id'),formatter: Controller.api.formatter.kinds,searchList: $.getJSON("seo/seolist/type_id")},
                        {field: 'seo_img', title: __('Seo_img'), formatter: Table.api.formatter.image},
                        {field: 'sort_order', title: __('Sort_order'),sortable: true},
                        {field: 'seo_click', title: __('Seo_click')},
                        {field: 'create_time', title: __('Create_time'), operate:'RANGE', addclass:'datetimerange', formatter: Table.api.formatter.datetime},
                        {field: 'update_time', title: __('Update_time'), operate:'RANGE', addclass:'datetimerange', formatter: Table.api.formatter.datetime},
                        {field: 'baidu_curl', title: __('Baidu_curl'), operate:'RANGE',searchList:{"0":"未推送","1":"已推送"},formatter: Controller.api.formatter.baidu_curl},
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
                function label_dl_curr(obj){
                    var keyword=$("#c-seo_keyword");
                    var label_id=$("#label_id_data");
                    var art_keyword=keyword.val();
                    var label_id_data=label_id.val();
                    var value=obj.text();
                    var value_id=obj.attr('data');
                    var art_keyword_re =new RegExp(","+value);
                    var label_id_data_re =new RegExp("(,)?"+value_id);
                    keyword.val(art_keyword.replace(art_keyword_re,''));
                    label_id.val(label_id_data.replace(label_id_data_re,''));
                    obj.removeClass('curr').addClass('label_span');
                }
                $(document).on('click', ".label_dl .label_span", function () {
                    var value=$(this).text();
                    var value_id=$(this).attr('data');
                    var keyword=$("#c-seo_keyword");
                    var label_id_data=$("#label_id_data");
                    if(keyword.val()){
                        keyword.val(keyword.val()+","+value);
                    }else{
                        keyword.val(value);
                    }
                    if(label_id_data.val()){
                        label_id_data.val(label_id_data.val()+","+value_id);
                    }else{
                        label_id_data.val(value_id);
                    }
                    $(this).removeClass('label_span').addClass('curr');
                });
                $(document).on('click', ".label_dl .curr", function () {
                    label_dl_curr($(this));
                });

                Form.api.bindevent($("form[role=form]"));
            },
            formatter:{
                kinds: function (value, row, index) {
                    return Config.kindgroup[value];
                },
                baidu_curl: function (value, row, index) {
                    if(value=='0'){
                        return "未推送";
                    }else{
                        return "已推送";
                    }
                },
                operate: function (value, row, index) {
                    this.buttons = [];
                    if(row.baidu_curl == '0'){
                        this.buttons.push({
                            name: 'detail',
                            text: '推送给百度',
                            icon: '',
                            classname: 'btn btn-info btn-xs btn-detail btn-ajax',
                            url: 'seo/Seolist/baidu_curl',
                            success: function(data, ret){
                                $(".btn-refresh").trigger("click");
                            }
                        });
                    }else{
                        this.buttons.push({
                            name: 'detail',
                            text: '已推送',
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
    $("#keyword_input").on("keydown", function (e) {
        if (e.keyCode == 32) {
            $("#keyword_s").html($("#keyword_s").html()+'<a class="s">'+$(this).val()+'</a>');
            $("#c-seo_keyword").val($("#c-seo_keyword").val()+' '+$(this).val().trim());
            $(this).val("").css('width',$("#keyword_div").width()-$("#keyword_s").width()-50);
        }
        if (e.keyCode == 8) {
            if($(this).val()==''){
                $("#keyword_s a").eq(-1).remove();
                var strs=$("#c-seo_keyword").val().trim();
                strs = strs.split(' ');//先按照空格分割成数组
                strs.pop();//删除数组最后一个元素
                $("#c-seo_keyword").val(strs.join(' '));
                $(this).val('').css('width',$("#keyword_div").width()-$("#keyword_s").width()-50);
            }
        }
    });
    return Controller;
});