//调用示例
var layer;
layui.use('layer', function(){
    layer = layui.layer;
    layer.photos({
        photos: '#layer-photos-demo'
        ,anim: 0 //0-6的选择，指定弹出图片动画类型，默认随机（请注意，3.0之前的版本用shift参数）
    });
});

var t=false;
function form1() {
    if(t){
        $.toast('网络卡，请稍等');
        return false;
    }
    t=true;
    var name = $("#name").val();
    var tel = $("#tel").val();
    $.post('/liuyan/add.html',{name:name,tel:tel},function (r) {
        if(r.code=='1'){
            $.toast(r.msg, 2000, 'success');
        }else{
            $.toast(r.msg, 2000, 'error');
        }
        t=false;
    })
}
function form2() {
    if(t){
        layer.msg('网络卡，请稍等',{icon:5,time:1500});
        return false;
    }
    t=true;
    var name = $("#name").val();
    var tel = $("#tel").val();
    var content = $("#content").val();
    $.post('/liuyan/add.html',{name:name,tel:tel,content:content},function (r) {
        if(r.code=='1'){
            layer.msg(r.msg,{icon:6,time:1500});
        }else{
            layer.msg(r.msg,{icon:5,time:1500});
        }
        t=false;
    })
}
function form3() {
    if(t){
        $.toast('网络卡，请稍等');
        return false;
    }
    t=true;
    var name = $("#name1").val();
    var tel = $("#tel1").val();
    $.post('/liuyan/add.html',{name:name,tel:tel},function (r) {
        if(r.code=='1'){
            $.toast(r.msg, 2000, 'success');
        }else{
            $.toast(r.msg, 2000, 'error');
        }
        t=false;
    })
}